# Knowledge-Sharing Post Classification Web

Aplikasi web machine learning untuk mengklasifikasikan postingan Facebook panjang berbahasa Indonesia sebagai
**konten berbagi pengetahuan (KSC)** atau **bukan (NKSC)** dari 21 fitur Theory of Planned Behavior (TPB).
Tugas Besar mata kuliah **Ilmu Data Lanjut (GCK3CAB3)** dengan tiga komponen utama:
**optimasi hyperparameter**, **seleksi fitur**, dan **model deployment**.

**Dataset:** [Anonymized TPB-Based Feature Matrix from Lengthy Indonesian Facebook Posts for Knowledge-Sharing Classification](https://doi.org/10.17632/6y6fgjcysj.1)
oleh Yuliazmi, D. Purwitasari, C. B. P. Putra, A. B. Raharjo, S. Sumpeno, M. H. Purnomo (ITS & Universitas Budi Luhur,
Mendeley Data, 2026), lisensi CC BY 4.0. Paper terkait: Yuliazmi dkk., "Knowledge-Sharing Behavior on Facebook Using
Theory of Planned Behavior", *International Journal of Intelligent Engineering and Systems*, 2026.

- **Data nyata dari Indonesia**: 1.841 postingan panjang (≥ 5 kalimat) dari 81 pengguna Facebook yang memberi
  persetujuan lewat survei (postingan Des 2019 – Apr 2021). Teks asli tidak dirilis; yang tersedia matriks fitur turunan.
- File `anonymized_features_S1_S21.csv`: `post_index`, `anon_user_id`, `S1`–`S21`, `label_KSC` (NKSC = 0: 1.307 baris,
  KSC = 1: 534 baris). Tidak ada nilai kosong; `S18_MediaPresence` berupa True/False (dikonversi ke 0/1).
- Fitur dikelompokkan per komponen TPB: **Attitude** (S1 Gender, S2 Age, S3 Job, S4 Education, S5 NumSocialMedia,
  S6 TotalFBPosts, S7 LengthyFBPosts, S8 WordCount, S9 SentenceCount), **Subjective Norm** (S10 DominantEmotion,
  S11 DominantSentiment, S12 PostType, S13 PostingTime, S14 PostingDay, S15 LikesCount, S16 CommentsCount),
  **Perceived Behavioral Control** (S17 COVIDPeriod, S18 MediaPresence, S19 TopicCategory, S20 MutualFriendshipType,
  S21 TaggedFriends). Fitur kategorik sudah berupa kode numerik; arti tiap kode tidak dirilis di dataset.

Dua algoritma dipakai, masing-masing dalam dua varian:

| Key | Model | Fitur |
|---|---|---|
| `rf_base` | Random Forest + HPO | semua 21 fitur (baseline) |
| `rf_fs` | Random Forest + FS + HPO | fitur hasil seleksi |
| `xgb_base` | XGBoost + HPO | semua 21 fitur (baseline) |
| `xgb_fs` | XGBoost + FS + HPO | fitur hasil seleksi |

Dibangun dengan Laravel 12 (PHP), Python (scikit-learn, XGBoost) untuk training dan inferensi, serta Bootstrap 5.

## Fitur

- **Prediksi**: form 21 input (dikelompokkan per komponen TPB) atau upload CSV untuk prediksi massal;
  pengguna memilih salah satu dari 4 model.
- **Riwayat**: semua prediksi pengguna beserta detail per record.
- **Info Model**: metrik test set (accuracy, precision, recall, F1), tabel baseline vs seleksi fitur,
  fitur terpilih, grafik skor CV vs jumlah fitur per metode FS, dan peringkat fitur.
- **Panel admin**: kelola user dan prediksi, ekspor data, serta versi model (approve/tolak hasil retrain,
  pilih versi aktif per model).
- **Retrain otomatis**: setiap kelipatan `RETRAIN_EVERY` prediksi, data prediksi digabung ke dataset dan model
  dilatih ulang di queue. Hasilnya menjadi versi *pending* yang harus di-approve admin.

## Pipeline ML

Implementasi: `storage/models/train_models.py` + `storage/models/feature_selection.py`.

1. **Persiapan**: `post_index` dibuang; `anon_user_id` tidak dipakai sebagai fitur (hanya grup untuk evaluasi
   lintas pengguna); `S18_MediaPresence` True/False → 1/0. Tidak ada nilai kosong. Total 21 fitur.
2. **Split** stratified 70:30 (`random_state=0`), `StandardScaler` di-fit pada data train. Semua baris dipakai.
3. **Seleksi fitur** (filter method, diimplementasikan dengan numpy/sklearn, dihitung hanya dari data train):
   Fisher Score, ReliefF, Chi-Square (setelah MinMax), F-Score (ANOVA), dan mRMR
   (relevansi mutual information dikurangi rata-rata |korelasi| dengan fitur terpilih).
4. **Pencarian jumlah fitur**: untuk tiap algoritma × metode FS × k = 1..21, `GridSearchCV` grid kecil
   (scoring `recall_weighted`, 3-fold) pada top-k fitur. Kombinasi (metode, k) dipilih dari **skor CV**,
   bukan skor test, agar data test tidak ikut memengaruhi pemilihan model.
5. **Tuning akhir**: kombinasi terbaik dan baseline dituning ulang dengan grid penuh (5-fold).
6. **AUC lintas pengguna**: tiap model final dievaluasi ulang dengan `StratifiedGroupKFold` (k = 5, grup =
   `anon_user_id`), sehingga postingan dari pengguna yang sama tidak pernah ada di train dan test sekaligus.
   Disimpan sebagai `cross_user_auc` di `metrics.json`.

| Algoritma | Grid akhir |
|---|---|
| Random Forest | `n_estimators` [100, 200, 300], `max_depth` [None, 10, 20], `min_samples_split` [2, 5], `min_samples_leaf` [1, 2] |
| XGBoost | `n_estimators` [100, 200, 300], `max_depth` [3, 5, 7], `learning_rate` [0.05, 0.1, 0.2], `subsample` [0.8, 1.0] |

Output di folder versi (`storage/models/versions/<id>/`): `scaler.pkl`,
`feature_columns.pkl`, `{rf,xgb}_{base,fs}_model.pkl` (dict `{"estimator", "features"}`),
`metrics.json`, `fs_results.json` (kurva skor & peringkat fitur, dibaca halaman Info Model), dan
`schema.json` (penanda dataset; versi yang dilatih dari dataset lain, termasuk dataset kesehatan mental
sebelumnya, tidak bisa diaktifkan).

## Hasil (1.841 postingan, test set 553 postingan)

Metrik precision/recall/F1 adalah *weighted average*. AUC lintas pengguna = rata-rata ± simpangan baku 5 fold
`StratifiedGroupKFold`.

| Model | Metode FS | Jumlah fitur | Accuracy | Precision | Recall | F1 | AUC lintas pengguna |
|---|---|---|---|---|---|---|---|
| Random Forest | – | 21 | 75.41% | 73.58% | 75.41% | 72.97% | 0.585 ± 0.048 |
| Random Forest + FS | Chi-Square | 6 | 74.68% | 72.66% | 74.68% | 72.37% | 0.577 ± 0.037 |
| XGBoost | – | 21 | 74.50% | 72.36% | 74.50% | 71.49% | 0.608 ± 0.041 |
| XGBoost + FS | Fisher Score | 11 | 77.22% | 75.87% | 77.22% | 75.71% | 0.598 ± 0.032 |

Empat dari lima metode FS (Fisher, Chi-Square, F-Score, mRMR) menempatkan `S6_TotalFBPosts` di peringkat pertama;
Fisher dan F-Score diikuti `S7_LengthyFBPosts`, `S8_WordCount`, `S9_SentenceCount`. ReliefF berbeda sendiri
(`S14_PostingDay`, `S11_DominantSentiment`, …). XGBoost + FS adalah model terbaik dengan 11 dari 21 fitur.

**Catatan penting:** baseline kelas mayoritas (selalu menebak NKSC) sudah 71%, jadi peningkatan model sebenarnya
moderat. AUC lintas pengguna hanya sekitar 0,58–0,61: model banyak memanfaatkan fitur profil pengguna (S1–S7) yang
sama untuk semua postingan seorang pengguna, sehingga kinerja pada pengguna baru jauh lebih rendah daripada split acak.
Training penuh memakan waktu sekitar 2 menit di laptop.

## Stack

- **Backend**: Laravel 12, PHP 8.2+
- **Database**: MySQL / MariaDB (default), SQLite (alternatif)
- **ML**: Python 3.10+, scikit-learn, XGBoost, pandas, numpy
- **Frontend**: Blade + Bootstrap 5.3 + Bootstrap Icons + Chart.js
- **Integrasi PHP–Python**: `proc_open`, JSON lewat stdin/stdout
- **Serialisasi model**: pickle

## Prasyarat

PHP >= 8.2, Composer 2, MySQL atau MariaDB, Python 3.10+. Di Windows, install Python dari python.org
(bukan Microsoft Store) agar tidak bermasalah saat dipanggil dari PHP.

## Cara Cepat (Windows + XAMPP)

1. Install [XAMPP](https://www.apachefriends.org/) (PHP 8.2+) dan [Python 3.10+](https://www.python.org/downloads/) (centang *Add to PATH*).
2. Buka XAMPP Control Panel, **Start MySQL**.
3. Clone repo ini, lalu **double-click `jalankan.bat`**.

Run pertama: memasang yang belum ada saja (Composer/`vendor`, library ML Python ke `.venv`; yang sudah
terpasang dipakai langsung), membuat `.env` dan database `mental_health_db`, lalu melatih model (sekitar 2 menit). Run berikutnya langsung membuka http://127.0.0.1:8000. Login admin memakai
`ADMIN_EMAIL` / `ADMIN_PASSWORD` di `.env`.

## Cara Setup

```bash
# 1. Clone & masuk folder
git clone <repo-url> mental-health-prediction
cd mental-health-prediction

# 2. Dependencies
composer install
pip install -r storage/models/requirements.txt

# 3. Environment
cp .env.example .env
php artisan key:generate
```

Edit `.env`, minimal:

```env
DB_DATABASE=mental_health_db
DB_USERNAME=root
DB_PASSWORD=

PYTHON_PATH=C:/Users/NAMA/AppData/Local/Programs/Python/Python311/python.exe

ADMIN_EMAIL=admin@contoh.test
ADMIN_PASSWORD=ganti-password-ini
```

`PYTHON_PATH` di Windows wajib path absolut (cek dengan `where.exe python` di PowerShell), pakai forward slash.

```bash
# 4. Database
mysql -u root -e "CREATE DATABASE mental_health_db;"
php artisan migrate
php artisan db:seed            # membuat akun admin dari ADMIN_* di .env

# 5. Training + aktifkan model (sekitar 2 menit, memakai semua baris)
php artisan models:seed-base

# 6. Jalankan
php artisan serve              # tambahkan --port=8010 bila port 8000 terpakai
php artisan queue:work         # di terminal lain, untuk retrain otomatis
```

`models:seed-base` menjalankan `train_models.py`, membuat versi model baru, mengaktifkannya untuk keempat
model, dan mengisi tabel `model_metrics`. Gunakan `--force` untuk melatih ulang bila sudah ada versi aktif.

### Menjalankan training secara manual

```bash
python storage/models/train_models.py --output-dir <folder> --base-only
```

Opsi: `--max-rows N` (subsample untuk uji cepat; default semua baris), `--search-cv` (default 3),
`--final-cv` (default 5).

### Notebook

`notebooks/tubes_ksc_rf_xgb.ipynb` berisi langkah yang sama dengan `train_models.py` (grid dan
`random_state` sama, jadi angkanya sama dengan web), ditambah EDA, classification report, confusion
matrix, pembanding tebakan mayoritas, dan kesimpulan. Bisa dijalankan di Colab atau lokal.

### Retrain tanpa batas waktu

Training bisa lebih dari 10 menit, jadi `RetrainModelsJob::$timeout = 0` dan worker dijalankan dengan
`--timeout=0`. Set `DB_QUEUE_RETRY_AFTER=86400` di `.env` agar job yang masih berjalan tidak diambil ulang.

## Struktur Folder Penting

```
├── app/
│   ├── Http/Controllers/
│   │   ├── PredictionController.php      <- validasi input + panggil predict.py
│   │   ├── ModelController.php           <- halaman Info Model (metrics + fs_results.json)
│   │   └── Admin/                        <- dashboard, user, prediksi, versi model, ekspor
│   ├── Jobs/RetrainModelsJob.php         <- retrain otomatis di queue
│   ├── Console/Commands/SeedBaseModel.php <- php artisan models:seed-base
│   └── Services/ModelVersionManager.php  <- key model, versi aktif, active_version.json
├── resources/views/                      <- home, predict, history, model-info, about, admin/
├── storage/models/
│   ├── data/anonymized_features_S1_S21.csv
│   ├── feature_selection.py              <- 5 metode seleksi fitur
│   ├── train_models.py                   <- seleksi fitur + HPO RF & XGBoost
│   ├── predict.py                        <- inferensi (dipanggil tiap prediksi)
│   ├── active_version.json               <- pointer versi aktif per model
│   ├── versions/<id>/                    <- artifact per versi model
│   └── versions_legacy/                  <- artifact KNN/SVM/DT semester sebelumnya
├── notebooks/tubes_ksc_rf_xgb.ipynb      <- notebook eksperimen (dataset KSC)
└── plan/                                 <- PRD
```

## Tabel Database

- `predictions`: input fitur (JSON), model terpilih, hasil prediksi, dan confidence.
- `model_versions`: setiap hasil training/retrain beserta metrik dan statusnya (pending/active/archived/rejected).
- `active_models`: versi yang dipakai tiap model (`rf_base`, `rf_fs`, `xgb_base`, `xgb_fs`).
- `model_metrics`: metrik versi aktif yang ditampilkan di web.

## Troubleshooting Khusus Windows

**`WinError 10106 - service provider could not be loaded`** saat prediksi: PHP/XAMPP tidak meneruskan PATH
saat spawn Python. Sudah ditangani di `PredictionController`; bila masih muncul, pastikan `PYTHON_PATH` path
absolut ke `python.exe`.

**`No module named 'sklearn'` / `'xgboost'`**: `pip install -r storage/models/requirements.txt` dengan pip
milik Python yang ditunjuk `PYTHON_PATH`.

**`Tidak ada model aktif. Jalankan models:seed-base.`**: belum ada versi model aktif; jalankan
`php artisan models:seed-base`.

**Database hilang setelah update XAMPP**: buat ulang database, `php artisan migrate`, `php artisan db:seed`,
lalu `php artisan models:seed-base`.

**Database migration gagal**: pastikan database di `DB_DATABASE` sudah dibuat, lalu `php artisan config:clear`.

## Tim Pengembang

- **Ahmad Nidzomunnashil**: NIM 607012400122
- **Mardini Dwi Putri**: NIM 607012430015

## Disclaimer

Hasil prediksi sistem ini bersifat **edukatif dan referensi**. Model dilatih dari 81 pengguna Facebook Indonesia
(data 2019–2021) dan kinerjanya turun tajam untuk pengguna di luar data latih (lihat AUC lintas pengguna).

## Lisensi

MIT.
