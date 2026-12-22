@extends('layouts.app')

@section('title', 'Informasi Model ML')

@php

    $card = 'background:var(--canvas); border:1px solid var(--hairline-soft); border-radius:var(--r-xl); padding:24px;';
    $fsLabels = $fsResults['fs_labels'] ?? [
        'fisher' => 'Fisher Score', 'relieff' => 'ReliefF', 'chi2' => 'Chi-Square',
        'fscore' => 'F-Score (ANOVA)', 'mrmr' => 'mRMR',
    ];
    $algoNames = ['rf' => 'Random Forest', 'xgb' => 'XGBoost'];
    $fmtParams = fn ($p) => collect($p ?? [])->map(fn ($v, $k) => $k . '=' . (is_null($v) ? 'None' : $v))->implode(', ');
@endphp

@section('content')
<div class="container-lg" style="padding-top:48px; padding-bottom:80px;">

    {{-- Header --}}
    <div class="mb-5">
        <p class="section-label mb-1">Machine Learning</p>
        <h1 style="font-size:clamp(38px,4.6vw,54px); line-height:1.05; font-weight:400; color:var(--ink-deep); margin:0 0 12px;">Informasi Model</h1>
        <p style="font-size:16px; color:var(--charcoal); max-width:680px; margin:0;">
            Dua algoritma, Random Forest dan XGBoost, masing-masing dalam dua varian: memakai semua 21 fitur
            (baseline) dan memakai fitur hasil seleksi fitur (+FS). Semua varian dituning dengan GridSearchCV.
            Angka di bawah adalah performa pada data test.
        </p>
    </div>

    @if ($metrics->isEmpty())
        <div class="alert alert-warning">
            Belum ada metrik tersimpan. Jalankan <code>php artisan models:seed-base</code>.
        </div>
    @else
        {{-- Kartu metrik --}}
        <div class="row g-4 mb-5">
            @php
                $bars = [
                    ['Accuracy',  'accuracy',  'var(--primary)'],
                    ['Precision', 'precision', 'var(--ink-deep)'],
                    ['Recall',    'recall',    'var(--ink-deep)'],
                    ['F1-Score',  'f1_score',  'var(--ink-deep)'],
                ];
            @endphp
            @foreach ($metrics as $metric)
                <div class="col-md-6 col-lg-3">
                    <div style="{{ $card }} height:100%;">
                        <div class="d-flex align-items-center gap-2 mb-3">
                            <i class="bi bi-cpu" style="font-size:18px; color:var(--primary);"></i>
                            <h5 style="font-size:18px; font-weight:700; color:var(--ink-deep); margin:0;">{{ $metric->algorithm }}</h5>
                        </div>
                        @foreach ($bars as [$label, $field, $color])
                            <div class="d-flex justify-content-between" style="margin-bottom:4px;">
                                <span style="font-size:13px; color:var(--slate);">{{ $label }}</span>
                                <strong style="font-size:13px; color:var(--ink-deep);">{{ number_format($metric->$field * 100, 2) }}%</strong>
                            </div>
                            <div style="height:8px; background:var(--surface-soft); border-radius:var(--r-full); overflow:hidden; margin-bottom:16px;">
                                <div style="height:100%; width:{{ $metric->$field * 100 }}%; background:{{ $color }}; border-radius:var(--r-full);"></div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
    @endif

    {{-- Ringkasan model: baseline vs +FS --}}
    @if (! empty($details))
        <p class="section-label mb-2">Perbandingan</p>
        <h2 style="font-size:28px; font-weight:300; color:var(--ink-deep); margin-bottom:16px;">Baseline vs Seleksi Fitur</h2>
        <div class="table-container mb-2">
            <table class="table mb-0" style="font-size:14px;">
                <thead>
                    <tr>
                        <th>Model</th><th>Metode FS</th><th class="text-end">Jumlah fitur</th>
                        <th class="text-end">Skor CV</th><th class="text-end">Accuracy</th><th class="text-end">F1</th>
                        <th class="text-end" title="StratifiedGroupKFold k=5, grup = pengguna">AUC pengguna baru</th>
                        <th>Parameter terbaik</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($details as $algo => $d)
                        <tr>
                            <td><strong>{{ \App\Models\Prediction::$modelLabels[$algo] ?? $algo }}</strong></td>
                            <td>{{ $d['fs_method'] ? ($fsLabels[$d['fs_method']] ?? $d['fs_method']) : '–' }}</td>
                            <td class="text-end">{{ $d['n_features'] ?? '–' }}</td>
                            <td class="text-end">{{ isset($d['cv_score']) ? number_format($d['cv_score'] * 100, 2) . '%' : '–' }}</td>
                            <td class="text-end">{{ number_format(($d['accuracy'] ?? 0) * 100, 2) }}%</td>
                            <td class="text-end">{{ number_format(($d['f1_score'] ?? 0) * 100, 2) }}%</td>
                            <td class="text-end">{{ isset($d['cross_user_auc']) ? number_format($d['cross_user_auc'], 3) . ' ± ' . number_format($d['cross_user_auc_std'] ?? 0, 3) : '–' }}</td>
                            <td style="font-size:12px; color:var(--slate);"><code>{{ $fmtParams($d['best_params'] ?? []) }}</code></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <p style="font-size:13px; color:var(--slate); max-width:820px; margin:0 0 48px;">
            Accuracy/F1 dari split acak 70:30, sehingga postingan seorang pengguna bisa ada di train dan test sekaligus.
            AUC pengguna baru menguji model pada pengguna yang tidak pernah dilihat (StratifiedGroupKFold, k = 5).
            Sebagai pembanding, menebak NKSC terus memberi akurasi 71% dan AUC 0,5.
        </p>

        {{-- Fitur terpilih --}}
        <div class="row g-4 mb-5">
            @foreach ($details as $algo => $d)
                @continue(empty($d['fs_method']))
                <div class="col-md-6">
                    <div style="{{ $card }} height:100%;">
                        <h5 style="font-size:16px; font-weight:700; color:var(--ink-deep); margin-bottom:4px;">
                            Fitur terpilih: {{ \App\Models\Prediction::$modelLabels[$algo] ?? $algo }}
                        </h5>
                        <p style="font-size:13px; color:var(--slate); margin-bottom:12px;">
                            {{ $fsLabels[$d['fs_method']] ?? $d['fs_method'] }} · {{ count($d['features'] ?? []) }} dari 21 fitur (urut dari peringkat tertinggi)
                        </p>
                        <div class="d-flex flex-wrap gap-2">
                            @foreach ($d['features'] ?? [] as $i => $f)
                                <span style="font-size:12px; background:var(--surface-soft); border:1px solid var(--hairline-soft); border-radius:var(--r-full); padding:3px 10px; color:var(--ink-deep);">
                                    <span class="mono" style="color:var(--steel);">{{ strtok($f, '_') }}</span> {{ \App\Models\Prediction::featureName($f) }}
                                </span>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif

    {{-- Kurva seleksi fitur --}}
    @if ($fsResults)
        <p class="section-label mb-2">Seleksi Fitur</p>
        <h2 style="font-size:28px; font-weight:300; color:var(--ink-deep); margin-bottom:8px;">Skor vs Jumlah Fitur</h2>
        <p style="font-size:14px; color:var(--slate); max-width:720px; margin-bottom:20px;">
            Setiap titik adalah skor cross-validation ({{ $fsResults['scoring'] ?? 'recall_weighted' }},
            {{ $fsResults['search_cv'] ?? 3 }}-fold, data train) dari GridSearchCV pada top-k fitur menurut
            masing-masing metode. Kombinasi metode dan k dengan skor CV tertinggi dipakai untuk model +FS.
        </p>
        <div class="row g-4 mb-4">
            @foreach ($algoNames as $algoKey => $algoName)
                @continue(empty($fsResults['curves'][$algoKey]))
                <div class="col-lg-6">
                    <div style="{{ $card }}">
                        <h5 style="font-size:16px; font-weight:700; color:var(--ink-deep); margin-bottom:12px;">{{ $algoName }}</h5>
                        <div style="position:relative; height:300px;">
                            <canvas id="fsChart-{{ $algoKey }}" aria-label="Skor CV {{ $algoName }} terhadap jumlah fitur"></canvas>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Tabel k terbaik per metode (tampilan tabel dari grafik) --}}
        <div class="table-container mb-4">
            <table class="table mb-0" style="font-size:14px;">
                <thead>
                    <tr>
                        <th>Algoritma</th><th>Metode FS</th><th class="text-end">k terbaik</th>
                        <th class="text-end">Skor CV</th><th class="text-end">Akurasi test</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($algoNames as $algoKey => $algoName)
                        @foreach ($fsResults['curves'][$algoKey] ?? [] as $fsKey => $curve)
                            @php
                                $top = collect($curve)->sortByDesc('cv_score')->first();
                                $isBest = ($fsResults['best'][$algoKey]['fs_method'] ?? null) === $fsKey;
                            @endphp
                            <tr @if($isBest) style="background:var(--surface-soft);" @endif>
                                <td>{{ $algoName }}</td>
                                <td>
                                    {{ $fsLabels[$fsKey] ?? $fsKey }}
                                    @if ($isBest)
                                        <span style="font-size:11px; font-weight:700; color:var(--success); margin-left:6px;"><i class="bi bi-check-circle-fill"></i> dipilih</span>
                                    @endif
                                </td>
                                <td class="text-end">{{ $top['k'] }}</td>
                                <td class="text-end">{{ number_format($top['cv_score'] * 100, 2) }}%</td>
                                <td class="text-end">{{ number_format($top['test_accuracy'] * 100, 2) }}%</td>
                            </tr>
                        @endforeach
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- Ranking fitur --}}
        <details class="mb-5">
            <summary style="font-size:14px; font-weight:700; color:var(--ink-deep); cursor:pointer;">Lihat peringkat fitur per metode</summary>
            <div class="table-container mt-3">
                <table class="table table-sm mb-0" style="font-size:13px;">
                    <thead>
                        <tr>
                            <th>#</th>
                            @foreach ($fsResults['rankings'] as $fsKey => $_)
                                <th>{{ $fsLabels[$fsKey] ?? $fsKey }}</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        @for ($i = 0; $i < count(reset($fsResults['rankings'])); $i++)
                            <tr>
                                <td>{{ $i + 1 }}</td>
                                @foreach ($fsResults['rankings'] as $ranked)
                                    <td>{{ $ranked[$i] ?? '' }}</td>
                                @endforeach
                            </tr>
                        @endfor
                    </tbody>
                </table>
            </div>
        </details>
    @endif

    {{-- Penjelasan --}}
    <p class="section-label mb-2">Referensi</p>
    <h2 style="font-size:28px; font-weight:300; color:var(--ink-deep); margin-bottom:24px;">Penjelasan Metode</h2>

    @php
        $explain = [
            ['rfDetail', 'Random Forest (RF)', true,
             '<p>Random Forest adalah ensemble banyak decision tree yang masing-masing dilatih pada sampel bootstrap dan subset fitur acak. Prediksi akhir diambil dari voting mayoritas.</p>
              <ul><li>Tahan overfitting dibanding satu pohon</li><li>Tidak butuh feature scaling</li><li>HPO: n_estimators, max_depth, min_samples_split, min_samples_leaf</li></ul>'],
            ['xgbDetail', 'XGBoost', false,
             '<p>XGBoost (Extreme Gradient Boosting) membangun pohon secara berurutan; setiap pohon baru memperbaiki kesalahan pohon sebelumnya dengan optimasi gradien dan regularisasi.</p>
              <ul><li>Umumnya akurat pada data tabular</li><li>Punya regularisasi bawaan untuk menekan overfitting</li><li>HPO: n_estimators, max_depth, learning_rate, subsample</li></ul>'],
            ['fsDetail', 'Seleksi Fitur (Filter Method)', false,
             '<p>Lima metode filter dipakai untuk mengurutkan fitur, lalu dicoba top-k fitur untuk k = 1 sampai 21:</p>
              <ul>
                <li><strong>Fisher Score</strong>: rasio sebaran antar-kelas terhadap sebaran dalam-kelas.</li>
                <li><strong>ReliefF</strong>: bobot fitur dari seberapa baik fitur membedakan tetangga terdekat beda kelas.</li>
                <li><strong>Chi-Square</strong>: uji ketergantungan fitur (diskala MinMax) terhadap label.</li>
                <li><strong>F-Score (ANOVA)</strong>: uji perbedaan rata-rata fitur antar kelas.</li>
                <li><strong>mRMR</strong>: memilih fitur yang relevan (mutual information tinggi) namun tidak redundan (korelasi rendah dengan fitur terpilih).</li>
              </ul>
              <p>Peringkat dihitung hanya dari data train dan pemilihan k memakai skor CV, sehingga data test tidak ikut memengaruhi pemilihan model.</p>'],
            ['hpoDetail', 'HPO — Hyperparameter Tuning', false,
             '<p>Setiap model dituning dengan GridSearchCV (scoring recall_weighted). Saat mencari k terbaik dipakai grid kecil, lalu kombinasi terbaik dituning ulang dengan grid penuh. Saat prediksi, hasil ditentukan oleh satu model yang Anda pilih di form.</p>'],
        ];
    @endphp
    <div class="accordion" id="algoAccordion">
        @foreach ($explain as [$id, $title, $open, $body])
            <div class="accordion-item" style="border:1px solid var(--hairline-soft); border-radius:var(--r-xl) !important; margin-bottom:8px; overflow:hidden;">
                <h2 class="accordion-header">
                    <button class="accordion-button {{ $open ? '' : 'collapsed' }}" type="button" data-bs-toggle="collapse" data-bs-target="#{{ $id }}"
                            style="background:var(--canvas); font-weight:700; font-size:15px; color:var(--ink-deep); box-shadow:none;">
                        {{ $title }}
                    </button>
                </h2>
                <div id="{{ $id }}" class="accordion-collapse collapse {{ $open ? 'show' : '' }}" data-bs-parent="#algoAccordion">
                    <div class="accordion-body">{!! $body !!}</div>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection

@if ($fsResults)
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
(() => {
    const curves   = @json($fsResults['curves'] ?? []);
    const labels   = @json($fsLabels);
    const best     = @json($fsResults['best'] ?? []);
    // Urutan warna kategorikal tetap (tervalidasi CVD); warna mengikuti metode, bukan peringkat.
    const palette  = ['#257de0', '#f47230', '#00b894', '#f2a600', '#ee7fac'];
    const fsOrder  = Object.keys(labels);

    // Sumbu y sama untuk kedua grafik agar bisa dibandingkan.
    const all = Object.values(curves).flatMap(c => Object.values(c).flat().map(p => p.cv_score));
    const yMin = Math.floor(Math.min(...all) * 50) / 50;
    const yMax = Math.ceil(Math.max(...all) * 50) / 50;
    const kMax = Math.max(...Object.values(curves).flatMap(c => Object.values(c).flat().map(p => p.k)));
    Chart.defaults.font.family = getComputedStyle(document.body).fontFamily;

    for (const [algo, byFs] of Object.entries(curves)) {
        const el = document.getElementById('fsChart-' + algo);
        if (!el) continue;
        const datasets = fsOrder.filter(fs => byFs[fs]).map(fs => {
            const color = palette[fsOrder.indexOf(fs) % palette.length];
            const isBest = best[algo]?.fs_method === fs;
            return {
                label: labels[fs] + (isBest ? ' (dipilih)' : ''),
                data: byFs[fs].map(p => ({x: p.k, y: p.cv_score})),
                borderColor: isBest ? color : color + '80', backgroundColor: color,
                borderWidth: isBest ? 2.5 : 1.25, pointRadius: isBest ? 3 : 0, pointHoverRadius: 5, tension: 0,
                order: isBest ? 0 : 1,
            };
        });
        new Chart(el, {
            type: 'line',
            data: {datasets},
            options: {
                maintainAspectRatio: false,
                interaction: {mode: 'index', intersect: false},
                scales: {
                    x: {type: 'linear', min: 1, max: kMax, ticks: {stepSize: 1, color: '#6B6E74'},
                        title: {display: true, text: 'Jumlah fitur (k)', color: '#6B6E74'}, grid: {display: false}},
                    y: {min: yMin, max: yMax, ticks: {color: '#6B6E74', callback: v => (v * 100).toFixed(0) + '%'},
                        title: {display: true, text: 'Skor CV', color: '#6B6E74'}, grid: {color: '#EEECE6'}},
                },
                plugins: {
                    legend: {position: 'bottom', labels: {color: '#25272B', usePointStyle: true, boxWidth: 8}},
                    tooltip: {callbacks: {
                        title: items => 'k = ' + items[0].parsed.x,
                        label: it => ' ' + it.dataset.label + ': ' + (it.parsed.y * 100).toFixed(2) + '%',
                    }},
                },
            },
        });
    }
})();
</script>
@endpush
@endif
