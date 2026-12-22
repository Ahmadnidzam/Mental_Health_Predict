# Naskah Presentasi — Tugas Besar Ilmu Data Lanjut

**Judul:** Klasifikasi Postingan Berbagi Pengetahuan (KSC) pada Facebook  
**File slide:** `Presentasi_Tubes_KSC.pptx` (29 slide, naskah yang sama juga ada di *speaker notes*)  
**Perkiraan durasi:** ± 22 menit 30 detik (tanpa demo live)

Cara pakai: kolom **Tampil di slide** adalah apa yang dilihat audiens; **Naskah** adalah apa yang diucapkan. Jangan membaca slide kata per kata; slide hanya poin kunci, penjelasannya ada di naskah. Pembagian: **Dini** memegang Random Forest, **Ahmad** memegang XGBoost. Pada slide bertanda "Dini + Ahmad", bagian masing-masing ditandai [Dini] / [Ahmad] di naskah.

| # | Slide | Bagian | Pembicara | Durasi |
|---|---|---|---|---|
| 1 | Cover | Pembuka | Ahmad | 0:30 |
| 2 | Agenda Presentasi | Pembuka | Ahmad | 0:20 |
| 3 | Bagian 01: Dataset | 01 Dataset | Dini | 0:05 |
| 4 | Studi Kasus | 01 Dataset | Dini | 0:50 |
| 5 | Profil Dataset | 01 Dataset | Dini | 1:00 |
| 6 | Fitur Berbasis TPB | 01 Dataset | Dini | 0:50 |
| 7 | Tujuan & Metode | 01 Dataset | Dini + Ahmad | 1:00 |
| 8 | Bagian 02: Google Colab | 02 Colab | Dini | 0:05 |
| 9 | Alur Notebook Colab | 02 Colab | Dini | 0:50 |
| 10 | Langkah 1–2: Load & Cek Data | 02 Colab | Dini | 1:00 |
| 11 | Langkah 3: Split & Scaling | 02 Colab | Dini | 0:50 |
| 12 | Langkah 4: Ranking Fitur | 02 Colab | Dini | 0:50 |
| 13 | Lima Metode Seleksi Fitur | 02 Colab | Dini | 1:00 |
| 14 | Langkah 5: HPO & Cari k Terbaik | 02 Colab | Ahmad | 1:15 |
| 15 | Skor CV vs Jumlah Fitur | 02 Colab | Dini + Ahmad | 1:00 |
| 16 | Langkah 6: Tuning Akhir | 02 Colab | Ahmad | 1:00 |
| 17 | Hasil Evaluasi Model | 02 Colab | Dini + Ahmad | 1:15 |
| 18 | Langkah 7: Evaluasi & Simpan | 02 Colab | Ahmad | 1:00 |
| 19 | Evaluasi Kritis | 02 Colab | Dini | 1:00 |
| 20 | Bagian 03: Web App | 03 Web | Ahmad | 0:05 |
| 21 | Arsitektur Sistem | 03 Web | Ahmad | 1:00 |
| 22 | Fitur Aplikasi Web | 03 Web | Ahmad | 0:45 |
| 23 | Tampilan: Model & Hasil Prediksi | 03 Web | Ahmad | 1:15 |
| 24 | Tampilan: Info Model | 03 Web | Ahmad | 0:45 |
| 25 | Alur Prediksi | 03 Web | Ahmad | 1:00 |
| 26 | Retrain & Versi Model | 03 Web | Ahmad | 1:00 |
| 27 | Kesimpulan | Penutup | Dini | 1:00 |
| 28 | Sesi Tanya Jawab | Penutup | Dini + Ahmad | - |
| 29 | Terima Kasih | Penutup | Ahmad | - |

---

## Slide 1 — Cover
*Pembuka · Ahmad · 0:30*

**Tampil di slide**

- Tugas
- Besar
- ILMU DATA LANJUT  ·  GCK3CAB3 Klasifikasi Postingan Berbagi Pengetahuan (KSC) pada Facebook Random Forest & XGBoost  ·  Seleksi Fitur  ·  HPO  ·  Deployment Web Ahmad Nidzomunnashil (607012400122)  ·  Mardini Dwi Putri (607012430015)

**Naskah**

