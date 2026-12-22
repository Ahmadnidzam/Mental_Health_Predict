@extends('layouts.app')

@section('title', 'Lumen — Klasifikasi Postingan Berbagi Pengetahuan di Facebook')

@use('App\Models\Prediction')
@use('App\Services\ModelVersionManager')

@php
    $bestAcc   = $bestModel ? number_format($bestModel->accuracy * 100, 1, ',', '.') : null;
    $bestKey   = $bestModel ? array_search($bestModel->algorithm, ModelVersionManager::METRICS_KEY, true) : null;
    $bestName  = $bestKey ? (Prediction::$modelLabels[$bestKey] ?? $bestModel->algorithm) : null;
    $bestFeats = $bestDetail['n_features'] ?? null;
    $bestAuc   = $bestDetail['cross_user_auc'] ?? null;
    $chosen    = $bestDetail['features'] ?? [];
    $userLink  = auth()->check() ? route('predict.form') : route('register');
    $fsLabels  = ['fisher' => 'Fisher', 'relieff' => 'ReliefF', 'chi2' => 'Chi-Square', 'fscore' => 'F-Score', 'mrmr' => 'mRMR'];
@endphp

@push('head')
<style>
    .home section { padding: 88px 0; border-top: 1px solid var(--hairline-soft); }
    .home section.hero { padding: 72px 0 80px; border-top: 0; }
    .eyebrow { font-family: var(--font-mono); font-size: 12px; color: var(--slate); letter-spacing: .02em; }
    .eyebrow b { color: var(--primary); font-weight: 500; }
    .hero h1 { font-size: clamp(40px, 5.4vw, 72px); line-height: 1.04; margin: 18px 0 22px; letter-spacing: -0.025em; }
    .hero h1 em { color: var(--primary); }
    .hero .lead-text { font-size: 18px; line-height: 1.65; color: var(--charcoal); max-width: 540px; margin: 0; }

    .sheet { background: var(--canvas); border: 1px solid var(--hairline); border-radius: var(--r-xxl); }
    .sheet-head { display: flex; justify-content: space-between; align-items: baseline; padding: 14px 20px; border-bottom: 1px solid var(--hairline-soft); }
    .sheet-row { display: grid; grid-template-columns: 140px 1fr; gap: 16px; padding: 11px 20px; border-bottom: 1px solid var(--hairline-soft); font-size: 14px; }
    .sheet-row:last-child { border-bottom: 0; }
    .sheet-row dt { font-family: var(--font-mono); font-size: 12px; color: var(--slate); font-weight: 400; padding-top: 2px; }
    .sheet-row dd { margin: 0; color: var(--ink-deep); }
    .balance { display: flex; height: 8px; border-radius: 2px; overflow: hidden; margin: 6px 0 6px; }
    .balance .n { background: var(--risk-0-bg); } .balance .k { background: var(--primary); }

    .kpis { display: grid; grid-template-columns: repeat(4, 1fr); border-top: 1px solid var(--ink-deep); }
    .kpi { padding: 18px 20px 4px 0; }
    .kpi + .kpi { padding-left: 20px; border-left: 1px solid var(--hairline-soft); }
    .kpi .v { font-family: var(--font-display); font-size: 40px; line-height: 1; color: var(--ink-deep); }
    .kpi .v small { font-size: 18px; color: var(--slate); }
    .kpi .l { font-size: 13px; color: var(--slate); margin-top: 8px; }
    @media (max-width: 767.98px) { .kpis { grid-template-columns: repeat(2, 1fr); } .kpi:nth-child(3) { padding-left: 0; border-left: 0; } }

    .h2 { font-size: clamp(30px, 3.4vw, 44px); line-height: 1.1; margin: 0 0 12px; }
    .lead-sm { font-size: 16px; color: var(--slate); max-width: 560px; margin: 0; }

    .tpb { display: grid; grid-template-columns: repeat(3, 1fr); gap: 0; border: 1px solid var(--hairline); border-radius: var(--r-xxl); background: var(--canvas); overflow: hidden; }
    .tpb-col { padding: 22px 22px 18px; }
    .tpb-col + .tpb-col { border-left: 1px solid var(--hairline-soft); }
    .tpb-col h3 { font-size: 22px; margin: 4px 0 4px; }
    .tpb-col p { font-size: 13.5px; margin: 0 0 14px; color: var(--slate); }
    .feat { display: flex; align-items: baseline; gap: 10px; padding: 6px 0; border-top: 1px dashed var(--hairline-soft); font-size: 14px; color: var(--charcoal); }
    .feat code { background: none; padding: 0; color: var(--steel); width: 30px; flex-shrink: 0; }
    .feat.on { color: var(--ink-deep); font-weight: 600; }
    .feat.on code { color: var(--primary); }
    .feat.on::after { content: "terpilih"; margin-left: auto; font-family: var(--font-mono); font-size: 10.5px; font-weight: 400; color: var(--primary); }
    @media (max-width: 991.98px) { .tpb { grid-template-columns: 1fr; } .tpb-col + .tpb-col { border-left: 0; border-top: 1px solid var(--hairline-soft); } }

    .mtable td.num, .mtable th.num { text-align: right; font-family: var(--font-mono); font-size: 13.5px; }
    .mtable tr.best td { background: var(--primary-tint); }
    .acc-bar { display: inline-block; width: 90px; height: 4px; background: var(--surface-soft); vertical-align: middle; margin-right: 10px; position: relative; }
    .acc-bar > span { position: absolute; inset: 0 auto 0 0; background: var(--ink-deep); }
    .acc-bar > i { position: absolute; top: -3px; bottom: -3px; width: 1px; background: var(--critical); }

    .steps { display: grid; grid-template-columns: repeat(3, 1fr); border-top: 1px solid var(--hairline); }
    .steps > div { padding: 20px 24px 0 0; }
    .steps > div + div { padding-left: 24px; border-left: 1px solid var(--hairline-soft); }
    .steps .n { font-family: var(--font-mono); font-size: 12px; color: var(--primary); }
    .steps h3 { font-family: var(--font-body); font-size: 17px; font-weight: 600; margin: 10px 0 6px; }
    .steps p { font-size: 14.5px; margin: 0; }
    @media (max-width: 767.98px) { .steps { grid-template-columns: 1fr; } .steps > div + div { padding-left: 0; border-left: 0; } }

    .cls { border: 1px solid var(--hairline); border-radius: var(--r-xxl); padding: 24px; height: 100%; background: var(--canvas); }
    .cls .tag { display: inline-block; font-family: var(--font-mono); font-size: 12px; padding: 3px 8px; border-radius: 4px; }
    .cls h3 { font-size: 26px; margin: 14px 0 8px; }
    .cls p { font-size: 15px; margin: 0; }
    .cls .share { font-family: var(--font-mono); font-size: 12px; color: var(--slate); margin-top: 16px; }

    .note { border-left: 3px solid var(--warning); background: var(--canvas); padding: 18px 22px; border-radius: 0 var(--r-lg) var(--r-lg) 0; }
    .note p { margin: 0; font-size: 14.5px; }
