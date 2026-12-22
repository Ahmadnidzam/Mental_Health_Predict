# Lumen — Design System

**Arah gaya:** Calm Clinical Premium. Terang, tenang, dan terpercaya, sesuai topik kesehatan mental:
menenangkan, tidak menakutkan. Banyak ruang kosong, tipografi serif yang elegan, dan motion yang halus.

Semua token didefinisikan sebagai CSS variable di `resources/views/layouts/app.blade.php`. Nama token lama
(`--primary`, `--canvas`, `--ink-deep`, …) dipertahankan sehingga setiap view, termasuk panel admin, otomatis
memakai tema ini.

## Warna

| Token | Nilai | Peran |
|---|---|---|
| `--bg` | `#F6F5F0` | Latar halaman (krem hangat) + cahaya radial sage/lavender |
| `--canvas` | `#FFFFFF` | Kartu, tabel, form |
| `--surface-soft` | `#EFEEE7` | Latar sekunder, header tabel |
| `--primary` / `--primary-deep` | `#3F7A60` / `#2C5C47` | Aksen sage: link, fokus, kontrol aktif |
| `--primary-tint` | `#E3EDE6` | Latar ikon dan highlight lembut |
| `--oculus-purple` | `#7B6FB0` | Aksen lavender (gradien brand, metrik recall) |
| `--ink-deep` / `--ink` / `--charcoal` / `--slate` | `#1F2A24` … `#6B776F` | Hierarki teks (hijau-kehitaman) |
| `--ink-button` | `#1F2A24` | Tombol utama |
| `--risk-{0,1,2}-bg/-fg` | tint hijau / kuning / terakota | Chip tingkat risiko Rendah / Sedang / Tinggi |

Warna status sengaja dibuat lembut (tint + teks gelap), bukan blok warna jenuh, supaya hasil "Tinggi" tidak
terasa menakutkan.

## Tipografi

- **Display:** Fraunces (serif, weight 300–500), dipakai untuk `h1–h3` dan angka besar (`.display-serif`).
  Penekanan memakai Fraunces italic berwarna sage (`.text-italic-serif`).
- **Body/UI:** Inter 400–700.
- **Label section:** `.section-label`, uppercase 11.5px, tracking .12em, dengan garis pendek di depannya.

## Bentuk & elevasi

- Radius: kartu 20–26px (`--r-xl`, `--r-xxl`), blok besar 40px (`--r-feature`), tombol pill (`--r-full`).
- Bayangan berlapis dan sangat lembut: `--shadow-sm`, `--shadow-md`, `--shadow-lg`. Kelas `.lift` memberi
  efek naik dan bayangan saat hover.
- `.glass`: panel kaca (blur + transparan) untuk kartu mengambang di atas visual 3D.

## Motion

- `data-reveal` (+ `style="--d:n"` untuk stagger 80ms): elemen fade-up saat masuk viewport (IntersectionObserver).
- Konten halaman fade-in saat dimuat, navbar mendapat garis bawah saat di-scroll.
- Easing utama `--ease-out` (`cubic-bezier(.16,1,.3,1)`), durasi 0.7s.
- Semua animasi dimatikan saat `prefers-reduced-motion: reduce`.

## Aset 3D

`public/js/lumen-brain.js` (Three.js 0.160 via import map) adalah "otak" dari partikel yang bernapas:
sekitar 5.000 titik berbentuk dua belahan dengan lipatan permukaan, sinapsis antar titik, sinyal yang mengalir
di sepanjang sinapsis, dan dua cincin aura. Mengikuti posisi mouse (parallax), hanya merender saat terlihat,
dan statis bila reduced motion aktif.

```js
import { mountBrain } from '/js/lumen-brain.js';
mountBrain(canvas, { density: 1, dark: false });   // dark: true untuk latar gelap (glow aditif)
```

Dipakai di hero Beranda (latar terang) dan panel kanan halaman Masuk/Daftar (latar gelap).

## Pola halaman

- **Beranda:** hero 2 kolom (judul serif besar + kanvas 3D dengan kartu kaca mengambang), "Cara kerja" 3 langkah,
  bento grid (model, seleksi fitur, faktor teratas, retrain), kartu tingkat risiko, CTA gelap dengan gradien
  berputar.
- **Masuk/Daftar:** split screen, form di kiri dan panel gelap 3D + kutipan di kanan (disembunyikan di < 992px).
- **Prediksi:** tiap kelompok pertanyaan berada dalam kartu; hasil ditampilkan sebagai kartu dengan cincin
  confidence beranimasi, chip risiko, dan saran sesuai tingkat risiko.
