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

- 64% NKSC
- NKSC (bukan berbagi): 903
- KSC (berbagi pengetahuan): 505
- 1.408 postingan (data awal: 1.841)
- 80 pengguna (revisi: vr291 dengan 433 postingan dikeluarkan)
- 21 fitur numerik S1–S21
- 0 missing value
- Sumber: Yuliazmi dkk. (ITS & Univ. Budi Luhur), Mendeley Data 2026, DOI 10.17632/6y6fgjcysj.1, lisensi CC BY 4.0
- Grafik: label distribution

**Naskah**

> Datasetnya data nyata dari Mendeley Data 2026, disusun peneliti ITS dan Universitas Budi Luhur, lisensi CC BY 4.0. Data awalnya 1.841 postingan dari 81 pengguna, Desember 2019 sampai April 2021. Setelah direvisi, satu pengguna yang punya 433 postingan kami keluarkan, sehingga yang dipakai 1.408 postingan dari 80 pengguna, dengan 21 fitur numerik dan tanpa missing value. Kelasnya masih tidak seimbang, 64 persen NKSC dan 36 persen KSC. Jadi model yang selalu menebak NKSC pun sudah dapat akurasi 64 persen, dan angka ini menjadi batas bawah yang harus dikalahkan.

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
- Keluarkan vr291; 0 missing value, 80 pengguna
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
- notebooks/tubes_ksc_rf_xgb.ipynb  ·  jalan di Google Colab maupun lokal  ·  random_state = 0

**Naskah**

> Ini peta tujuh langkah notebook kami. Setiap langkah akan kami tunjukkan dari screenshot Colab-nya di slide berikut. Satu prinsip yang kami jaga adalah anti-leakage: ranking fitur hanya dihitung dari data train, dan jumlah fitur terbaik dipilih dari skor cross-validation, bukan dari skor test. Data test baru dipakai di akhir.

---

## Slide 10 — Langkah 1–2: Load & Cek Data
*02 Colab · Dini · 1:00*

**Tampil di slide**

- Sel 7 · sebaran postingan per pengguna + keluarkan vr291
- Sel 8 · distribusi label
- Temuan & revisi 4 dari 81 pengguna punya > 100 postingan: 433, 168, 150, 108 vr291 punya 433 postingan (23,5% data), hanya 6,7% KSC → dikeluarkan Data 1.841 → 1.408 postingan, 80 pengguna, 0 duplikat Rasio kelas 71 : 29 → 64 : 36; batas bawah akurasi 64%

**Naskah**

> Di sel 7 kami memeriksa berapa postingan yang dimiliki tiap pengguna. Dari 81 pengguna, hanya empat yang punya lebih dari 100 postingan. Yang paling janggal adalah vr291: 433 postingan, hampir seperempat data, dan hanya 6,7 persen yang KSC. Pengguna ini kami keluarkan, sedangkan yang lain tetap dipertahankan. Data menjadi 1.408 postingan dari 80 pengguna, tanpa missing value dan tanpa duplikat. Sel 8 menunjukkan rasio kelas berubah dari 71 banding 29 menjadi 64 banding 36, dan 64 persen ini menjadi batas bawah akurasi.

---

## Slide 11 — Langkah 3: Split & Scaling
*02 Colab · Dini · 0:50*

**Tampil di slide**

- Sel 12 · split stratified 70:30 + StandardScaler
- Kenapa begini? Stratified: proporsi 64 : 36 sama di train & test Scaler di-fit hanya di train agar test tidak bocor RF & XGBoost tidak butuh scaling; scaling dipakai untuk metode FS berbasis jarak/varians (ReliefF, Fisher) groups = pengguna, untuk uji lintas pengguna

**Naskah**

> Data dibagi 70:30 secara stratified supaya proporsi kelas sama di train dan test: 985 dan 423 baris. StandardScaler hanya di-fit pada train agar informasi test tidak bocor. Random Forest dan XGBoost sebenarnya tidak butuh scaling karena berbasis pohon, tetapi metode seleksi fitur seperti ReliefF dan Fisher memakai jarak dan varians, sehingga scaling tetap kami lakukan.

