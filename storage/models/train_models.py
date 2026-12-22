"""Training Script — Tubes ILDAT: Feature Selection + HPO (Random Forest & XGBoost).

Cara menjalankan dari root project Laravel:
    python storage/models/train_models.py --output-dir <abs path> [--base-only] [--max-rows N]

Dataset: Anonymized TPB-Based Feature Matrix from Lengthy Indonesian Facebook Posts
  for Knowledge-Sharing Classification (Yuliazmi dkk., Mendeley Data, CC BY 4.0)
  https://doi.org/10.17632/6y6fgjcysj.1
  1.841 postingan dari 81 pengguna Facebook Indonesia. Target label_KSC: NKSC=0, KSC=1.
  21 fitur S1..S21 (sudah numerik). post_index dibuang; anon_user_id hanya dipakai
  sebagai grup untuk metrik AUC lintas-pengguna.

Protokol (mengikuti praktikum Ilmu Data Lanjut):
  1. Split stratified 70:30, StandardScaler di-fit pada data train.
  2. Ranking fitur dengan 5 metode filter (fisher, relieff, chi2, fscore, mrmr),
     dihitung HANYA dari data train (hindari leakage).
  3. Untuk tiap algoritma x metode FS x k = 1..21: GridSearchCV kecil (recall_weighted)
     pada top-k fitur. Catat skor CV dan skor test.
  4. Kombinasi (metode, k) terbaik dipilih dari skor CV, lalu di-tuning ulang dengan
     grid penuh -> model "+FS". Baseline = grid penuh pada semua 21 fitur.
  5. Tambahan: AUC lintas-pengguna (StratifiedGroupKFold k=5, grup = anon_user_id),
     karena split acak membiarkan postingan pengguna yang sama ada di train & test.

Artifact di --output-dir:
  scaler.pkl, feature_columns.pkl,
  rf_base_model.pkl, rf_fs_model.pkl, xgb_base_model.pkl, xgb_fs_model.pkl,
  metrics.json (ringkas per model), fs_results.json (kurva skor & ranking fitur),
  schema.json (penanda dataset; versi tanpa file ini dianggap tidak kompatibel)

Setiap *_model.pkl berisi dict {"estimator": model, "features": [nama fitur dipakai]}.
"""
from __future__ import annotations

import argparse
import json
import os
import pickle
import time
from pathlib import Path

import numpy as np
import pandas as pd
from sklearn.base import clone
from sklearn.ensemble import RandomForestClassifier
from sklearn.metrics import (
    accuracy_score,
    confusion_matrix,
    f1_score,
    precision_score,
    recall_score,
)
from sklearn.model_selection import (
    GridSearchCV,
    StratifiedGroupKFold,
    cross_val_score,
    train_test_split,
)
from sklearn.preprocessing import StandardScaler
from xgboost import XGBClassifier

from feature_selection import FS_LABELS, FS_METHODS

SCRIPT_DIR = Path(__file__).resolve().parent
DATASET_NAME = "anonymized_features_S1_S21.csv"
DATA_PATH = SCRIPT_DIR / "data" / DATASET_NAME
USER_DATA_PATH = SCRIPT_DIR / "data" / "user_contributions.csv"

SPLIT_RANDOM_STATE = 0
MODEL_RANDOM_STATE = 0
SCORING = "recall_weighted"

MAX_TRAIN_ROWS = int(os.environ.get("MAX_TRAIN_ROWS", "0"))

TARGET_COL = "label_KSC"
LABEL_MAP = {"NKSC": 0, "KSC": 1}
GROUP_COL = "anon_user_id"

# 21 fitur TPB, sudah numerik di dataset (= kolom input form / CSV).
FEATURE_COLUMNS = [
    "S1_Gender", "S2_Age", "S3_Job", "S4_Education", "S5_NumSocialMedia",
    "S6_TotalFBPosts", "S7_LengthyFBPosts", "S8_WordCount", "S9_SentenceCount",
    "S10_DominantEmotion", "S11_DominantSentiment", "S12_PostType", "S13_PostingTime",
    "S14_PostingDay", "S15_LikesCount", "S16_CommentsCount", "S17_COVIDPeriod",
    "S18_MediaPresence", "S19_TopicCategory", "S20_MutualFriendshipType",
    "S21_TaggedFriends",
]
RAW_FEATURE_COLUMNS = FEATURE_COLUMNS