> Assalamualaikum, selamat pagi/siang Bapak/Ibu dan teman-teman. Saya Ahmad Nidzomunnashil bersama Mardini Dwi Putri. Kami mempresentasikan tugas besar Ilmu Data Lanjut: klasifikasi postingan berbagi pengetahuan atau KSC di Facebook. Sesuai ketentuan satu orang satu metode, Dini memegang Random Forest dan saya memegang XGBoost. Keduanya kami lengkapi dengan seleksi fitur, optimasi hyperparameter, dan deployment ke web.

---

## Slide 2 — Agenda Presentasi
*Pembuka · Ahmad · 0:20*

**Tampil di slide**

- 01 Dataset & Studi Kasus Masalah KSC, sumber data, dan 21 fitur TPB
- 02 Google Colab (.ipynb) Persiapan data, seleksi fitur, HPO, evaluasi
- 03 Web Apps Laravel (PHP) + Python + model hasil training

**Naskah**

> Ada tiga bagian: dataset dan studi kasus, lalu langkah-langkah di notebook Google Colab, dan terakhir aplikasi web tempat model di-deploy. Bagian dataset akan dibawakan Dini.

---

## Slide 3 — Bagian 01: Dataset
*01 Dataset · Dini · 0:05*

**Tampil di slide**

- Dataset
- Studi kasus, profil dataset, dan fitur TPB

**Naskah**

> Terima kasih. Kita mulai dari dataset dan studi kasus.

---

## Slide 4 — Studi Kasus
*01 Dataset · Dini · 0:50*

**Tampil di slide**

- Masalah: mengklasifikasikan postingan Facebook panjang (≥ 5 kalimat) berbahasa Indonesia menjadi KSC (berbagi pengetahuan) atau NKSC (bukan). Fitur diturunkan dari kerangka Theory of Planned Behavior (TPB).

**Naskah**

> Kasus kami adalah mengklasifikasikan postingan Facebook panjang berbahasa Indonesia, yaitu postingan dengan minimal lima kalimat, menjadi KSC (berbagi pengetahuan) atau NKSC (bukan). Contoh KSC adalah postingan berisi tips atau penjelasan yang berguna bagi orang lain. Fiturnya tidak berasal dari teks mentah, tetapi diturunkan dari Theory of Planned Behavior, teori psikologi tentang niat seseorang melakukan suatu perilaku.

---

## Slide 5 — Profil Dataset
*01 Dataset · Dini · 1:00*

**Tampil di slide**

- 71% NKSC
- NKSC (bukan berbagi): 1.307
- KSC (berbagi pengetahuan): 534
- 1.841 postingan Facebook panjang
- 81 pengguna (Des 2019 – Apr 2021)
- 21 fitur numerik S1–S21
- 0 missing value
- Sumber: Yuliazmi dkk. (ITS & Univ. Budi Luhur), Mendeley Data 2026, DOI 10.17632/6y6fgjcysj.1, lisensi CC BY 4.0
- Grafik: label distribution

**Naskah**

> Datasetnya data nyata dari Mendeley Data 2026, disusun peneliti ITS dan Universitas Budi Luhur, lisensi CC BY 4.0. Isinya 1.841 postingan dari 81 pengguna, Desember 2019 sampai April 2021, dengan 21 fitur numerik dan tanpa missing value. Yang penting: kelasnya tidak seimbang, 71 persen NKSC dan 29 persen KSC. Jadi model yang selalu menebak NKSC pun sudah dapat akurasi 71 persen, dan angka ini menjadi batas bawah yang harus dikalahkan.

---

## Slide 6 — Fitur Berbasis TPB
*01 Dataset · Dini · 0:50*

**Tampil di slide**

- Attitude S1–S9  ·  9 fitur Gender, usia, pekerjaan, pendidikan, jumlah medsos, total postingan, postingan panjang, jumlah kata & kalimat
- Subjective Norm S10–S16  ·  7 fitur Emosi & sentimen dominan, jenis postingan, waktu & hari posting, jumlah like & komentar
- Perceived Behavioral Control S17–S21  ·  5 fitur Periode COVID, ada media, kategori topik, tipe pertemanan, jumlah teman di-tag

**Naskah**

> 21 fitur dibagi ke tiga komponen TPB. Attitude S1 sampai S9 berisi profil pengguna dan panjang postingan. Subjective Norm S10 sampai S16 berisi emosi, sentimen, waktu posting, serta jumlah like dan komentar. Perceived Behavioral Control S17 sampai S21 berisi periode COVID, keberadaan media, topik, tipe pertemanan, dan teman yang di-tag. Fitur kategorik sudah berupa kode angka dari penyusun dataset, jadi tidak perlu encoding.

---