---

## Slide 12 — Langkah 4: Ranking Fitur
*02 Colab · Dini · 0:50*

**Tampil di slide**

- Sel 16 · peringkat fitur dari 5 metode (data train)
- Yang terlihat S9_SentenceCount peringkat 1 di Fisher, F-Score, dan Chi-Square Fisher Score dan F-Score identik (kasus 2 kelas) ReliefF berbeda: mengutamakan profil pengguna (usia, pendidikan, jumlah medsos) S6_TotalFBPosts turun dari peringkat 1 (data awal) ke 3–4 di ketiga metode itu

**Naskah**

> Sel 16 menampilkan peringkat 21 fitur dari lima metode, dihitung dari data train saja. Jumlah kalimat, S9, menjadi peringkat pertama di Fisher, F-Score, dan Chi-Square. Fisher Score dan F-Score menghasilkan urutan yang sama persis karena untuk dua kelas keduanya setara. ReliefF berbeda karena mengutamakan profil pengguna seperti usia dan pendidikan. Yang menarik, di data awal S6 atau total postingan di peringkat pertama pada empat dari lima metode. Setelah vr291 dikeluarkan posisinya turun, jadi peringkat lama itu ikut terdorong oleh satu pengguna.

---

## Slide 13 — Lima Metode Seleksi Fitur
*02 Colab · Dini · 1:00*

**Tampil di slide**

- Diimplementasikan sendiri dengan numpy/sklearn (setara skfeature) 3 dari 5 metode menaruh S9_SentenceCount di peringkat 1; ReliefF dan mRMR berbeda
- Tabel 5 baris: Metode | Prinsip | Top-3 fitur (data train)

**Naskah**

> Kelima metode bertipe filter dan kami implementasikan sendiri dengan numpy dan scikit-learn. Fisher Score membandingkan sebaran antar-kelas dengan variansi dalam kelas. ReliefF memberi bobot dari tetangga terdekat. Chi-Square menguji ketergantungan fitur dengan label. F-Score memakai uji F ANOVA. mRMR mencari fitur yang relevan tapi tidak saling redundan. Tabel ini merangkum prinsip dan tiga fitur teratas tiap metode.

---

## Slide 14 — Langkah 5: HPO & Cari k Terbaik
*02 Colab · Ahmad · 1:15*

**Tampil di slide**

- Sel 18 · algoritma & grid hyperparameter
- Sel 20 · loop metode FS × k = 1..21 + GridSearchCV
- Tahap 1: grid kecil, 3-fold, 2 × 5 × 21 = 210 GridSearchCV k dipilih dari skor CV (recall_weighted = akurasi), bukan test; ranking sebelum CV, jadi skor CV sedikit optimistis RF → ReliefF k = 16 · XGB → ReliefF k = 12

**Naskah**

> Bagian ini saya lanjutkan. Di sel 18 kami definisikan algoritma dan dua grid: grid kecil untuk pencarian dan grid penuh untuk tuning akhir. Di sel 20, untuk setiap algoritma, setiap metode seleksi fitur, dan setiap k dari 1 sampai 21, kami jalankan GridSearchCV 3-fold. Totalnya 210 kali, selesai sekitar 80 detik. Kombinasi terbaik dipilih dari skor CV recall_weighted, yang nilainya sama dengan akurasi, bukan dari skor test. Catatannya, ranking fitur dihitung sebelum CV, jadi skor CV-nya sedikit optimistis. Hasilnya keduanya terbaik dengan ReliefF: Random Forest memakai 16 fitur dan XGBoost 12 fitur.

---

## Slide 15 — Skor CV vs Jumlah Fitur
*02 Colab · Dini + Ahmad · 1:00*

**Tampil di slide**