# Algoritma: estimator dasar, grid kecil (pencarian k), grid penuh (tuning akhir).
ALGORITHMS = {
    "rf": {
        "label": "RF",
        "make": lambda: RandomForestClassifier(random_state=MODEL_RANDOM_STATE, n_jobs=1),
        "search_grid": {
            "n_estimators": [100],
            "max_depth": [None, 15],
            "min_samples_leaf": [1, 5],
        },
        "final_grid": {
            "n_estimators": [100, 200, 300],
            "max_depth": [None, 10, 20],
            "min_samples_split": [2, 5],
            "min_samples_leaf": [1, 2],
        },
    },
    "xgb": {
        "label": "XGB",
        "make": lambda: XGBClassifier(
            random_state=MODEL_RANDOM_STATE, n_jobs=1, tree_method="hist",
            eval_metric="logloss",
        ),
        "search_grid": {
            "n_estimators": [100],
            "max_depth": [3, 6],
            "learning_rate": [0.1, 0.3],
        },
        "final_grid": {
            "n_estimators": [100, 200, 300],
            "max_depth": [3, 5, 7],
            "learning_rate": [0.05, 0.1, 0.2],
            "subsample": [0.8, 1.0],
        },
    },
}


def _save(obj, output_dir: Path, filename: str) -> None:
    with open(output_dir / filename, "wb") as fh:
        pickle.dump(obj, fh, protocol=pickle.HIGHEST_PROTOCOL)
    print(f"      Saved: {filename}")


def _eval(name: str, model, X_test, y_test) -> dict:
    y_pred = model.predict(X_test)
    out = {
        "accuracy": float(accuracy_score(y_test, y_pred)),
        "precision": float(precision_score(y_test, y_pred, average="weighted", zero_division=0)),
        "recall": float(recall_score(y_test, y_pred, average="weighted", zero_division=0)),
        "f1_score": float(f1_score(y_test, y_pred, average="weighted", zero_division=0)),
    }
    cm = confusion_matrix(y_test, y_pred)
    print(f"\n      [{name}] acc={out['accuracy']:.4f} prec={out['precision']:.4f} "
          f"rec={out['recall']:.4f} f1={out['f1_score']:.4f}")
    print(np.array2string(cm, prefix="        "))
    out["confusion_matrix"] = cm.tolist()
    return out


def _grid(algo: dict, grid_key: str, cv: int) -> GridSearchCV:
    return GridSearchCV(algo["make"](), algo[grid_key], scoring=SCORING,
                        cv=cv, refit=True, n_jobs=-1)


def _load_dataframe(base_only: bool) -> pd.DataFrame:
    """Load base dataset, optionally merge validated user contributions."""
    if not DATA_PATH.exists():
        raise FileNotFoundError(f"Dataset tidak ditemukan di {DATA_PATH}")

    print(f"\n[1/6] Loading dataset: {DATA_PATH}")
    df = pd.read_csv(DATA_PATH).drop(columns=["post_index"], errors="ignore")
    print(f"      Shape (original): {df.shape}")

    if base_only:
        print("      Mode --base-only: user_contributions.csv diabaikan")
    elif USER_DATA_PATH.exists() and USER_DATA_PATH.stat().st_size > 0:
        df_user = pd.read_csv(USER_DATA_PATH)
        print(f"      + user_contributions.csv: {len(df_user)} baris (sebelum validasi)")

        required_raw_cols = RAW_FEATURE_COLUMNS + [TARGET_COL]
        missing_cols = [c for c in required_raw_cols if c not in df_user.columns]
        if missing_cols:
            print(f"      [SKIP] user_contributions.csv — kolom tidak lengkap: {missing_cols}")
        else:
            df_user = df_user[required_raw_cols]
            before_drop = len(df_user)
            df_user = df_user[df_user[TARGET_COL].isin(list(LABEL_MAP.values()))].reset_index(drop=True)
            dropped = before_drop - len(df_user)
            if dropped:
                print(f"      [WARN] {dropped} baris dibuang (target tidak valid)")

            before_dedup = len(df_user)
            df_user = df_user.drop_duplicates().reset_index(drop=True)
            deduped = before_dedup - len(df_user)
            if deduped:
                print(f"      [WARN] {deduped} baris duplikat dibuang")

            print(f"      [OK] {len(df_user)} baris valid akan digabung")
            # Pengguna aplikasi tak punya anon_user_id: tiap baris jadi grup sendiri.
            df_user[GROUP_COL] = [f"app{i}" for i in range(len(df_user))]
            df = pd.concat([df, df_user], ignore_index=True)
            print(f"      Shape setelah merge    : {df.shape}")
    else:
        print("      (Tidak ada user_contributions.csv, pakai dataset asli)")

    df[FEATURE_COLUMNS] = df[FEATURE_COLUMNS].astype(float)  # S18 bool -> 0/1
    if df[FEATURE_COLUMNS + [TARGET_COL]].isnull().any().any():
        raise ValueError("Ada nilai kosong di fitur/target")

    return df


