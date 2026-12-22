"""Filter-based feature selection (numpy/sklearn), mengikuti praktikum ILDAT.

Setiap fungsi menerima X (n_samples, n_features) yang sudah di-StandardScaler dan
y (label integer), lalu mengembalikan array indeks fitur terurut dari yang terbaik
(setara `mode='index'` di skfeature).

Metode:
  - fisher  : Fisher score  = sum_c n_c (mean_c - mean)^2 / sum_c n_c var_c
  - relieff : ReliefF (k tetangga hit/miss per kelas, bobot prior kelas)
  - chi2    : Chi-square sklearn setelah MinMaxScaler (butuh nilai non-negatif)
  - fscore  : ANOVA F-value (sklearn f_classif)
  - mrmr    : greedy mRMR, relevansi = MI, redundansi = rata-rata |korelasi|
"""
from __future__ import annotations

from typing import Callable

import numpy as np
from sklearn.feature_selection import chi2, f_classif, mutual_info_classif
from sklearn.preprocessing import MinMaxScaler

RANDOM_STATE = 0


def _rank(scores: np.ndarray) -> np.ndarray:
    """Indeks fitur terurut dari skor tertinggi; NaN dianggap terburuk."""
    scores = np.nan_to_num(np.asarray(scores, dtype=float), nan=-np.inf)
    return np.argsort(-scores, kind="stable")


def fisher_score(X: np.ndarray, y: np.ndarray) -> np.ndarray:
    mean = X.mean(axis=0)
    num = np.zeros(X.shape[1])
    den = np.zeros(X.shape[1])
    for c in np.unique(y):
        Xc = X[y == c]
        n_c = len(Xc)
        num += n_c * (Xc.mean(axis=0) - mean) ** 2
        den += n_c * Xc.var(axis=0)
    with np.errstate(divide="ignore", invalid="ignore"):
        scores = np.where(den > 0, num / den, 0.0)
    return _rank(scores)


def relieff(X: np.ndarray, y: np.ndarray, n_neighbors: int = 10,
            n_samples: int = 1000) -> np.ndarray:
    """ReliefF. Diambil `n_samples` instance acak agar biaya O(m·n) tetap ringan."""
    rng = np.random.default_rng(RANDOM_STATE)
    n, d = X.shape
    span = X.max(axis=0) - X.min(axis=0)
    span[span == 0] = 1.0
    Xn = X / span  # diff per fitur dinormalisasi ke [0, 1]
    classes, counts = np.unique(y, return_counts=True)
    prior = dict(zip(classes, counts / n))

    idx = rng.choice(n, size=min(n_samples, n), replace=False)
    weights = np.zeros(d)
    for i in idx:
        diff = np.abs(Xn - Xn[i])            # (n, d)
        dist = diff.sum(axis=1)
        dist[i] = np.inf
        for c in classes:
            mask = np.where(y == c)[0]
            k = min(n_neighbors, len(mask) - (1 if c == y[i] else 0))
            if k <= 0:
                continue
            near = mask[np.argpartition(dist[mask], k - 1)[:k]]
            contrib = diff[near].mean(axis=0)
            if c == y[i]:
                weights -= contrib
            else:
                weights += prior[c] / (1 - prior[y[i]]) * contrib
    return _rank(weights / len(idx))


def chi_square(X: np.ndarray, y: np.ndarray) -> np.ndarray:
    scores, _ = chi2(MinMaxScaler().fit_transform(X), y)
    return _rank(scores)


def f_score(X: np.ndarray, y: np.ndarray) -> np.ndarray:
    scores, _ = f_classif(X, y)
    return _rank(scores)


def mrmr(X: np.ndarray, y: np.ndarray, k: int | None = None) -> np.ndarray:
    """Greedy mRMR: fitur pertama MI tertinggi, berikutnya max(MI - mean|corr|)."""
    d = X.shape[1]
    k = d if k is None else min(k, d)
    mi = mutual_info_classif(X, y, random_state=RANDOM_STATE)
    corr = np.abs(np.nan_to_num(np.corrcoef(X, rowvar=False)))
    selected = [int(np.argmax(mi))]
    remaining = set(range(d)) - set(selected)
    while len(selected) < k:
        best = max(remaining, key=lambda j: mi[j] - corr[j, selected].mean())
        selected.append(best)
        remaining.remove(best)
    return np.array(selected)


FS_METHODS: dict[str, Callable[[np.ndarray, np.ndarray], np.ndarray]] = {
    "fisher": fisher_score,
    "relieff": relieff,
    "chi2": chi_square,
    "fscore": f_score,
    "mrmr": mrmr,
}

FS_LABELS = {
    "fisher": "Fisher Score",
    "relieff": "ReliefF",
    "chi2": "Chi-Square",
    "fscore": "F-Score (ANOVA)",
    "mrmr": "mRMR",
}