- RF terbaik: ReliefF, k = 16 (CV 0,7046)
- XGB terbaik: ReliefF, k = 12 (CV 0,6903)
- Grafik: Random Forest
- Grafik: XGBoost

**Naskah**

> [Dini] Di grafik kiri, Random Forest mencapai puncak di ReliefF dengan 16 fitur, skor CV 0,7046. [Ahmad] Di grafik kanan, XGBoost juga mencapai puncak di ReliefF, dengan 12 fitur dan skor 0,6903. Garis Fisher dan F-Score kami gabung karena identik. Selisih antar metode di XGBoost sangat tipis, hanya sekitar 0,003, jadi keunggulan ReliefF di sini kecil.

---

## Slide 16 — Langkah 6: Tuning Akhir
*02 Colab · Ahmad · 1:00*

**Tampil di slide**

- Sel 26 · grid penuh 5-fold + AUC lintas pengguna
- Hasil tuning Baseline (21 fitur) dan +FS sama-sama dituning grid penuh RF + FS (ReliefF, 16): S1–S12, S16, S17, S18, S20 · depth 10, 300 trees XGB + FS (ReliefF, 12): S1–S8, S12, S17, S18, S20 · lr 0.05, depth 3, 200 trees

**Naskah**

> Di sel 26, kombinasi terbaik dan baseline 21 fitur dituning ulang dengan grid penuh 5-fold. Kami juga menghitung AUC lintas pengguna dengan StratifiedGroupKFold, di mana semua postingan seorang pengguna masuk ke fold yang sama. Parameter terbaik XGBoost + FS adalah learning rate 0,05, max_depth 3, dan 200 pohon. Random Forest + FS memakai max_depth 10 dan 300 pohon.

---

## Slide 17 — Hasil Evaluasi Model
*02 Colab · Dini + Ahmad · 1:15*

**Tampil di slide**

- Data test 423 postingan (tanpa vr291)  ·  F1 = weighted average  ·  baris tersorot = akurasi tertinggi
- 68,56% akurasi XGBoost (+4,5 poin dari tebak mayoritas)
- 16 / 21 fitur cukup untuk RF, akurasi tetap 68,32%
- 40,1% recall KSC XGBoost, tertinggi
- Tabel 5 baris: Model | Metode FS | Fitur | Accuracy | F1 | Recall KSC | AUC lintas user

**Naskah**

> [Ahmad] Pada 423 data test, akurasi tertinggi adalah XGBoost dengan 21 fitur: akurasi 68,56 persen, F1 66,84 persen, dan recall KSC 40,1 persen. Bedanya dengan Random Forest hanya satu postingan, jadi keduanya praktis setara. XGBoost + FS justru turun ke 65,48 persen, padahal skor CV-nya tertinggi. [Dini] Untuk Random Forest, ReliefF memangkas fitur dari 21 ke 16 dan akurasinya tetap sama, 68,32 persen. Akurasi memang lebih rendah dari versi data awal yang 77 persen, tetapi batas bawahnya juga turun dari 71 ke 64 persen karena pengguna yang mudah ditebak sudah dikeluarkan.

---

## Slide 18 — Langkah 7: Evaluasi & Simpan
*02 Colab · Ahmad · 1:00*

**Tampil di slide**

- Sel 30 · classification report XGBoost & confusion matrix 4 model
- Sel 32 · tebak kelas mayoritas
- Sel 35 · simpan artefak untuk web
- XGBoost menemukan 61 dari 152 postingan KSC (recall 40,1%) vs XGB + FS 55 (36,2%); tebak mayoritas: akurasi 64,07%, recall 0%

**Naskah**

> Sel 30 menampilkan classification report dan confusion matrix keempat model. XGBoost dengan 21 fitur menemukan 61 dari 152 postingan KSC, sedangkan XGBoost + FS 55. Sel 32 adalah pembanding tebak mayoritas: akurasi 64 persen tetapi tidak pernah menemukan KSC. Terakhir sel 35 menyimpan scaler, model, dan metrik sebagai file pickle dan JSON. Format artefak inilah yang dibaca web.