def _search_k(algo_key: str, rankings: dict[str, np.ndarray], X_train, y_train,
              X_test, y_test, cv: int) -> tuple[dict, dict]:
    """Loop metode FS x k untuk satu algoritma. Return (kurva, terbaik)."""
    algo = ALGORITHMS[algo_key]
    n_feat = X_train.shape[1]
    curves: dict[str, list] = {}
    best = {"cv_score": -1.0}

    for fs_key, ranked in rankings.items():
        curves[fs_key] = []
        for k in range(1, n_feat + 1):
            cols = ranked[:k]
            grid = _grid(algo, "search_grid", cv)
            grid.fit(X_train[:, cols], y_train)
            y_pred = grid.predict(X_test[:, cols])
            point = {
                "k": k,
                "cv_score": float(grid.best_score_),
                "test_accuracy": float(accuracy_score(y_test, y_pred)),
                "test_recall": float(recall_score(y_test, y_pred, average="weighted",
                                                  zero_division=0)),
                "params": grid.best_params_,
            }
            curves[fs_key].append(point)
            # '>' ketat: bila seri, k terkecil dipertahankan (lebih efisien).
            if point["cv_score"] > best["cv_score"]:
                best = {"fs_method": fs_key, "k": k, "cv_score": point["cv_score"]}
        top = max(curves[fs_key], key=lambda p: p["cv_score"])
        print(f"      {algo['label']:>3} | {FS_LABELS[fs_key]:<16} best k={top['k']:>2} "
              f"cv={top['cv_score']:.4f} test_acc={top['test_accuracy']:.4f}")

    return curves, best


