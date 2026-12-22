@extends('layouts.app')

@section('title', 'Tentang — Lumen')

@section('content')
<div class="container-lg" style="padding-top:48px; padding-bottom:80px;">
    <div class="row justify-content-center">
        <div class="col-lg-9">

            {{-- Header --}}
            <div class="mb-5">
                <p class="section-label mb-1">Informasi</p>
                <h1 style="font-size:clamp(38px,4.6vw,54px); line-height:1.05; font-weight:400; color:var(--ink-deep); margin:0;">Tentang Sistem Ini</h1>
            </div>

            {{-- Visi & Misi --}}
            <div style="background:var(--canvas); border:1px solid var(--hairline-soft); border-radius:var(--r-xl); padding:32px; margin-bottom:20px;">
                <h2 style="font-size:24px; font-weight:500; color:var(--ink-deep); margin:0 0 12px;">Visi &amp; Misi</h2>
                <p style="font-size:15px; color:var(--charcoal); line-height:1.6; margin:0;">
                    Sistem ini mengklasifikasikan postingan Facebook panjang berbahasa Indonesia sebagai
                    konten berbagi pengetahuan (Knowledge-Sharing Content, KSC) atau bukan (NKSC),
                    berdasarkan 21 fitur yang diturunkan dari Theory of Planned Behavior (TPB):
                    Attitude, Subjective Norm, dan Perceived Behavioral Control.
                    Tujuannya membantu memahami faktor apa saja yang membedakan postingan berbagi pengetahuan
                    di media sosial.
                </p>
            </div>

            {{-- Dataset (atribusi wajib, lisensi CC BY 4.0) --}}
            <div style="background:var(--canvas); border:1px solid var(--hairline-soft); border-radius:var(--r-xl); padding:32px; margin-bottom:20px;">
                <h2 style="font-size:24px; font-weight:500; color:var(--ink-deep); margin:0 0 12px;">Dataset</h2>
                <p style="font-size:15px; color:var(--charcoal); line-height:1.6; margin:0 0 8px;">
                    <a href="https://doi.org/10.17632/6y6fgjcysj.1" target="_blank" rel="noopener">Anonymized TPB-Based Feature Matrix from Lengthy Indonesian Facebook Posts for Knowledge-Sharing Classification</a>
                    oleh Yuliazmi, D. Purwitasari, C. B. P. Putra, A. B. Raharjo, S. Sumpeno, dan M. H. Purnomo
                    (ITS &amp; Universitas Budi Luhur, Mendeley Data, 2026), lisensi
                    <a href="https://creativecommons.org/licenses/by/4.0/" target="_blank" rel="noopener">CC BY 4.0</a>.
                    1.841 postingan dari 81 pengguna, 21 fitur (S1–S21), label <code>label_KSC</code> (NKSC = 0 / KSC = 1).
                </p>
                <p style="font-size:13px; color:var(--slate); margin:0;">
                    Data nyata: postingan publik Maret–Juni 2021 dari peserta survei yang memberi persetujuan,
                    sudah dianonimkan (teks asli tidak dirilis). Paper terkait: Yuliazmi dkk., "Knowledge-Sharing Behavior on
                    Facebook Using Theory of Planned Behavior", <em>International Journal of Intelligent Engineering and Systems</em>, 2026.
                </p>
            </div>

            {{-- Tech Stack --}}
            <div style="background:var(--canvas); border:1px solid var(--hairline-soft); border-radius:var(--r-xl); padding:32px; margin-bottom:20px;">
                <h2 style="font-size:24px; font-weight:500; color:var(--ink-deep); margin:0 0 20px;">Tech Stack</h2>
                <div class="row g-4">
                    @foreach ([
                        ['Backend',          ['Laravel 12 (PHP)', 'MySQL untuk penyimpanan data', 'Eloquent ORM']],
                        ['Machine Learning', ['Python 3 + scikit-learn', 'Random Forest & XGBoost + GridSearchCV (HPO)', 'Seleksi fitur: Fisher, ReliefF, Chi-Square, F-Score, mRMR', 'StandardScaler']],
                        ['Frontend',         ['Bootstrap 5.3', 'Bootstrap Icons', 'Vanilla JS (AJAX fetch)']],
                        ['Integrasi',        ['proc_open (PHP ↔ Python)', 'JSON sebagai format pertukaran data']],
                    ] as [$group, $items])
                        <div class="col-md-6">
                            <p style="font-size:14px; font-weight:700; color:var(--ink-deep); margin-bottom:8px;">{{ $group }}</p>
                            <ul style="margin:0; padding-left:18px;">
                                @foreach ($items as $item)
                                    <li style="font-size:14px; color:var(--charcoal); line-height:1.7;">{{ $item }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Tim Pengembang --}}
            <div style="background:var(--canvas); border:1px solid var(--hairline-soft); border-radius:var(--r-xl); padding:32px; margin-bottom:20px;">
                <h2 style="font-size:24px; font-weight:500; color:var(--ink-deep); margin:0 0 6px;">Tim Pengembang</h2>
                <p style="font-size:14px; color:var(--slate); margin-bottom:20px;">Project akademik ini dikembangkan oleh tim berikut:</p>
                <div class="row g-3">
                    @foreach ([
                        ['Ahmad Nidzomunnashil', '607012400122'],
                        ['Mardini Dwi Putri',    '607012430015'],
                    ] as [$name, $nim])
                        <div class="col-md-6">
                            <div style="background:var(--surface-soft); border-radius:var(--r-xl); padding:24px; height:100%; text-align:center;">
                                <i class="bi bi-person-circle" style="font-size:36px; color:var(--primary);"></i>
                                <p style="font-size:15px; font-weight:700; color:var(--ink-deep); margin:12px 0 4px;">{{ $name }}</p>
                                <p style="font-size:12px; color:var(--slate); margin:0;">NIM: {{ $nim }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Disclaimer --}}
            <div class="alert alert-warning">
                <strong style="display:block; margin-bottom:6px;"><i class="bi bi-exclamation-triangle me-1"></i> Disclaimer Penting</strong>
                Prediksi yang dihasilkan sistem ini bersifat <strong>edukatif dan referensi</strong> saja.
                Model dilatih dari 81 pengguna Facebook Indonesia (data 2019–2021), sehingga kinerjanya
                <strong>turun tajam untuk pengguna di luar data latih</strong>. Jangan gunakan untuk menilai
                individu atau mengambil keputusan penting.
            </div>

        </div>
    </div>
</div>
@endsection