---

## Slide 19 — Evaluasi Kritis
*02 Colab · Dini · 1:00*

**Tampil di slide**

- Baseline mayoritas 64,07%. Model terbaik hanya +4,5 poin di atasnya; sekitar 60% postingan KSC masih terlewat.
- Seleksi fitur condong ke profil pengguna. 6 dari 7 fitur teratas ReliefF adalah S2–S7, sama untuk semua postingan seorang pengguna: model sebagian “mengenali pengguna”.
- AUC lintas pengguna hanya 0,59–0,62. Diuji dengan StratifiedGroupKFold (grup = pengguna): generalisasi ke pengguna baru masih lemah.

**Naskah**

> Kami juga perlu jujur soal keterbatasannya. Pertama, model terbaik hanya sekitar 4,5 poin di atas tebak mayoritas. Kedua, fitur teratas ReliefF didominasi profil pengguna, S2 sampai S7, yang nilainya sama untuk semua postingan orang yang sama. Ketiga, saat diuji per pengguna dengan StratifiedGroupKFold, AUC-nya hanya 0,59 sampai 0,62. Jadi kemampuan model pada pengguna baru masih lemah, dan ini keterbatasan dataset yang hanya berisi 80 pengguna. Satu catatan metode: ranking fitur dihitung sebelum cross-validation, jadi skor CV sedikit terlalu tinggi. Data test tidak ikut dipakai, jadi akurasi test tidak terpengaruh.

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

- Halaman Prediksi · pilihan 4 model (bawaan XGBoost + FS) · model versi data awal
- Teks sama · profil sering posting → NKSC 72,22%
- Teks sama · profil jarang posting → NKSC 95,37%
- Isi postingan identik, hanya profil berubah → confidence bergeser: model bergantung pada fitur profil (S6–S7)

**Naskah**

> Catatan: web masih memakai model versi data awal, sebelum vr291 dikeluarkan. Di halaman prediksi, pengguna memilih satu dari empat model, defaultnya XGBoost + FS. Di bawah ada temuan menarik: kami memasukkan teks postingan yang sama persis, berisi tips, tapi dengan profil berbeda. Hasilnya tetap NKSC, tetapi confidence-nya bergeser dari 72 ke 95 persen hanya karena profil berubah. Ini bukti langsung bahwa model banyak bergantung pada fitur profil, sesuai evaluasi kritis tadi. (Kalau ada waktu, lanjutkan dengan demo live di browser.)

---

## Slide 24 — Tampilan: Info Model
*03 Web · Ahmad · 0:45*

**Tampil di slide**

- Halaman Info Model · baseline vs seleksi fitur · versi data awal (1.841 postingan)
- Dibaca dari versi aktif Skor CV, metrik test, AUC pengguna baru Parameter terbaik GridSearchCV Fitur terpilih per model + FS Sumber: metrics.json & fs_results.json

**Naskah**

> Halaman Info Model menampilkan hasil seleksi fitur dan HPO secara langsung dari file metrics.json dan fs_results.json milik versi model yang aktif: skor CV, metrik test, AUC pengguna baru, parameter terbaik, dan fitur terpilih. Angka di web masih dari versi data awal, 1.841 postingan, jadi berbeda dengan hasil revisi di notebook. Langkah training-nya sama.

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

- Studi kasus KSC: 1.408 postingan (tanpa vr291), 21 fitur TPB, kelas 64 : 36 XGBoost (21 fitur) tertinggi: akurasi 68,56%, F1 66,84%, praktis setara RF RF + ReliefF memangkas 21 fitur ke 16 dengan akurasi tetap 68,32% Model ter-deploy di web Laravel + Python, lengkap dengan retrain & versioning Keterbatasan: AUC lintas pengguna 0,59–0,62, perlu data pengguna lebih beragam