## Slide 7 — Tujuan & Metode
*01 Dataset · Dini + Ahmad · 1:00*

**Tampil di slide**

- Random Forest Dipegang: Mardini Dwi Putri Ensemble bagging: banyak decision tree, hasil akhir lewat voting mayoritas HPO: n_estimators, max_depth, min_samples_split, min_samples_leaf
- XGBoost Dipegang: Ahmad Nidzomunnashil Gradient boosting: pohon dibangun bertahap untuk memperbaiki error sebelumnya HPO: n_estimators, max_depth, learning_rate, subsample
- Tujuan: membandingkan model baseline (21 fitur + HPO) dengan model seleksi fitur + HPO, lalu men-deploy keduanya ke aplikasi web.

**Naskah**

> [Dini] Saya memegang Random Forest: kumpulan banyak decision tree yang dilatih pada sampel bootstrap dan subset fitur acak, lalu hasilnya ditentukan lewat voting. [Ahmad] Saya memegang XGBoost: gradient boosting, di mana pohon dibangun berurutan dan setiap pohon memperbaiki kesalahan pohon sebelumnya. [Dini] Tujuan kami membandingkan model baseline 21 fitur dengan model hasil seleksi fitur. Keduanya sudah dituning, lalu keempat model di-deploy ke web.

---

## Slide 8 — Bagian 02: Google Colab
*02 Colab · Dini · 0:05*

**Tampil di slide**

- Colab
- Notebook Google Colab: seleksi fitur, HPO, dan evaluasi

**Naskah**

> Selanjutnya langkah-langkah di notebook Google Colab.

---

## Slide 9 — Alur Notebook Colab
*02 Colab · Dini · 0:50*

**Tampil di slide**

- Load Data
- Mount Google Drive atau upload file CSV
- Cek Kualitas
- 0 missing value, 1 duplikat, 81 pengguna
- Split & Scaling
- Stratified 70:30, StandardScaler di-fit pada train
- Ranking Fitur
- 5 metode filter, dihitung hanya dari data train
- Cari k Terbaik
- k = 1..21 × GridSearchCV (recall_weighted)
- Tuning Akhir
- Grid penuh 5-fold untuk model terbaik & baseline
- Evaluasi & Simpan
- Uji test, AUC lintas pengguna, simpan .pkl
- Anti-leakage k dipilih dari skor CV, bukan skor test
- notebooks/tubes_ksc_rf_xgb.ipynb  ·  jalan di Google Colab maupun lokal  ·  angka identik dengan web (random_state = 0)

**Naskah**

> Ini peta tujuh langkah notebook kami. Setiap langkah akan kami tunjukkan dari screenshot Colab-nya di slide berikut. Satu prinsip yang kami jaga adalah anti-leakage: ranking fitur hanya dihitung dari data train, dan jumlah fitur terbaik dipilih dari skor cross-validation, bukan dari skor test.

---

## Slide 10 — Langkah 1–2: Load & Cek Data
*02 Colab · Dini · 1:00*

**Tampil di slide**

- Sel 7 · load dari Google Drive + cek kualitas
- Sel 8 · distribusi label
- Temuan 1.841 × 23 kolom, 0 missing value, 1 duplikat 81 pengguna; median 7 postingan per pengguna (maks 433) Kelas tidak seimbang 71 : 29 → batas bawah akurasi 71%

**Naskah**

> Di sel 7, notebook mendeteksi apakah berjalan di Colab. Kalau ya, Google Drive di-mount dan CSV dibaca dari folder ksc; kalau file tidak ada, notebook meminta upload. Lalu dicek kualitasnya: 1.841 baris, 0 missing value, 1 duplikat, 81 pengguna. Sel 8 menunjukkan distribusi label 71 banding 29, yang menjadi batas bawah akurasi.

---

## Slide 11 — Langkah 3: Split & Scaling
*02 Colab · Dini · 0:50*

**Tampil di slide**

- Sel 12 · split stratified 70:30 + StandardScaler
- Kenapa begini? Stratified: proporsi 71 : 29 sama di train & test Scaler di-fit hanya di train agar test tidak bocor RF & XGBoost tidak butuh scaling; scaling dipakai untuk metode FS berbasis jarak/varians (ReliefF, Fisher) groups = pengguna, untuk uji lintas pengguna

**Naskah**