def main() -> None:
    parser = argparse.ArgumentParser(description="Train RF & XGBoost with feature selection + HPO.")
    parser.add_argument("--output-dir", required=True,
                        help="Direktori absolut tempat menulis semua artifact + metrics.json")
    parser.add_argument("--base-only", action="store_true",
                        help="Latih hanya pada dataset dasar (abaikan user_contributions.csv)")
    parser.add_argument("--max-rows", type=int, default=0,
                        help="Subsample stratified sebelum split. 0 = tanpa batas. "
                             "Override env MAX_TRAIN_ROWS.")
    parser.add_argument("--search-cv", type=int, default=3,
                        help="Fold CV saat pencarian k per metode FS (default 3).")
    parser.add_argument("--final-cv", type=int, default=5,
                        help="Fold CV saat tuning akhir dengan grid penuh (default 5).")
    args = parser.parse_args()

    max_rows = args.max_rows if args.max_rows > 0 else MAX_TRAIN_ROWS
    output_dir = Path(args.output_dir).resolve()
    output_dir.mkdir(parents=True, exist_ok=True)
    t0 = time.time()

    print("=" * 70)
    print("KNOWLEDGE-SHARING (KSC/NKSC) - FEATURE SELECTION + HPO (RF & XGBoost)")
    print(f"Output dir: {output_dir}")
    print("=" * 70)

    df = _load_dataframe(args.base_only)
    dataset_size = int(len(df))

    print("\n[2/6] Split")
    X = df[FEATURE_COLUMNS]
    y = df[TARGET_COL].astype(int)
    groups = df[GROUP_COL].astype(str)
    assert X.shape[1] == 21, f"Jumlah fitur harus 21, dapat {X.shape[1]}"
    if max_rows and len(df) > max_rows:
        print(f"      Subsample stratified: {len(df)} -> {max_rows} baris")
        X, _, y, _, groups, _ = train_test_split(X, y, groups, train_size=max_rows,
                                                 random_state=SPLIT_RANDOM_STATE, stratify=y)
    X_train, X_test, y_train, y_test = train_test_split(
        X, y, test_size=0.3, random_state=SPLIT_RANDOM_STATE, stratify=y)
    scaler = StandardScaler()
    X_train_s = scaler.fit_transform(X_train)
    X_test_s = scaler.transform(X_test)
    X_all_s = scaler.transform(X)
    y_train, y_test = y_train.to_numpy(), y_test.to_numpy()
    print(f"      Train: {X_train_s.shape}  Test: {X_test_s.shape}")

    print("\n[3/6] Ranking fitur (data train)")
    rankings = {key: fn(X_train_s, y_train) for key, fn in FS_METHODS.items()}
    for key, ranked in rankings.items():
        print(f"      {FS_LABELS[key]:<16}: {[FEATURE_COLUMNS[i] for i in ranked[:5]]} ...")

    print(f"\n[4/6] Pencarian k terbaik per metode FS (cv={args.search_cv})")
    curves, best = {}, {}
    for algo_key in ALGORITHMS:
        curves[algo_key], best[algo_key] = _search_k(
            algo_key, rankings, X_train_s, y_train, X_test_s, y_test, args.search_cv)
        b = best[algo_key]
        print(f"      >> {ALGORITHMS[algo_key]['label']} terbaik: {FS_LABELS[b['fs_method']]}, "
              f"k={b['k']}, cv={b['cv_score']:.4f}")

    print(f"\n[5/6] Tuning akhir grid penuh (cv={args.final_cv})")
    metrics: dict[str, dict] = {}
    models: dict[str, dict] = {}
    all_idx = np.arange(len(FEATURE_COLUMNS))
    for algo_key, algo in ALGORITHMS.items():
        b = best[algo_key]
        variants = {
            f"{algo_key}_base": (algo["label"], all_idx, None),
            f"{algo_key}_fs": (f"{algo['label']}+FS",
                               rankings[b["fs_method"]][: b["k"]], b["fs_method"]),
        }
        for model_key, (metrics_key, cols, fs_method) in variants.items():
            grid = _grid(algo, "final_grid", args.final_cv)
            grid.fit(X_train_s[:, cols], y_train)
            print(f"      {metrics_key}: best_params={grid.best_params_}")
            m = _eval(metrics_key, grid.best_estimator_, X_test_s[:, cols], y_test)
            features = [FEATURE_COLUMNS[i] for i in cols]
            # Uji generalisasi ke pengguna yang tak pernah dilihat model.
            auc = cross_val_score(clone(grid.best_estimator_), X_all_s[:, cols], y.to_numpy(),
                                  groups=groups, scoring="roc_auc", cv=StratifiedGroupKFold(
                                      n_splits=5, shuffle=True, random_state=SPLIT_RANDOM_STATE))
            print(f"      cross-user AUC = {auc.mean():.4f} +/- {auc.std():.4f}")
            m.update({
                "cross_user_auc": float(auc.mean()),
                "cross_user_auc_std": float(auc.std()),
                "cv_score": float(grid.best_score_),
                "best_params": grid.best_params_,
                "n_features": len(features),
                "fs_method": fs_method,
                "features": features,
            })
            metrics[metrics_key] = m
            models[model_key] = {"estimator": grid.best_estimator_, "features": features}

    print(f"\n[6/6] Menyimpan artifacts ke {output_dir}")
    _save(scaler, output_dir, "scaler.pkl")
    _save(FEATURE_COLUMNS, output_dir, "feature_columns.pkl")
    for model_key, payload in models.items():
        _save(payload, output_dir, f"{model_key}_model.pkl")

    with open(output_dir / "metrics.json", "w", encoding="utf-8") as f:
        json.dump(metrics, f, indent=2)
    print("      Saved: metrics.json")

    fs_results = {
        "dataset_size": dataset_size,
        "train_size": int(len(y_train)),
        "test_size": int(len(y_test)),
        "scoring": SCORING,
        "search_cv": args.search_cv,
        "final_cv": args.final_cv,
        "fs_labels": FS_LABELS,
        "rankings": {k: [FEATURE_COLUMNS[i] for i in v] for k, v in rankings.items()},
        "curves": curves,
        "best": best,
        "duration_seconds": round(time.time() - t0, 1),
    }
    with open(output_dir / "fs_results.json", "w", encoding="utf-8") as f:
        json.dump(fs_results, f, indent=2, default=str)
    print("      Saved: fs_results.json")

    schema = {"dataset": DATASET_NAME, "target": TARGET_COL, "labels": LABEL_MAP,
              "raw_features": RAW_FEATURE_COLUMNS}
    with open(output_dir / "schema.json", "w", encoding="utf-8") as f:
        json.dump(schema, f, indent=2)
    print("      Saved: schema.json")

    print(f"\nSelesai dalam {fs_results['duration_seconds']} s. dataset_size={dataset_size}.")


if __name__ == "__main__":
    main()