**Naskah**

> Kesimpulannya: setelah pengguna yang mendominasi data dikeluarkan, XGBoost dengan 21 fitur punya akurasi tertinggi, 68,56 persen, praktis setara dengan Random Forest. ReliefF memangkas fitur Random Forest dari 21 ke 16 tanpa menurunkan akurasi, tetapi seleksi fitur tidak membantu XGBoost. Web dengan retrain dan versioning sudah berjalan, dengan model dari versi data awal. Keterbatasannya, AUC lintas pengguna masih 0,59 sampai 0,62, jadi dibutuhkan data dari lebih banyak pengguna.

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

**1. Kenapa RF memakai ReliefF dengan 16 fitur?**
Karena kombinasi itu yang memberi skor CV (recall_weighted, 3-fold) tertinggi untuk RF, yaitu 0,7046. Kami menguji 5 metode × k = 1..21. Dengan 16 fitur akurasi test 68,32%, sama persis dengan RF 21 fitur.

**2. Kalau akurasinya tidak naik, apa gunanya seleksi fitur?**
Model lebih sederhana dengan performa sama: akurasi 68,32% dan recall KSC 36,8% tidak berubah. Jadi 5 fitur lainnya (S13, S14, S15, S19, S21) tidak menambah performa RF di data test.

**3. Apa arti hyperparameter RF yang dituning?**
`n_estimators` = jumlah pohon (terbaik 300 untuk RF + FS). `max_depth` = kedalaman pohon (10, untuk membatasi overfitting). `min_samples_split` = minimal sampel agar node boleh dipecah (5). `min_samples_leaf` = minimal sampel di daun (2).

**4. Bagaimana cara kerja ReliefF sebagai seleksi fitur?**
ReliefF mengambil sampel, lalu mencari tetangga terdekat dari kelas yang sama dan kelas berbeda. Bobot fitur naik kalau nilainya berbeda pada tetangga beda kelas, dan turun kalau berbeda pada tetangga sekelas. Karena memakai jarak, ReliefF juga menangkap interaksi antar fitur.

**5. Kenapa memakai StratifiedGroupKFold?**
Satu pengguna punya banyak postingan dengan fitur profil yang sama. Kalau postingan seorang pengguna ada di train sekaligus di test, model bisa "menghafal pengguna". Dengan GroupKFold, semua postingan seorang pengguna masuk ke fold yang sama, sehingga AUC (0,59–0,62) mencerminkan kemampuan pada pengguna baru.

### Untuk Ahmad (XGBoost)

**1. Kenapa XGBoost + FS memakai ReliefF 12 fitur, padahal hasil test-nya turun?**
Kombinasi itu memberi skor CV tertinggi untuk XGB (0,6903), dan aturan kami memilih dari CV, bukan dari test. Di data test akurasinya 65,48%, di bawah XGBoost 21 fitur (68,56%). Kami laporkan apa adanya: seleksi fitur tidak membantu XGBoost di data ini. Salah satu kemungkinan penyebabnya, skor CV sedikit optimistis karena ranking dihitung sebelum CV; kalau ranking dihitung di dalam tiap fold, k terbaiknya 16, bukan 12.

**2. Fisher Score dan F-Score kok hasilnya sama?**
Untuk dua kelas, Fisher Score (sebaran antar-kelas dibagi variansi dalam kelas) sebanding dengan statistik F ANOVA, sehingga urutan fiturnya identik. Karena itu garis keduanya di grafik digabung.