</style>
@endpush

@section('content')
<div class="home">

{{-- ══ Hero ══ --}}
<section class="hero">
    <div class="container-lg">
        <div class="row g-5 align-items-start">
            <div class="col-lg-7" data-reveal>
                <div class="eyebrow">Klasifikasi biner · <b>KSC</b> / NKSC · Theory of Planned Behavior</div>
                <h1>Apakah sebuah postingan Facebook <em>berbagi pengetahuan?</em></h1>
                <p class="lead-text">
                    Lumen mengklasifikasikan postingan Facebook panjang berbahasa Indonesia sebagai
                    <strong>Knowledge-Sharing Content</strong> (KSC) atau bukan (NKSC), dari 21 fitur yang
                    diturunkan dari teori perilaku terencana: sikap, norma sosial, dan kontrol perilaku.
                </p>
                <div class="d-flex flex-wrap gap-2 mt-4">
                    <a href="{{ $userLink }}" class="btn btn-buy btn-lg">Klasifikasikan postingan <i class="bi bi-arrow-right ms-1"></i></a>
                    <a href="{{ route('models') }}" class="btn btn-outline-primary btn-lg">Lihat evaluasi model</a>
                </div>
            </div>

            <div class="col-lg-5" data-reveal style="--d:1">
                <dl class="sheet m-0">
                    <div class="sheet-head">
                        <span class="section-label m-0">Dataset</span>
                        <a href="https://doi.org/10.17632/6y6fgjcysj.1" target="_blank" rel="noopener" class="mono" style="font-size:12px;">10.17632/6y6fgjcysj.1 <i class="bi bi-arrow-up-right"></i></a>
                    </div>
                    <div class="sheet-row"><dt>Sumber</dt><dd>Yuliazmi dkk. — ITS &amp; Univ. Budi Luhur, Mendeley Data 2026</dd></div>
                    <div class="sheet-row"><dt>Sampel</dt><dd><span class="num">1.841</span> postingan panjang (≥ 5 kalimat) dari <span class="num">81</span> pengguna</dd></div>
                    <div class="sheet-row"><dt>Periode</dt><dd>Des 2019 – Apr 2021, diambil dengan persetujuan peserta survei</dd></div>
                    <div class="sheet-row"><dt>Fitur</dt><dd><span class="num">21</span> fitur numerik S1–S21 (teks asli tidak dirilis)</dd></div>
                    <div class="sheet-row">
                        <dt>Distribusi kelas</dt>
                        <dd>
                            <div class="balance" role="img" aria-label="NKSC 71 persen, KSC 29 persen"><span class="n" style="width:71%"></span><span class="k" style="width:29%"></span></div>
                            <span class="num" style="font-size:12.5px; color:var(--slate);">NKSC 1.307 (71%) · <span style="color:var(--primary)">KSC 534 (29%)</span></span>
                        </dd>
                    </div>
                    <div class="sheet-row"><dt>Lisensi</dt><dd>CC BY 4.0</dd></div>
                </dl>
            </div>
        </div>

        <div class="kpis mt-5" data-reveal style="--d:2">
            <div class="kpi"><div class="v">{{ $bestAcc ?? '—' }}<small>{{ $bestAcc ? '%' : '' }}</small></div><div class="l">Akurasi uji terbaik{{ $bestName ? ' · ' . $bestName : '' }}</div></div>
            <div class="kpi"><div class="v">{{ $bestFeats ?? '—' }}<small>/21</small></div><div class="l">Fitur dipakai model terbaik</div></div>
            <div class="kpi"><div class="v">{{ $bestAuc !== null ? number_format($bestAuc, 2, ',', '.') : '—' }}</div><div class="l">AUC pada pengguna baru</div></div>
            <div class="kpi"><div class="v">{{ number_format($totalPredictions ?? 0, 0, ',', '.') }}</div><div class="l">Prediksi tersimpan</div></div>
        </div>
    </div>
