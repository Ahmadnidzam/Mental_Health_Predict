"""Inference script untuk klasifikasi Knowledge-Sharing Content (KSC/NKSC) postingan Facebook.

Dipanggil oleh Laravel via Symfony/Process:
    python storage/models/predict.py --stdin    (JSON dari stdin)
    python storage/models/predict.py '<JSON>'   (backward-compat / manual test)

Artifact dimuat dari versi model AKTIF (resolusi via active_version.json):
    storage/models/active_version.json  ->  { "id": 1, "path": "versions/1" }

Mode single (input manual):
    { "model": "xgb_fs", "S1_Gender": 0, "S2_Age": 30.5, ... }
    Output: { "status": "success", "model": "xgb_fs", "prediction": 1, "confidence": 0.82, "label": "Berbagi Pengetahuan" }

Mode batch (upload CSV — semua baris sekaligus):
    { "model": "xgb_fs", "rows": [ {"S1_Gender":0,...}, ... ] }
    Output: { "status": "success", "model": "xgb_fs", "results": [
        { "index": 0, "prediction": 1, "confidence": 0.82, "label": "Berbagi Pengetahuan" }, ...
    ]}
"""
from __future__ import annotations

import json
import pickle
import sys
import traceback
from pathlib import Path

import numpy as np

SCRIPT_DIR = Path(__file__).resolve().parent
ACTIVE_POINTER = SCRIPT_DIR / "active_version.json"

MODEL_FILES = {
    "rf_base":  "rf_base_model.pkl",
    "rf_fs":    "rf_fs_model.pkl",
    "xgb_base": "xgb_base_model.pkl",
    "xgb_fs":   "xgb_fs_model.pkl",
}

# label_KSC: NKSC=0, KSC=1
RISK_LABELS = {0: "Bukan Berbagi Pengetahuan", 1: "Berbagi Pengetahuan"}

NO_ACTIVE_MODEL_MSG = "Tidak ada model aktif. Jalankan models:seed-base."


class NoActiveModelError(Exception):
    """Pointer model aktif tidak ada atau tidak valid."""


def _resolve_active_dir(model_key: str) -> Path:
    """Baca active_version.json dan kembalikan direktori versi aktif untuk
    algoritma `model_key`.

    Format baru (map per-algoritma):
        { "knn": {"version_id":1,"path":"versions/1"}, "dt": {...}, ... }
    Format lama (single, backward-compat):
        { "id": 1, "path": "versions/1" }  -> dipakai untuk semua algoritma.
    """
    if not ACTIVE_POINTER.exists():
        raise NoActiveModelError(NO_ACTIVE_MODEL_MSG)
    try:
        with open(ACTIVE_POINTER, "r", encoding="utf-8") as fh:
            pointer = json.load(fh)
    except (json.JSONDecodeError, OSError):
        raise NoActiveModelError(NO_ACTIVE_MODEL_MSG)

    if not isinstance(pointer, dict):
        raise NoActiveModelError(NO_ACTIVE_MODEL_MSG)

    # Format baru: entri per-algoritma.
    entry = pointer.get(model_key)
    if isinstance(entry, dict) and entry.get("path"):
        rel_path = entry["path"]
    elif pointer.get("path"):
        # Format lama single -> berlaku untuk semua algoritma.
        rel_path = pointer["path"]
    else:
        raise NoActiveModelError(NO_ACTIVE_MODEL_MSG)

    version_dir = (SCRIPT_DIR / rel_path).resolve()
    if not version_dir.is_dir():
        raise NoActiveModelError(NO_ACTIVE_MODEL_MSG)
    return version_dir


def _load(version_dir: Path, filename: str):
    path = version_dir / filename
    if not path.exists():
        raise FileNotFoundError(f"Artifact tidak ditemukan: {path}")
    with open(path, "rb") as fh:
        return pickle.load(fh)


def _coerce(value, default: float = 0.0) -> float:
    if value is None or value == "":
        return default
    try:
        return float(value)
    except (TypeError, ValueError):
        return default


def _preprocess(payload: dict, feature_columns: list[str]) -> np.ndarray:
    """Vektor fitur sesuai urutan feature_columns tersimpan (semua fitur numerik)."""
    return np.array([[_coerce(payload.get(col)) for col in feature_columns]], dtype=float)


def _unpack(artifact, feature_columns: list[str]):
    """Model pickle = {"estimator", "features"}; kembalikan (estimator, indeks kolom)."""
    if isinstance(artifact, dict):
        idx = [feature_columns.index(f) for f in artifact["features"]]
        return artifact["estimator"], idx
    return artifact, list(range(len(feature_columns)))


def _predict_rows(rows: list[dict], model, scaler, feature_columns: list[str]) -> list[dict]:
    """Proses banyak baris sekaligus — model & scaler hanya di-load sekali."""
    if not rows:
        return []

    model, idx = _unpack(model, feature_columns)
    X_raw = np.vstack([_preprocess(r, feature_columns) for r in rows])
    X_scaled = scaler.transform(X_raw)[:, idx]

    predictions = model.predict(X_scaled)
    probas = model.predict_proba(X_scaled)

    results = []
    for i, (pred, proba) in enumerate(zip(predictions, probas)):
        results.append({
            "index":      i,
            "prediction": int(pred),
            "confidence": round(float(np.max(proba)), 4),
            "label":      RISK_LABELS.get(int(pred), "Unknown"),
        })
    return results


def main() -> None:
    try:
        if len(sys.argv) >= 2 and sys.argv[1] == "--stdin":
            raw = sys.stdin.read()
        elif len(sys.argv) >= 2:
            raw = sys.argv[1]
        else:
            raise ValueError("Usage: python predict.py --stdin  OR  python predict.py '<json>'")

        payload = json.loads(raw)

        model_key = str(payload.get("model", "xgb_fs")).lower().strip()
        if model_key not in MODEL_FILES:
            raise ValueError(
                f"Model '{model_key}' tidak dikenal. "
                f"Pilihan valid: {list(MODEL_FILES.keys())}"
            )

        version_dir = _resolve_active_dir(model_key)
        scaler = _load(version_dir, "scaler.pkl")
        model = _load(version_dir, MODEL_FILES[model_key])
        feature_columns = _load(version_dir, "feature_columns.pkl")

        # ---- Mode batch ----
        if "rows" in payload:
            results = _predict_rows(payload["rows"], model, scaler, feature_columns)
            print(json.dumps({"status": "success", "model": model_key, "results": results}))
            return

        # ---- Mode single ----
        model, idx = _unpack(model, feature_columns)
        X_raw = _preprocess(payload, feature_columns)
        X_scaled = scaler.transform(X_raw)[:, idx]

        prediction = int(model.predict(X_scaled)[0])
        proba = model.predict_proba(X_scaled)[0]
        confidence = float(np.max(proba))

        print(json.dumps({
            "status":     "success",
            "model":      model_key,
            "prediction": prediction,
            "confidence": round(confidence, 4),
            "label":      RISK_LABELS.get(prediction, "Unknown"),
        }))

    except NoActiveModelError as exc:
        print(json.dumps({"status": "error", "message": str(exc)}))
        sys.exit(1)
    except Exception as exc:
        print(json.dumps({
            "status":  "error",
            "message": str(exc),
            "trace":   traceback.format_exc(),
        }))
        sys.exit(1)


if __name__ == "__main__":
    main()