**3. Apa arti learning_rate dan subsample?**
`learning_rate` (0,05) = seberapa besar kontribusi tiap pohon baru. Nilai kecil butuh lebih banyak pohon (200 untuk XGB + FS), tetapi lebih stabil. `subsample` (0,8) = setiap pohon dilatih pada 80% sampel acak untuk mengurangi overfitting. `max_depth` 3 = pohon dangkal (weak learner), khas boosting.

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
Mengikuti praktikum. Recall weighted menghitung recall tiap kelas lalu dibobot dengan jumlah sampelnya, sehingga nilainya sama persis dengan akurasi. Jadi metrik ini tidak mengatasi kelas yang tidak seimbang (64:36). Karena itu kami juga melaporkan recall KSC, F1, AUC, dan pembanding tebak mayoritas. Kalau ingin menyeimbangkan kelas, scoring bisa diganti balanced accuracy atau F1 macro.

**3. Apakah ada data leakage?**
Ranking fitur dihitung dari data train saja. k dipilih dari skor CV, bukan skor test. Scaler di-fit di train. Data test 423 baris tidak dipakai untuk memilih metode FS, k, atau hyperparameter, jadi akurasi test bersih dari kebocoran ini. Yang belum sempurna ada di CV: ranking dihitung dari seluruh data train sebelum CV, sehingga fold validasi ikut memengaruhi pilihan fitur dan skor CV sedikit optimistis. Kami sudah menguji ulang dengan ranking di dalam tiap fold: RF turun dari 0,7046 ke 0,6904 dan k tetap 16; XGBoost k = 12 turun dari 0,6903 ke 0,6680, dan k terbaiknya menjadi 16 (0,6863). Selain itu, postingan pengguna yang sama bisa ada di train dan test; itu sebabnya kami menambah uji AUC lintas pengguna.

**4. Kenapa hasil prediksi di web dengan teks tips tetap "Bukan Berbagi Pengetahuan"?**
Web masih memakai model versi data awal, yang sangat bergantung pada profil pengguna (S6 total postingan, S7 postingan panjang), bukan isi teks. Saat teks dibuat sama dan hanya profil yang diubah, confidence bergeser dari 72% ke 95%. Ini sesuai evaluasi kritis: model sebagian "mengenali pengguna".

**5. Apakah 68,56% itu bagus?**
Hanya +4,5 poin di atas tebak mayoritas (64,07%), dan AUC lintas pengguna sekitar 0,6. Jadi masih ada ruang perbaikan, misalnya dengan fitur dari isi teks (TF-IDF/embedding), data dari lebih banyak pengguna, atau class weighting.

**6. Kenapa tidak memakai SMOTE atau class_weight?**
Fokus tugas ini adalah seleksi fitur dan HPO. Split stratified hanya menjaga proporsi kelas, dan recall_weighted sama dengan akurasi, jadi imbalance memang belum kami tangani. Dampaknya terlihat di recall KSC yang hanya sekitar 40%. Class weighting bisa menjadi pengembangan berikutnya untuk menaikkan recall KSC.

**7. Output di Colab terlihat ada path Windows (`..\storage\...`)?**
Notebook yang sama dijalankan lokal maupun di Colab. Kode otomatis mendeteksi Colab lalu me-mount Google Drive (lihat sel 7). Output yang tersimpan berasal dari run lokal dengan `random_state` tetap; di Colab angkanya bisa sedikit berbeda kalau versi library-nya berbeda.

**8. Kenapa vr291 dikeluarkan, sedangkan pengguna lain tidak?**
Dia punya 433 postingan, 23,5% dari seluruh data dan 2,6 kali pengguna terbanyak kedua (168), dengan KSC hanya 6,7%. Tanpa dia rasio kelas berubah dari 71:29 ke 64:36. Mengeluarkan tiga pengguna lain di atas 100 postingan hampir tidak mengubah rasio (64,3:35,7), jadi mereka dipertahankan. Datanya sendiri tidak terbukti salah; alasannya dominasi satu orang.

**9. Kenapa akurasinya turun dari 77% ke 68%?**
Data test-nya berbeda, jadi tidak bisa dibandingkan langsung. Di versi awal, 141 dari 553 data test milik vr291 dan 94% di antaranya NKSC, sehingga mudah ditebak. Untuk pengguna selain vr291, akurasi model lama hanya 71,36%.