> Data dibagi 70:30 secara stratified supaya proporsi kelas sama di train dan test: 1.288 dan 553 baris. StandardScaler hanya di-fit pada train agar informasi test tidak bocor. Random Forest dan XGBoost sebenarnya tidak butuh scaling karena berbasis pohon, tetapi metode seleksi fitur seperti ReliefF dan Fisher memakai jarak dan varians, sehingga scaling tetap kami lakukan.

---

## Slide 12 — Langkah 4: Ranking Fitur
*02 Colab · Dini · 0:50*

**Tampil di slide**

- Sel 16 · peringkat fitur dari 5 metode (data train)
- Yang terlihat S6_TotalFBPosts peringkat 1 di 4 dari 5 metode Fisher Score dan F-Score identik (kasus 2 kelas) ReliefF berbeda sendiri: memilih fitur postingan (hari posting, sentimen) Kode 5 metode ditulis sendiri (sel 14), setara skfeature

**Naskah**

> Sel 16 menampilkan peringkat 21 fitur dari lima metode, dihitung dari data train saja. Total postingan Facebook, S6, menjadi peringkat pertama di empat metode. Fisher Score dan F-Score menghasilkan urutan yang sama persis karena untuk dua kelas keduanya setara. ReliefF berbeda sendiri karena memilih fitur tingkat postingan.

---

## Slide 13 — Lima Metode Seleksi Fitur
*02 Colab · Dini · 1:00*

**Tampil di slide**

- Diimplementasikan sendiri dengan numpy/sklearn (setara skfeature) 4 dari 5 metode menaruh S6_TotalFBPosts di peringkat 1; ReliefF berbeda sendiri
- Tabel 5 baris: Metode | Prinsip | Top-3 fitur (data train)

**Naskah**

> Kelima metode bertipe filter dan kami implementasikan sendiri dengan numpy dan scikit-learn. Fisher Score membandingkan sebaran antar-kelas dengan variansi dalam kelas. ReliefF memberi bobot dari tetangga terdekat. Chi-Square menguji ketergantungan fitur dengan label. F-Score memakai uji F ANOVA. mRMR mencari fitur yang relevan tapi tidak saling redundan. Tabel ini merangkum prinsip dan tiga fitur teratas tiap metode.

---

## Slide 14 — Langkah 5: HPO & Cari k Terbaik
*02 Colab · Ahmad · 1:15*

**Tampil di slide**

- Sel 18 · algoritma & grid hyperparameter
- Sel 20 · loop metode FS × k = 1..21 + GridSearchCV
- Tahap 1: grid kecil, 3-fold, 2 × 5 × 21 = 210 GridSearchCV k terbaik dipilih dari skor CV (recall_weighted), bukan test RF → Chi-Square k = 6 · XGB → Fisher k = 11

**Naskah**

> Bagian ini saya lanjutkan. Di sel 18 kami definisikan algoritma dan dua grid: grid kecil untuk pencarian dan grid penuh untuk tuning akhir. Di sel 20, untuk setiap algoritma, setiap metode seleksi fitur, dan setiap k dari 1 sampai 21, kami jalankan GridSearchCV 3-fold. Totalnya 210 kali, selesai sekitar 70 detik. Kombinasi terbaik dipilih dari skor CV recall_weighted, bukan skor test. Hasilnya Random Forest terbaik dengan Chi-Square 6 fitur, XGBoost dengan Fisher Score 11 fitur.

---

## Slide 15 — Skor CV vs Jumlah Fitur
*02 Colab · Dini + Ahmad · 1:00*

**Tampil di slide**

- RF terbaik: Chi-Square, k = 6 (CV 0,7337)
- XGB terbaik: Fisher Score, k = 11 (CV 0,7337)
- Grafik: Random Forest
- Grafik: XGBoost

**Naskah**

> [Dini] Di grafik kiri, Random Forest mencapai puncak di Chi-Square dengan 6 fitur, skor CV 0,7337. [Ahmad] Di grafik kanan, XGBoost mencapai puncak di Fisher Score dengan 11 fitur, skor yang sama 0,7337. Garis Fisher dan F-Score kami gabung karena identik. ReliefF dan mRMR cenderung lebih rendah dan butuh lebih banyak fitur.

---

## Slide 16 — Langkah 6: Tuning Akhir
*02 Colab · Ahmad · 1:00*

**Tampil di slide**

- Sel 26 · grid penuh 5-fold + AUC lintas pengguna
- Hasil tuning Baseline (21 fitur) dan +FS sama-sama dituning grid penuh RF + FS (Chi-Square, 6): S6, S7, S1, S3, S5, S8 · depth 10, 100 trees XGB + FS (Fisher, 11): semua S1–S9 + S20, S18 · lr 0.05, depth 3, 300 trees