</section>

{{-- ══ Fitur TPB ══ --}}
<section>
    <div class="container-lg">
        <div class="row g-4 align-items-end mb-4">
            <div class="col-lg-7" data-reveal>
                <span class="section-label">01 — Fitur</span>
                <h2 class="h2">21 fitur, tiga komponen <em class="text-italic-serif">Theory of Planned Behavior</em></h2>
            </div>
            <div class="col-lg-5" data-reveal style="--d:1">
                <p class="lead-sm">
                    @if ($chosen)
                        Fitur bertanda <span style="color:var(--primary); font-weight:600;">terpilih</span> dipakai model terbaik
                        ({{ $bestName }}, {{ $fsLabels[$bestDetail['fs_method'] ?? ''] ?? 'semua fitur' }}).
                    @else
                        Setiap postingan dideskripsikan oleh fitur profil pengguna, isi &amp; respons postingan, serta konteksnya.
                    @endif
                </p>
            </div>
        </div>
        <div class="tpb" data-reveal>
            @foreach ([
                'Attitude' => 'Profil pengguna dan panjang postingan.',
                'Subjective Norm' => 'Emosi, sentimen, jenis, waktu, dan respons.',
                'Perceived Behavioral Control' => 'Konteks: periode, media, topik, pertemanan.',
            ] as $group => $desc)
                <div class="tpb-col">
                    <span class="section-label m-0">{{ ['Attitude' => 'S1–S9', 'Subjective Norm' => 'S10–S16', 'Perceived Behavioral Control' => 'S17–S21'][$group] }}</span>
                    <h3>{{ $group }}</h3>
                    <p>{{ $desc }}</p>
                    @foreach (Prediction::TPB_GROUPS[$group] as $code => $name)
                        <div class="feat {{ in_array($code, $chosen, true) ? 'on' : '' }}">
                            <code>{{ strtok($code, '_') }}</code>{{ $name }}
                        </div>
                    @endforeach
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ══ Model ══ --}}
<section>
    <div class="container-lg">
        <div class="row g-4 align-items-end mb-4">
            <div class="col-lg-7" data-reveal>
                <span class="section-label">02 — Model</span>
                <h2 class="h2">Random Forest &amp; XGBoost, dengan dan tanpa seleksi fitur</h2>
            </div>
            <div class="col-lg-5" data-reveal style="--d:1">
                <p class="lead-sm">Seleksi fitur (Fisher, ReliefF, Chi-Square, F-Score, mRMR) dan GridSearchCV. Akurasi pada data uji 30%; AUC lintas pengguna dari 5-fold per pengguna.</p>
            </div>
        </div>

        <div class="table-container" data-reveal>
            <table class="table mtable">
                <thead>
                    <tr>
                        <th>Model</th><th>Seleksi fitur</th><th class="num">Fitur</th>
                        <th class="num">Akurasi</th><th class="num">F1</th><th class="num">AUC pengguna baru</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($details as $algo => $d)
                        <tr class="{{ $algo === $bestKey ? 'best' : '' }}">
                            <td style="font-weight:600; color:var(--ink-deep);">{{ Prediction::$modelLabels[$algo] ?? $algo }}</td>
                            <td>{{ $fsLabels[$d['fs_method'] ?? ''] ?? '—' }}</td>
                            <td class="num">{{ $d['n_features'] ?? '—' }}</td>
                            <td class="num">
                                <span class="acc-bar" title="Garis merah = tebak kelas mayoritas (71%)">
                                    <span style="width:{{ max(0, min(100, (($d['accuracy'] ?? 0.5) - 0.5) * 200)) }}%"></span><i style="left:42%"></i>
                                </span>{{ number_format(($d['accuracy'] ?? 0) * 100, 1, ',', '.') }}%
                            </td>
                            <td class="num">{{ isset($d['f1_score']) ? number_format($d['f1_score'] * 100, 1, ',', '.') . '%' : '—' }}</td>
                            <td class="num">{{ isset($d['cross_user_auc']) ? number_format($d['cross_user_auc'], 3, ',', '.') : '—' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="6" style="color:var(--slate);">Model belum dilatih. Jalankan <code>php artisan models:seed-base</code>.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <p class="mono mt-2" style="font-size:12px; color:var(--steel);">Bar akurasi berskala 50–100%. Garis merah = baseline menebak NKSC terus (71%).</p>

        <div class="note mt-4" data-reveal>
            <p><strong style="color:var(--ink-deep);">Batasan yang perlu diketahui.</strong>
                Akurasi ~75% hanya sedikit di atas baseline 71%, dan AUC turun ke ~0,6 bila model diuji pada pengguna yang
                tidak ada di data latih. Sebagian kinerja datang dari fitur profil pengguna (S1–S7) yang sama untuk semua
                postingan seorang pengguna. Gunakan hasil sebagai eksplorasi, bukan penilaian individu.</p>
        </div>
    </div>
</section>

{{-- ══ Cara kerja + kelas ══ --}}
<section>
    <div class="container-lg">
        <span class="section-label" data-reveal>03 — Cara kerja</span>
        <div class="steps mt-2" data-reveal>
            <div>
                <span class="n">01</span>
                <h3>Isi fitur postingan</h3>
                <p>Masukkan 21 nilai fitur satu postingan, atau unggah CSV untuk banyak postingan sekaligus.</p>
            </div>
            <div>
                <span class="n">02</span>
                <h3>Pilih model</h3>
                <p>Random Forest atau XGBoost; varian +FS hanya memakai fitur hasil seleksi.</p>
            </div>
            <div>
                <span class="n">03</span>
                <h3>Baca hasilnya</h3>
                <p>Kelas KSC atau NKSC beserta confidence, tersimpan di riwayat akun Anda.</p>
            </div>
        </div>

        <div class="row g-3 mt-5">
            <div class="col-md-6" data-reveal>
                <div class="cls">
                    <span class="tag" style="background:var(--risk-0-bg); color:var(--risk-0-fg);">label 0 · NKSC</span>
                    <h3>Bukan berbagi pengetahuan</h3>
                    <p>Postingan bersifat pribadi, hiburan, sapaan, atau curahan hati tanpa informasi yang bisa dipelajari pembaca.</p>
                    <div class="share">71% dari dataset</div>
                </div>
            </div>
            <div class="col-md-6" data-reveal style="--d:1">
                <div class="cls" style="border-color:var(--primary);">
                    <span class="tag" style="background:var(--risk-1-bg); color:var(--risk-1-fg);">label 1 · KSC</span>
                    <h3>Berbagi pengetahuan</h3>
                    <p>Postingan berisi informasi, pengalaman, tips, atau wawasan yang berguna bagi orang lain.</p>
                    <div class="share">29% dari dataset</div>
                </div>
            </div>
        </div>

        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mt-5 pt-4" style="border-top:1px solid var(--hairline-soft);" data-reveal>
            <p class="m-0" style="font-size:17px; color:var(--ink-deep);">Siap mencoba? Gratis, tersimpan di akun Anda.</p>
            <a href="{{ $userLink }}" class="btn btn-primary">Mulai klasifikasi <i class="bi bi-arrow-right ms-1"></i></a>
        </div>
    </div>
</section>

</div>
@endsection