**Naskah**

> Di sel 26, kombinasi terbaik dan baseline 21 fitur dituning ulang dengan grid penuh 5-fold. Kami juga menghitung AUC lintas pengguna dengan StratifiedGroupKFold, di mana semua postingan seorang pengguna masuk ke fold yang sama. Parameter terbaik XGBoost + FS adalah learning rate 0,05, max_depth 3, dan 300 pohon. Random Forest + FS memakai max_depth 10 dan 100 pohon.

---

## Slide 17 — Hasil Evaluasi Model
*02 Colab · Dini + Ahmad · 1:15*

**Tampil di slide**

- Data test 553 postingan  ·  F1 = weighted average  ·  baris tersorot = model terbaik
- 77,22% akurasi XGBoost + FS (+2,7 poin)
- 11 / 21 fitur cukup untuk model terbaik
- 44,4% recall KSC, naik dari 31,3%
- Tabel 5 baris: Model | Metode FS | Fitur | Accuracy | F1 | Recall KSC | AUC lintas user

**Naskah**

> [Ahmad] Pada 553 data test, model terbaik adalah XGBoost + Fisher Score: 11 fitur, akurasi 77,22 persen, F1 75,71 persen, dan recall KSC naik dari 31,3 ke 44,4 persen dibanding XGBoost semua fitur. [Dini] Untuk Random Forest, Chi-Square memangkas fitur dari 21 ke 6, dan akurasinya hanya turun 0,7 poin. Modelnya jauh lebih sederhana dengan performa hampir sama.

---

## Slide 18 — Langkah 7: Evaluasi & Simpan
*02 Colab · Ahmad · 1:00*

**Tampil di slide**

- Sel 30 · classification report XGB + FS & confusion matrix 4 model
- Sel 32 · tebak kelas mayoritas
- Sel 35 · simpan artefak untuk web
- XGB + FS menemukan 71 dari 160 postingan KSC (recall 44,4%) vs XGB 50 (31,3%); tebak mayoritas: akurasi 71,07% tapi recall KSC 0%

**Naskah**

> Sel 30 menampilkan classification report dan confusion matrix keempat model. XGBoost + FS menemukan 71 dari 160 postingan KSC, sedangkan XGBoost baseline 50. Sel 32 adalah pembanding tebak mayoritas: akurasi 71 persen tetapi tidak pernah menemukan KSC. Terakhir sel 35 menyimpan scaler, model, dan metrik sebagai file pickle dan JSON. Inilah artefak yang dipakai web.

---

## Slide 19 — Evaluasi Kritis
*02 Colab · Dini · 1:00*

**Tampil di slide**

- Baseline mayoritas 71,07%. Model terbaik hanya +6,2 poin di atasnya; lebih dari separuh postingan KSC masih terlewat.
- Fitur didominasi profil pengguna (S1–S7). Nilainya sama untuk semua postingan seorang pengguna, jadi model sebagian “mengenali pengguna”.
- AUC lintas pengguna hanya 0,58–0,61. Diuji dengan StratifiedGroupKFold (grup = pengguna): generalisasi ke pengguna baru masih lemah.

**Naskah**

> Kami juga perlu jujur soal keterbatasannya. Pertama, model terbaik hanya sekitar 6 poin di atas tebak mayoritas. Kedua, fitur terpilih didominasi profil pengguna, S1 sampai S7, yang nilainya sama untuk semua postingan orang yang sama. Ketiga, saat diuji per pengguna dengan StratifiedGroupKFold, AUC-nya hanya 0,58 sampai 0,61. Jadi kemampuan model pada pengguna baru masih lemah, dan ini keterbatasan dataset yang hanya berisi 81 pengguna.

---

## Slide 20 — Bagian 03: Web App
*03 Web · Ahmad · 0:05*

**Tampil di slide**

- Web App
- Deployment: Laravel (PHP) + Python + model

**Naskah**

> Bagian terakhir: deployment model ke aplikasi web.

---

## Slide 21 — Arsitektur Sistem
*03 Web · Ahmad · 1:00*

**Tampil di slide**

- Browser Blade + Bootstrap 5.3 + Chart.js
- Laravel 12 (PHP) Validasi input, login, admin, queue
- predict.py Python: scikit-learn, XGBoost, pickle
- MySQL predictions, model_versions, active_models
- Artefak model versions/<id>/*.pkl + active_version.json
- HTTP
- proc_open JSON
- Queue worker: RetrainModelsJob → train_models.py → versi baru (pending)
- 4 model siap pakai rf_base rf_fs xgb_base xgb_fs

**Naskah**

> Pengguna mengakses lewat browser. Backend-nya Laravel 12 dengan PHP untuk validasi, login, admin, dan queue. Untuk prediksi, Laravel memanggil predict.py lewat proc_open dan bertukar data dalam format JSON. Python memuat model pickle dari versi yang sedang aktif, dan semua prediksi serta versi model disimpan di MySQL. Ada empat model yang bisa dipilih.

---

## Slide 22 — Fitur Aplikasi Web
*03 Web · Ahmad · 0:45*

**Tampil di slide**

- Prediksi
- Kuesioner 19 pertanyaan → 21 fitur, atau upload CSV
- Riwayat
- Semua prediksi pengguna beserta detail per record
- Info Model
- Metrik test, fitur terpilih, grafik skor CV vs k
- Panel Admin
- Kelola user & prediksi, ekspor data
- Versi Model
- Approve / tolak hasil retrain, pilih versi aktif
- Retrain Otomatis
- Tiap N prediksi, model dilatih ulang di queue

**Naskah**

> Pengguna tidak mengisi 21 angka mentah, melainkan kuesioner 19 pertanyaan yang kami petakan ke 21 fitur. Misalnya, jumlah kata dan kalimat dihitung otomatis dari teks postingan. Bisa juga upload CSV untuk banyak postingan sekaligus. Fitur lainnya: riwayat, info model, panel admin, versi model, dan retrain otomatis.

---

## Slide 23 — Tampilan: Model & Hasil Prediksi
*03 Web · Ahmad · 1:15*

**Tampil di slide**

- Halaman Prediksi · pilihan 4 model (bawaan XGBoost + FS)
- Teks sama · profil sering posting → NKSC 72,22%
- Teks sama · profil jarang posting → NKSC 95,37%
- Isi postingan identik, hanya profil berubah → confidence bergeser: model bergantung pada fitur profil (S6–S7)

**Naskah**

> Di halaman prediksi, pengguna memilih satu dari empat model, defaultnya XGBoost + FS. Di bawah ada temuan menarik: kami memasukkan teks postingan yang sama persis, berisi tips, tapi dengan profil berbeda. Hasilnya tetap NKSC, tetapi confidence-nya bergeser dari 72 ke 95 persen hanya karena profil berubah. Ini bukti langsung bahwa model banyak bergantung pada fitur profil, sesuai evaluasi kritis tadi. (Kalau ada waktu, lanjutkan dengan demo live di browser.)

---

## Slide 24 — Tampilan: Info Model
*03 Web · Ahmad · 0:45*

**Tampil di slide**

- Halaman Info Model · baseline vs seleksi fitur
- Dibaca dari versi aktif Skor CV, metrik test, AUC pengguna baru Parameter terbaik GridSearchCV Fitur terpilih per model + FS Sumber: metrics.json & fs_results.json

**Naskah**

> Halaman Info Model menampilkan hasil seleksi fitur dan HPO secara langsung dari file metrics.json dan fs_results.json milik versi model yang aktif: skor CV, metrik test, AUC pengguna baru, parameter terbaik, dan fitur terpilih. Angkanya identik dengan notebook karena langkah dan random_state-nya sama.

---

## Slide 25 — Alur Prediksi
*03 Web · Ahmad · 1:00*

**Tampil di slide**

- Laravel: PredictionController Validasi 21 fitur + pilihan model (4 key) Kirim JSON ke predict.py lewat proc_open Simpan hasil ke tabel predictions
- Python: predict.py Baca versi aktif dari active_version.json Load scaler + model, pilih kolom fitur model Kembalikan prediction, confidence, label
- Panel potongan kode

**Naskah**

> Satu kali prediksi berjalan seperti ini. PredictionController memvalidasi fitur dan pilihan model, lalu menjalankan predict.py dan mengirim JSON lewat stdin. predict.py membaca versi aktif, memuat scaler dan model, memilih kolom fitur model, lalu mengembalikan kelas, confidence, dan label. Hasilnya disimpan ke tabel predictions.

---

## Slide 26 — Retrain & Versi Model
*03 Web · Ahmad · 1:00*

**Tampil di slide**

- Prediksi Masuk
- Setiap prediksi tersimpan di tabel predictions
- Pemicu
- Total prediksi mencapai kelipatan RETRAIN_EVERY (default 50)
- Queue Job
- RetrainModelsJob gabung data lalu jalankan train_models.py
- Versi Pending
- Artefak & metrik baru disimpan di versions/<id>
- Approve Admin
- Admin pilih versi aktif per model → active_version.json
- Pengaman: versi dari dataset lain (dicek lewat schema.json) tidak bisa diaktifkan, dan versi pending baru dipakai setelah di-approve admin.

**Naskah**

> Setiap kelipatan RETRAIN_EVERY prediksi, defaultnya 50, sistem menjalankan RetrainModelsJob di queue. Job ini menggabungkan data dan menjalankan train_models.py dengan langkah yang sama seperti notebook. Hasilnya menjadi versi pending yang baru dipakai setelah admin meng-approve-nya. Versi dari dataset berbeda tidak bisa diaktifkan karena dicek lewat schema.json.

---

## Slide 27 — Kesimpulan
*Penutup · Dini · 1:00*

**Tampil di slide**

- Studi kasus KSC: 1.841 postingan, 21 fitur TPB, kelas tidak seimbang (71 : 29) XGBoost + Fisher Score (11 fitur) terbaik: akurasi 77,22%, F1 75,71% RF + Chi-Square memangkas 71% fitur (tinggal 6) dengan akurasi hampir sama Model ter-deploy di web Laravel + Python, lengkap dengan retrain & versioning Keterbatasan: AUC lintas pengguna 0,58–0,61, perlu data pengguna lebih beragam

**Naskah**

> Kesimpulannya: XGBoost + Fisher Score dengan 11 fitur adalah model terbaik, akurasi 77,22 persen. Random Forest + Chi-Square memangkas 71 persen fitur dengan akurasi hampir sama. Semua model sudah ter-deploy di web dengan retrain dan versioning. Keterbatasannya, AUC lintas pengguna masih 0,58 sampai 0,61, jadi dibutuhkan data dari lebih banyak pengguna.

---

## Slide 28 — Sesi Tanya Jawab
*Penutup · Dini + Ahmad · -*

**Tampil di slide**

- Sesi Tanya Jawab

**Naskah**

> Demikian presentasi kami. Silakan bertanya. (Pertanyaan tentang RF dijawab Dini, tentang XGBoost dijawab Ahmad, lihat daftar antisipasi di file naskah.)

---

## Slide 29 — Terima Kasih
*Penutup · Ahmad · -*

**Tampil di slide**

- Terima
- Kasih

**Naskah**

> Terima kasih atas perhatiannya. Wassalamualaikum.

---

## Antisipasi Pertanyaan (Ilmu Data Lanjut)

Jawaban singkat untuk dihafal. Angka sama dengan slide dan notebook.

### Untuk Dini (Random Forest)

**1. Kenapa RF memakai Chi-Square, dan kenapa cuma 6 fitur?**
Karena kombinasi itu yang memberi skor CV (recall_weighted, 3-fold) tertinggi untuk RF, yaitu 0,7337. Kami menguji 5 metode × k = 1..21. Dengan 6 fitur akurasi test 74,68%, hanya 0,7 poin di bawah RF 21 fitur (75,41%), padahal fiturnya berkurang 71%.

**2. Kalau akurasinya justru turun, apa gunanya seleksi fitur?**
Model lebih sederhana, lebih cepat, dan lebih mudah dijelaskan, dengan performa hampir sama. Recall KSC juga tetap 35,6%. Jadi 15 fitur lainnya hampir tidak menambah informasi untuk RF.

**3. Apa arti hyperparameter RF yang dituning?**
`n_estimators` = jumlah pohon (terbaik 100). `max_depth` = kedalaman pohon (10, untuk membatasi overfitting). `min_samples_split` = minimal sampel agar node boleh dipecah (5). `min_samples_leaf` = minimal sampel di daun (2).

**4. Bagaimana cara kerja Chi-Square sebagai seleksi fitur?**
Chi-Square menguji apakah nilai fitur bergantung pada label, dengan membandingkan frekuensi teramati dan frekuensi harapan. Makin besar skornya, makin berkaitan dengan label. Syaratnya nilai fitur tidak negatif, jadi skor dihitung dari data min-max (0–1).

**5. Kenapa memakai StratifiedGroupKFold?**
Satu pengguna punya banyak postingan dengan fitur profil yang sama. Kalau postingan seorang pengguna ada di train sekaligus di test, model bisa "menghafal pengguna". Dengan GroupKFold, semua postingan seorang pengguna masuk ke fold yang sama, sehingga AUC (0,58–0,61) mencerminkan kemampuan pada pengguna baru.

### Untuk Ahmad (XGBoost)

**1. Kenapa XGBoost memakai Fisher Score dengan 11 fitur?**
Kombinasi itu memberi skor CV tertinggi untuk XGB (0,7337). Hasilnya model terbaik: akurasi 77,22%, F1 75,71%, dan recall KSC naik dari 31,3% ke 44,4%.

**2. Fisher Score dan F-Score kok hasilnya sama?**
Untuk dua kelas, Fisher Score (sebaran antar-kelas dibagi variansi dalam kelas) sebanding dengan statistik F ANOVA, sehingga urutan fiturnya identik. Karena itu garis keduanya di grafik digabung.

**3. Apa arti learning_rate dan subsample?**
`learning_rate` (0,05) = seberapa besar kontribusi tiap pohon baru. Nilai kecil butuh lebih banyak pohon (300), tetapi lebih stabil. `subsample` (0,8) = setiap pohon dilatih pada 80% sampel acak untuk mengurangi overfitting. `max_depth` 3 = pohon dangkal (weak learner), khas boosting.

**4. Apa beda boosting (XGB) dengan bagging (RF)?**
Bagging melatih banyak pohon secara paralel pada sampel bootstrap lalu melakukan voting, sehingga variance turun. Boosting melatih pohon berurutan, di mana setiap pohon memperbaiki error (gradien loss) pohon sebelumnya, sehingga bias turun.

**5. Bagaimana model dari notebook dipakai di web?**
Sel 35 menyimpan scaler, model, dan metrik (.pkl/.json). Laravel menjalankan `predict.py` lewat `proc_open` dan mengirim JSON via stdin. Python memuat artefak versi aktif dan mengembalikan kelas serta confidence.

**6. Apa yang terjadi saat retrain?**
Setiap 50 prediksi (`RETRAIN_EVERY`), job queue menjalankan `train_models.py` dengan langkah yang sama seperti notebook. Hasilnya menjadi versi pending dan baru aktif setelah admin approve. Versi dari dataset lain ditolak lewat `schema.json`.

### Pertanyaan umum (siapa saja)

**1. RF dan XGBoost tidak butuh scaling, kenapa tetap pakai StandardScaler?**
Benar, model pohon tidak terpengaruh skala. Scaling dibutuhkan oleh metode seleksi fitur yang berbasis jarak dan varians (ReliefF, Fisher). Scaler hanya di-fit pada data train.

**2. Kenapa memakai recall_weighted sebagai scoring?**
Kelasnya tidak seimbang (71:29). Akurasi saja bisa menipu, karena tebak mayoritas pun sudah 71%. Recall weighted menghitung recall tiap kelas lalu dibobot dengan jumlah sampelnya.

**3. Apakah ada data leakage?**
Ranking fitur dihitung dari data train saja. k dipilih dari skor CV, bukan skor test. Scaler di-fit di train. Data test 553 baris hanya dipakai di akhir.

**4. Kenapa hasil prediksi di web dengan teks tips tetap "Bukan Berbagi Pengetahuan"?**
Fitur yang paling berpengaruh adalah profil pengguna (S6 total postingan, S7 postingan panjang), bukan isi teks. Saat teks dibuat sama dan hanya profil yang diubah, confidence bergeser dari 72% ke 95%. Ini sesuai evaluasi kritis: model sebagian "mengenali pengguna".

**5. Apakah 77% itu bagus?**
Hanya +6,2 poin di atas tebak mayoritas (71,07%), dan AUC lintas pengguna sekitar 0,6. Jadi masih ada ruang perbaikan, misalnya dengan fitur dari isi teks (TF-IDF/embedding), data dari lebih banyak pengguna, atau class weighting.

**6. Kenapa tidak memakai SMOTE atau class_weight?**
Fokus tugas ini adalah seleksi fitur dan HPO. Imbalance kami tangani lewat split stratified dan scoring recall_weighted. Class weighting bisa menjadi pengembangan berikutnya untuk menaikkan recall KSC.

**7. Output di Colab terlihat ada path Windows (`..\storage\...`)?**
Notebook yang sama dijalankan lokal maupun di Colab. Kode otomatis mendeteksi Colab lalu me-mount Google Drive (lihat sel 7). Output yang tersimpan berasal dari run lokal, dan angkanya identik karena `random_state` sama.
