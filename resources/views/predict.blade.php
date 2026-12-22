@extends('layouts.app')

@section('title', 'Form Prediksi — Lumen')

@section('content')
<div class="container-lg" style="padding-top:48px; padding-bottom:80px;">

    {{-- Page header --}}
    <div class="row align-items-end g-4 mb-5">
        <div class="col-lg-8" data-reveal>
            <span class="section-label">Periksa postingan Anda</span>
            <h1 style="font-size:clamp(38px,4.8vw,56px); line-height:1.05; margin:6px 0 14px;">Apakah postingan Anda <em class="text-italic-serif">berbagi pengetahuan?</em></h1>
            <p style="font-size:18px; line-height:1.6; color:var(--charcoal); margin:0; max-width:620px;">Jawab beberapa pertanyaan singkat tentang diri Anda dan satu postingan Facebook Anda. Setelah itu kami perkirakan apakah postingan tersebut termasuk berbagi pengetahuan atau tidak.</p>
        </div>
        <div class="col-lg-4 d-flex justify-content-lg-end" data-reveal style="--d:1">
            <div class="d-flex gap-4" style="font-size:14px; color:var(--slate);">
                <span><i class="bi bi-clock me-1" style="color:var(--primary);"></i>Sekitar 3 menit</span>
                <span><i class="bi bi-shield-check me-1" style="color:var(--primary);"></i>Tersimpan di akun Anda</span>
            </div>
        </div>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger mb-4">
            <strong>Ada jawaban yang perlu diperiksa lagi:</strong>
            <ul class="mb-0 mt-1 ps-3">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
        </div>
    @endif

    {{-- ===== TAB SWITCHER ===== --}}
    <div style="display:flex; gap:8px; margin-bottom:36px;" id="inputModeTabs">
        <button class="tab-pill active" id="tab-manual" data-target="panel-manual" type="button">
            <i class="bi bi-chat-square-text"></i> Isi pertanyaan
        </button>
        <button class="tab-pill" id="tab-csv" data-target="panel-csv" type="button">
            <i class="bi bi-filetype-csv"></i> Banyak postingan (CSV)
        </button>
    </div>

    @php
    $models = [
        'rf_base'  => ['label'=>'Random Forest',      'desc'=>'Semua fitur + HPO',            'ready'=>true],
        'rf_fs'    => ['label'=>'Random Forest + FS', 'desc'=>'Fitur hasil seleksi + HPO',    'ready'=>true],
        'xgb_base' => ['label'=>'XGBoost',            'desc'=>'Semua fitur + HPO',            'ready'=>true],
        'xgb_fs'   => ['label'=>'XGBoost + FS',       'desc'=>'Fitur hasil seleksi + HPO',    'ready'=>true],
    ];
    // Nilai tiap pilihan = kode fitur di dataset. Kode dicocokkan dengan frekuensi kategori pada
    // Tabel 5-6 paper Yuliazmi dkk. (IJIES 2026). S4 kode 0/3 (Ekonomi/Sains non-TI) dan S20
    // (= jumlah jenis teman / 5) adalah inferensi karena paper tidak menuliskan kodenya.
    // Pertanyaan bernama q_* tidak dikirim; nilainya diubah ke fitur oleh JS (lihat derive()).
    $sections = [
        ['title' => 'Tentang Anda', 'intro' => 'Pertanyaan tentang diri Anda dan kebiasaan Anda di media sosial.', 'items' => [
            ['name' => 'S1_Gender', 'q' => 'Apa jenis kelamin Anda?',
             'opts' => ['0' => 'Laki-laki', '1' => 'Perempuan']],
            ['name' => 'S2_Age', 'q' => 'Berapa usia Anda saat ini?',
             'help' => 'Pilih rentang yang sesuai. Data yang dipelajari model berasal dari pengguna berusia 21–64 tahun.',
             'opts' => ['23' => '21–25 tahun', '30.5' => '26–35 tahun', '38' => '36–40 tahun', '45.5' => '41–50 tahun', '57.5' => '51–64 tahun']],
            ['name' => 'S3_Job', 'q' => 'Apa pekerjaan utama Anda?',
             'opts' => ['0' => 'Guru / dosen', '4' => 'Pegawai swasta', '3' => 'Pegawai negeri (PNS)', '6' => 'Wiraswasta / pengusaha',
                        '1' => 'Ibu rumah tangga', '5' => 'Pelajar / mahasiswa', '2' => 'Lainnya']],
            ['name' => 'S4_Education', 'q' => 'Apa bidang ilmu pendidikan terakhir Anda?',
             'help' => 'Yang ditanyakan bidang ilmunya, bukan jenjangnya (SMA, S1, S2).',
             'opts' => ['2' => 'Teknologi informasi / ilmu komputer', '3' => 'Sains atau teknik di luar TI', '0' => 'Ekonomi / bisnis',
                        '5' => 'Ilmu sosial', '1' => 'Ilmu pendidikan / keguruan', '4' => 'Seni, budaya, atau bahasa']],
            ['name' => 'S5_NumSocialMedia', 'q' => 'Berapa banyak media sosial yang Anda pakai, termasuk Facebook?',
             'help' => 'Contohnya Facebook, Instagram, TikTok, X (Twitter), YouTube, dan LinkedIn.', 'compact' => true,
             'opts' => ['1' => '1', '2' => '2', '3' => '3', '4' => '4', '5' => '5', '6' => '6 atau lebih']],
            // Nilai = perkiraan jumlah postingan dalam ±16 bulan (rentang waktu pengambilan data).
            ['name' => 'q_post_freq', 'q' => 'Seberapa sering Anda membuat postingan di Facebook?',
             'opts' => ['20' => 'Jarang — beberapa kali sebulan atau kurang', '70' => 'Kadang-kadang — sekitar seminggu sekali',
                        '200' => 'Cukup sering — beberapa kali seminggu', '500' => 'Sering — hampir setiap hari',
                        '1000' => 'Sangat sering — lebih dari sekali sehari']],
            // Nilai = perkiraan porsi postingan panjang (median di data 0,135).
            ['name' => 'q_long_share', 'q' => 'Seberapa sering postingan Anda panjang, yaitu 5 kalimat atau lebih?',
             'opts' => ['0.05' => 'Jarang sekali', '0.15' => 'Sesekali', '0.3' => 'Cukup sering', '0.8' => 'Hampir selalu']],
            ['name' => 'q_friends', 'type' => 'check', 'q' => 'Siapa saja yang ada di daftar teman Facebook Anda?',
             'help' => 'Boleh pilih lebih dari satu.',
             'opts' => ['keluarga' => 'Keluarga', 'sekolah' => 'Teman sekolah / kuliah', 'kerja' => 'Rekan kerja',
                        'bisnis' => 'Rekan bisnis / pelanggan', 'lain' => 'Lainnya (komunitas, kenalan, dll.)']],
        ]],
        ['title' => 'Tentang postingan Anda', 'intro' => 'Pertanyaan tentang satu postingan yang ingin Anda periksa.', 'items' => [
            ['name' => 'q_text', 'type' => 'text', 'q' => 'Tempelkan isi postingan Anda di sini.',
             'help' => 'Kami hanya menghitung jumlah kata dan kalimatnya di browser Anda. Isi tulisan tidak dikirim atau disimpan. Postingan perlu minimal 5 kalimat.'],
            ['name' => 'S12_PostType', 'q' => 'Postingan ini berupa apa?',
             'opts' => ['3' => 'Tulisan saya sendiri', '0' => 'Saya membagikan ulang (share) postingan orang lain',
                        '1' => 'Saya membagikan dari aplikasi lain (misalnya YouTube atau Instagram)', '2' => 'Ditulis oleh teman di dinding (timeline) saya']],
            ['name' => 'S10_DominantEmotion', 'q' => 'Perasaan apa yang paling terasa dari postingan ini?',
             'opts' => ['2' => 'Senang / gembira', '3' => 'Sayang / cinta', '5' => 'Sedih', '0' => 'Marah / kesal',
                        '1' => 'Takut / khawatir', '-1' => 'Tidak ada perasaan tertentu']],
            ['name' => 'S11_DominantSentiment', 'q' => 'Secara keseluruhan, bagaimana nada postingan ini?',
             'opts' => ['2' => 'Positif', '1' => 'Netral', '0' => 'Negatif', '-1' => 'Tidak menunjukkan sikap apa pun']],
            ['name' => 'S18_MediaPresence', 'q' => 'Apakah postingan ini disertai foto atau video?',
             'opts' => ['1' => 'Ya, ada foto atau video', '0' => 'Tidak, hanya tulisan']],
            ['name' => 'S15_LikesCount', 'type' => 'number', 'q' => 'Berapa banyak suka (like) yang didapat postingan ini?',
             'help' => 'Isi 0 jika belum diposting atau belum ada yang menyukai.', 'max' => 1000000, 'unit' => 'suka'],
            ['name' => 'S16_CommentsCount', 'type' => 'number', 'q' => 'Berapa banyak komentarnya?',
             'help' => 'Isi 0 jika belum ada komentar.', 'max' => 1000000, 'unit' => 'komentar'],
            ['name' => 'S21_TaggedFriends', 'type' => 'number', 'q' => 'Berapa teman yang Anda tandai (tag) di postingan ini?',
             'help' => 'Isi 0 jika tidak ada.', 'max' => 10000, 'unit' => 'teman'],
        ]],
        ['title' => 'Kapan diposting', 'intro' => 'Kapan postingan ini Anda unggah, atau akan Anda unggah.', 'items' => [
            ['name' => 'S13_PostingTime', 'q' => 'Pada waktu apa postingan ini diunggah?',
             'opts' => ['2' => 'Pagi', '3' => 'Siang', '4' => 'Sore', '1' => 'Malam', '0' => 'Dini hari (lewat tengah malam)']],
            ['name' => 'S14_PostingDay', 'q' => 'Pada hari apa?',
             'opts' => ['0' => 'Hari kerja (Senin–Jumat)', '1' => 'Akhir pekan (Sabtu–Minggu)']],
            ['name' => 'S17_COVIDPeriod', 'q' => 'Kapan postingan ini dibuat?', 'default' => '0',
             'opts' => ['0' => 'Maret 2020 atau sesudahnya', '1' => 'Sebelum Maret 2020 (sebelum kasus COVID-19 pertama di Indonesia)']],
        ]],
    ];
    $defaultModel = old('model', 'xgb_fs');
    $qNo = 0;
    $qTotal = collect($sections)->sum(fn ($s) => count($s['items']));
    @endphp

    {{-- ===== PANEL: ISI PERTANYAAN ===== --}}
    <div id="panel-manual">
        <form id="predictionForm" action="{{ route('predict.store') }}" method="POST" novalidate>
            @csrf
            {{-- Fitur turunan, diisi derive(). S19 (topik LDA) tidak ditanyakan karena nomor topik
                 dataset tidak dipublikasikan; diisi topik paling umum (kode 4, "new normal COVID-19"). --}}
            @foreach (['S6_TotalFBPosts', 'S7_LengthyFBPosts', 'S8_WordCount', 'S9_SentenceCount', 'S20_MutualFriendshipType'] as $hidden)
                <input type="hidden" name="{{ $hidden }}" value="">
            @endforeach
            <input type="hidden" name="S19_TopicCategory" value="4">

            <div class="q-progress" aria-live="polite">
                <div class="q-progress__bar"><span id="qProgressFill"></span></div>
                <span id="qProgressText">0 dari {{ $qTotal }} pertanyaan terjawab</span>
            </div>

            @foreach ($sections as $sIdx => $section)
            <section class="q-section">
                <p class="section-label mb-1">Bagian {{ $sIdx + 1 }} dari {{ count($sections) }}</p>
                <h2 class="q-section__title">{{ $section['title'] }}</h2>
                <p class="q-section__intro">{{ $section['intro'] }}</p>

                @foreach ($section['items'] as $item)
                    @php $qNo++; $type = $item['type'] ?? 'radio'; $id = 'q-' . $item['name']; @endphp
                    <fieldset class="q-card" data-q="{{ $item['name'] }}" data-type="{{ $type }}" id="{{ $id }}">
                        <legend class="q-title"><span class="q-num">{{ $qNo }}.</span> {{ $item['q'] }}</legend>
                        @isset($item['help'])<p class="q-help" id="{{ $id }}-help">{{ $item['help'] }}</p>@endisset

                        @if ($type === 'radio' || $type === 'check')
                            <div class="choices {{ !empty($item['compact']) ? 'choices--compact' : '' }}">
                                @foreach ($item['opts'] as $val => $text)
                                    @php $val = (string) $val; @endphp
                                    <label class="choice">
                                        @if ($type === 'radio')
                                            <input type="radio" name="{{ $item['name'] }}" value="{{ $val }}"
                                                   @checked(old($item['name'], $item['default'] ?? null) === $val)>
                                        @else
                                            <input type="checkbox" name="{{ $item['name'] }}[]" value="{{ $val }}"
                                                   @checked(in_array($val, (array) old($item['name'], []), true))>
                                        @endif
                                        <span>{{ $text }}</span>
                                    </label>
                                @endforeach
                            </div>
                        @elseif ($type === 'number')
                            <div class="d-flex align-items-center gap-3">
                                <input type="number" class="form-control q-number" name="{{ $item['name'] }}" min="0"
                                       max="{{ $item['max'] }}" step="1" inputmode="numeric" placeholder="0"
                                       value="{{ old($item['name']) }}" aria-describedby="{{ $id }}-help">
                                <span class="q-unit">{{ $item['unit'] }}</span>
                            </div>
                        @else
                            <textarea id="postText" class="form-control q-text" rows="7" aria-describedby="{{ $id }}-help"
                                      placeholder="Tulis atau tempel postingan Facebook Anda…"></textarea>
                            <p class="q-count" id="postCount">0 kata · 0 kalimat</p>
                        @endif
                        <p class="q-error" role="alert"></p>
                    </fieldset>
                @endforeach
            </section>
            @endforeach

            <details class="q-advanced">
                <summary>Pengaturan lanjutan: pilih model <span>(bawaan: XGBoost + FS, akurasi terbaik)</span></summary>
                <div class="row g-3 mt-1">
                    @foreach ($models as $key => $m)
                    <div class="col-6 col-md-3">
                        <label class="radio-option">
                            <input type="radio" name="model" value="{{ $key }}" class="d-none" @checked($defaultModel===$key)>
                            <div class="radio-option__inner">
                                <div style="font-size:14px; font-weight:700; color:var(--ink-deep); margin-bottom:3px;">{{ $m['label'] }}</div>
                                <div style="font-size:12px; color:var(--slate);">{{ $m['desc'] }}</div>
                            </div>
                        </label>
                    </div>
                    @endforeach
                </div>
            </details>

            <button type="submit" class="btn btn-buy btn-lg w-100" style="font-size:17px; min-height:56px;">
                Lihat hasilnya <i class="bi bi-arrow-right ms-2"></i>
            </button>
        </form>

        <div id="resultSection" style="display:none; margin-top:40px;">
            <hr style="border-color:var(--hairline-soft);">
            <div id="loadingSpinner" class="text-center py-5" style="display:none;">
                <div class="spinner-border"></div>
                <p style="font-size:14px; color:var(--slate); margin-top:12px;">Memproses prediksi...</p>
            </div>
            <div id="resultCards"></div>
        </div>
    </div>

    {{-- ===== PANEL: UPLOAD CSV ===== --}}
    <div id="panel-csv" style="display:none;">

        <div class="alert alert-info mb-4">
            <strong>Format CSV:</strong> Sistem menerima dua format secara otomatis:
            <ul class="mb-1 mt-1 ps-3" style="font-size:13px;">
                <li><strong>Dengan header</strong> — baris pertama berisi nama kolom (urutan bebas, kolom ekstra seperti <code>post_index</code>, <code>anon_user_id</code>, atau <code>label_KSC</code> di-ignore).</li>
                <li><strong>Tanpa header</strong> — langsung data mulai baris 1, urutan kolom harus sesuai <a href="#" id="downloadTemplate" class="alert-link">template</a>.</li>
            </ul>
            <div style="font-size:12px; color:var(--primary-deep);">
                Semua nilai numerik (kode dataset). <code>S18_MediaPresence</code> ditulis 0/1, bukan True/False.
            </div>
        </div>

        <form id="csvForm">
            @csrf
            <p class="section-label">00 — Pilih Model Prediksi</p>
            <div class="row g-3 mb-5">
                @foreach ($models as $key => $m)
                <div class="col-6 col-md-3">
                    <label class="radio-option {{ !$m['ready'] ? 'radio-option--disabled' : '' }}" @if(!$m['ready']) title="Belum tersedia" @endif>
                        <input type="radio" name="csv_model" value="{{ $key }}" class="d-none"
                               @if(!$m['ready']) disabled @endif
                               @if($key==='xgb_fs') checked @endif>
                        <div class="radio-option__inner">
                            <div class="d-flex align-items-start justify-content-between mb-2">
                                <i class="bi {{ $m['ready'] ? 'bi-check-circle-fill' : 'bi-clock' }}"
                                   style="font-size:18px; color:{{ $m['ready'] ? 'var(--success)' : 'var(--stone)' }};"></i>
                                @if(!$m['ready'])
                                    <span style="font-size:11px; font-weight:700; color:var(--slate); background:var(--surface-soft); border:1px solid var(--hairline-soft); padding:2px 8px; border-radius:var(--r-full);">Segera</span>
                                @else
                                    <span style="font-size:11px; font-weight:700; color:var(--success); background:rgba(62,142,94,.12); padding:2px 8px; border-radius:var(--r-full);">Siap</span>
                                @endif
                            </div>
                            <div style="font-size:14px; font-weight:700; color:var(--ink-deep); margin-bottom:3px;">{{ $m['label'] }}</div>
                            <div style="font-size:12px; color:var(--slate);">{{ $m['desc'] }}</div>
                        </div>
                    </label>
                </div>
                @endforeach
            </div>

            <p class="section-label">01 — Upload File CSV</p>
            <div class="upload-dropzone mb-5" id="dropzone">
                <i class="bi bi-cloud-upload" style="font-size:36px; color:var(--stone); display:block; margin-bottom:12px;"></i>
                <p style="font-size:15px; font-weight:500; color:var(--ink-deep); margin-bottom:4px;">Drag &amp; drop file CSV di sini</p>
                <p style="font-size:13px; color:var(--slate); margin-bottom:16px;">atau klik untuk memilih file</p>
                <input type="file" id="csvFileInput" accept=".csv,text/csv" class="d-none">
                <button type="button" class="btn btn-ghost btn-sm" onclick="document.getElementById('csvFileInput').click()">
                    <i class="bi bi-folder2-open me-2"></i>Pilih File
                </button>
                <div id="fileInfo" style="display:none; margin-top:14px;">
                    <span id="fileName" style="font-size:13px; font-weight:700; color:var(--success);"></span>
                    <button type="button" id="removeFile" style="background:none; border:none; color:var(--critical); cursor:pointer; font-size:13px; margin-left:10px;">
                        <i class="bi bi-x-circle"></i> Hapus
                    </button>
                </div>
            </div>

            <button type="submit" class="btn btn-buy btn-lg w-100" style="font-size:16px;">
                <i class="bi bi-cpu me-2"></i>Proses CSV &amp; Prediksi
            </button>
        </form>

        <div id="csvResultSection" style="display:none; margin-top:40px;">
            <hr style="border-color:var(--hairline-soft);">
            <div id="csvLoadingSpinner" class="text-center py-5" style="display:none;">
                <div class="spinner-border"></div>
                <p style="font-size:14px; color:var(--slate); margin-top:12px;">Memproses prediksi batch...</p>
            </div>
            <div id="csvResultContent"></div>
        </div>
    </div>

</div>
@endsection

@push('head')
<style>
/* Tab pills */
.tab-pill {
    display: inline-flex; align-items: center; gap: 6px;
    padding: 10px 20px; font-size: 14px; font-weight: 700;
    letter-spacing: -0.14px; border-radius: var(--r-full);
    border: 1px solid var(--hairline); background: var(--canvas);
    color: var(--ink); cursor: pointer; transition: background .15s, color .15s, border-color .15s;
    font-family: inherit;
}
.tab-pill.active { background: var(--ink-deep); color: #fff; border-color: var(--ink-deep); box-shadow: var(--shadow-sm); }
#inputModeTabs { display: inline-flex !important; padding: 5px; background: var(--surface-soft); border-radius: var(--r-full); border: 1px solid var(--hairline-soft); }
#inputModeTabs .tab-pill { border-color: transparent; background: transparent; font-weight: 600; }
#inputModeTabs .tab-pill.active { background: var(--canvas); color: var(--ink-deep); border-color: var(--hairline-soft); }
.tab-pill:not(.active):hover { background: var(--surface-soft); color: var(--ink-deep); }

/* Form sections */
.form-section {
    background: var(--canvas); border: 1px solid var(--hairline-soft); border-radius: var(--r-xxl);
    padding: 28px 28px 30px; margin-bottom: 18px; box-shadow: var(--shadow-sm);
}
.form-section > .row.mb-5, .form-section > .row:last-child { margin-bottom: 0 !important; }
.form-section .section-label { margin-bottom: 18px; }

/* Radio option (model card) */
.radio-option { cursor: pointer; display: block; }
.radio-option--disabled { cursor: not-allowed; opacity: .45; }
.radio-option__inner {
    border: 1px solid var(--hairline-soft);
    border-radius: 18px;
    padding: 18px;
    background: var(--bg);
    height: 100%;
    transition: border-color .25s, box-shadow .35s var(--ease-out), transform .35s var(--ease-out), background .25s;
}
.radio-option:not(.radio-option--disabled):hover .radio-option__inner { transform: translateY(-2px); box-shadow: var(--shadow-md); }
.radio-option input:checked + .radio-option__inner {
    border-color: var(--primary);
    background: linear-gradient(160deg, var(--primary-tint), var(--canvas) 80%);
    box-shadow: 0 0 0 4px var(--primary-soft);
}
.radio-option:not(.radio-option--disabled):hover .radio-option__inner { border-color: var(--primary); }

/* Info tip icon */
.info-tip {
    font-size: .8rem; color: var(--stone); cursor: pointer;
    vertical-align: middle; transition: color .15s;
}
.info-tip:hover { color: var(--primary); }

/* Tooltip override */
.tooltip-inner {
    background: var(--ink-deep); color: #fff;
    border-radius: var(--r-lg); font-size: 13px;
    font-weight: 400; max-width: 260px;
    text-align: left; padding: 8px 12px;
    font-family: inherit;
}

/* Kuesioner */
.q-progress { position: sticky; top: 64px; z-index: 5; display: flex; align-items: center; gap: 14px;
    background: var(--bg); padding: 10px 0 14px; font-size: 14px; color: var(--slate); }
.q-progress__bar { flex: 1; height: 6px; background: var(--surface-soft); border-radius: 3px; overflow: hidden; }
.q-progress__bar span { display: block; height: 100%; width: 0; background: var(--primary); transition: width .3s; }
.q-section { margin: 28px 0 40px; }
.q-section__title { font-size: 30px; margin: 0 0 4px; }
.q-section__intro { font-size: 16px; color: var(--slate); margin: 0 0 18px; }
.q-card { background: var(--canvas); border: 1px solid var(--hairline-soft); border-radius: var(--r-xl);
    padding: 24px 26px; margin: 0 0 12px; min-width: 0; transition: border-color .2s, box-shadow .2s; }
.q-card.is-missing { border-color: var(--critical); box-shadow: 0 0 0 3px rgba(200, 50, 50, .12); }
.q-title { float: left; width: 100%; font-family: inherit; font-size: 18px; font-weight: 600; line-height: 1.45;
    color: var(--ink-deep); margin: 0 0 6px; padding: 0; }
.q-title + * { clear: left; }
.q-num { color: var(--primary); font-family: var(--font-mono); font-size: 15px; margin-right: 4px; }
.q-help { font-size: 15px; line-height: 1.55; color: var(--slate); margin: 0 0 12px; }
.q-title + .choices, .q-title + .d-flex, .q-title + .q-text { margin-top: 12px; }
.choices { display: grid; gap: 8px; grid-template-columns: repeat(auto-fill, minmax(240px, 1fr)); }
.choices--compact { grid-template-columns: repeat(auto-fill, minmax(130px, 1fr)); }
.choice { display: flex; align-items: center; gap: 12px; min-height: 52px; padding: 12px 16px; margin: 0;
    border: 1px solid var(--hairline); border-radius: var(--r-lg); background: var(--canvas);
    font-size: 16px; line-height: 1.4; color: var(--ink); cursor: pointer; transition: border-color .15s, background .15s; }
.choice:hover { border-color: var(--primary); }
.choice input { width: 20px; height: 20px; flex-shrink: 0; margin: 0; accent-color: var(--primary); cursor: pointer; }
.choice:has(input:checked) { border-color: var(--primary); background: var(--primary-tint); color: var(--ink-deep); font-weight: 600; }
.choice:has(input:focus-visible) { outline: 2px solid var(--primary); outline-offset: 2px; }
.q-number { max-width: 200px; font-size: 18px; min-height: 52px; }
.q-unit { font-size: 16px; color: var(--slate); }
.q-text { font-size: 16px; line-height: 1.6; }
.q-count { font-family: var(--font-mono); font-size: 13px; color: var(--slate); margin: 8px 0 0; }
.q-count.is-short { color: var(--critical); }
.q-error { font-size: 14px; color: var(--critical); margin: 10px 0 0; }
.q-error:empty { display: none; }
.q-advanced { margin: 8px 0 24px; padding: 16px 20px; border: 1px solid var(--hairline-soft); border-radius: var(--r-xl); background: var(--canvas); }
.q-advanced summary { cursor: pointer; font-size: 15px; font-weight: 600; color: var(--ink-deep); }
.q-advanced summary span { font-weight: 400; color: var(--slate); }

/* Upload dropzone */
@property --p { syntax: '<number>'; inherits: false; initial-value: 0; }
.result-ring { --p: 0; width: 132px; height: 132px; border-radius: 50%; display: grid; place-items: center; flex-shrink: 0;
    background: conic-gradient(var(--ring) calc(var(--p) * 1%), var(--surface-soft) 0); transition: --p 1.4s var(--ease-out); }
.result-ring > div { width: 106px; height: 106px; border-radius: 50%; background: var(--canvas); display: grid; place-items: center; text-align: center; }
#resultCards, #csvResultContent { scroll-margin-top: 96px; }
.result-card { background: var(--canvas); border: 1px solid var(--hairline-soft); border-radius: var(--r-feature); padding: 36px; box-shadow: var(--shadow-md); animation: result-in .8s var(--ease-out) both; }
@keyframes result-in { from { opacity: 0; transform: translateY(16px) scale(.98); } to { opacity: 1; transform: none; } }
.upload-dropzone {
    border: 2px dashed var(--hairline);
    border-radius: var(--r-xxxl);
    padding: 48px 24px;
    text-align: center;
    cursor: pointer;
    background: var(--surface-soft);
    transition: border-color .15s, background .15s;
}
.upload-dropzone.drag-over { border-color: var(--primary); background: var(--primary-soft); }
</style>
@endpush

@push('scripts')
<script>
const riskBg   = {0:'var(--risk-0-bg)', 1:'var(--risk-1-bg)', 2:'var(--risk-2-bg)'};
const riskFg   = {0:'var(--risk-0-fg)', 1:'var(--risk-1-fg)', 2:'var(--risk-2-fg)'};
const riskText = {0:'Bukan Berbagi Pengetahuan', 1:'Berbagi Pengetahuan'};
const modelLabels = @json(\App\Models\Prediction::$modelLabels);

// Escape agar data dari CSV/respons tidak tersuntik sebagai HTML.
const esc = s => String(s ?? '').replace(/[&<>"']/g, c =>
    ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));

// Tooltips
document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(el =>
        new bootstrap.Tooltip(el, {trigger:'hover focus', placement:'top'})
    );
});

// Tab switching
document.querySelectorAll('.tab-pill').forEach(btn => {
    btn.addEventListener('click', function() {
        document.querySelectorAll('.tab-pill').forEach(b => b.classList.remove('active'));
        this.classList.add('active');
        const t = this.dataset.target;
        document.getElementById('panel-manual').style.display = t==='panel-manual' ? '' : 'none';
        document.getElementById('panel-csv').style.display    = t==='panel-csv'    ? '' : 'none';
    });
});

// ===== Kuesioner =====
const form = document.getElementById('predictionForm');
const postText = document.getElementById('postText');
const checked = name => form.querySelector(`[name="${name}"]:checked`)?.value;

// Hitung kata & kalimat di browser; teks tidak dikirim.
function countText(t) {
    const words = (t.match(/[\p{L}\p{N}]+(?:['’-][\p{L}\p{N}]+)*/gu) || []).length;
    const sentences = t.split(/[.!?…]+(?=\s|$)|\n+/).filter(s => /[\p{L}\p{N}]/u.test(s)).length;
    return {words, sentences};
}

// Ubah jawaban yang ramah pengguna menjadi fitur dataset.
function derive() {
    const set = (n, v) => { form.elements[n].value = v; };
    const freq = Number(checked('q_post_freq')), share = Number(checked('q_long_share'));
    set('S6_TotalFBPosts', freq || '');
    set('S7_LengthyFBPosts', freq && share ? Math.max(1, Math.round(freq * share)) : '');
    const c = countText(postText.value);
    set('S8_WordCount', c.words || '');
    set('S9_SentenceCount', c.sentences || '');
    const friends = form.querySelectorAll('[name="q_friends[]"]:checked').length;
    set('S20_MutualFriendshipType', friends ? (friends / 5).toFixed(1) : '');
    const counter = document.getElementById('postCount');
    counter.textContent = `${c.words} kata · ${c.sentences} kalimat`
        + (c.sentences && c.sentences < 5 ? ' — perlu minimal 5 kalimat' : '');
    counter.classList.toggle('is-short', c.sentences > 0 && c.sentences < 5);
}

// Pesan kosong = pertanyaan sudah terjawab dengan benar.
function problem(card) {
    const name = card.dataset.q;
    switch (card.dataset.type) {
        case 'radio': return checked(name) ? '' : 'Silakan pilih salah satu jawaban.';
        case 'check': return form.querySelector(`[name="${name}[]"]:checked`) ? '' : 'Silakan pilih minimal satu.';
        case 'number': {
            const el = form.elements[name], n = Number(el.value);
            if (el.value === '') return 'Silakan isi angkanya. Isi 0 jika tidak ada.';
            return Number.isInteger(n) && n >= 0 && n <= Number(el.max) ? '' : 'Isi dengan bilangan bulat, mulai dari 0.';
        }
        default: {
            const c = countText(postText.value);
            if (!c.sentences) return 'Silakan tempelkan isi postingan Anda.';
            return c.sentences < 5
                ? `Postingan Anda baru ${c.sentences} kalimat. Model ini hanya mengenal postingan minimal 5 kalimat.` : '';
        }
    }
}

function updateProgress() {
    derive();
    const cards = [...form.querySelectorAll('.q-card')];
    const done = cards.filter(c => !problem(c)).length;
    document.getElementById('qProgressText').textContent = `${done} dari ${cards.length} pertanyaan terjawab`;
    document.getElementById('qProgressFill').style.width = (done / cards.length * 100) + '%';
    cards.forEach(c => {
        if (c.classList.contains('is-missing') && !problem(c)) {
            c.classList.remove('is-missing');
            c.querySelector('.q-error').textContent = '';
        }
    });
}
form.addEventListener('input', updateProgress);
form.addEventListener('change', updateProgress);
updateProgress();

// Manual form submit
form.addEventListener('submit', async function(e) {
    e.preventDefault();
    derive();
    let first = null;
    form.querySelectorAll('.q-card').forEach(card => {
        const msg = problem(card);
        card.classList.toggle('is-missing', !!msg);
        card.querySelector('.q-error').textContent = msg;
        if (msg && !first) first = card;
    });
    if (first) {
        first.scrollIntoView({behavior: 'smooth', block: 'center'});
        first.querySelector('input, textarea')?.focus({preventScroll: true});
        return;
    }
    const data = {};
    new FormData(this).forEach((v, k) => { if (k !== '_token' && !k.startsWith('q_')) data[k] = v; });

    const section = document.getElementById('resultSection');
    const spin    = document.getElementById('loadingSpinner');
    const out     = document.getElementById('resultCards');
    section.style.display = 'block';
    spin.style.display    = 'block';
    out.innerHTML = '';
    section.scrollIntoView({behavior:'smooth', block:'start'});

    try {
        const res  = await fetch('{{ route("predict.store") }}', {
            method:'POST',
            headers:{
                'Content-Type':'application/json',
                'Accept':'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            },
            body: JSON.stringify(data),
        });
        const json = await res.json();
        spin.style.display = 'none';

        if (!res.ok || json.status !== 'success') {
            out.innerHTML = `<div class="alert alert-danger">${esc(json.message)||'Terjadi kesalahan'}</div>`;
            return;
        }

        const p     = json.prediction;
        const bg    = riskBg[p.final_prediction]   ?? '#ccc';
        const fg    = riskFg[p.final_prediction]   ?? '#000';
        const label = riskText[p.final_prediction] ?? '?';
        const mName = modelLabels[p.selected_model] ?? p.selected_model;
        const conf  = (p.confidence * 100).toFixed(2);

        const advice = {
            0: 'Postingan Anda kemungkinan bukan konten berbagi pengetahuan. Isinya lebih bersifat pribadi, hiburan, atau sapaan. Jika ingin berbagi pengetahuan, coba tambahkan informasi, langkah, atau pengalaman yang bisa dipelajari pembaca.',
            1: 'Postingan Anda kemungkinan termasuk berbagi pengetahuan: berisi informasi, pengalaman, atau wawasan yang berguna bagi orang lain.',
        }[p.final_prediction] ?? '';
        out.innerHTML = `
            <span class="section-label mb-3">Hasil prediksi</span>
            <div class="result-card mb-4">
                <div class="d-flex flex-wrap align-items-center gap-4">
                    <div class="result-ring" style="--ring:${fg};" id="resultRing">
                        <div><div><div class="display-serif" style="font-size:28px; line-height:1; color:var(--ink-deep);">${conf}%</div>
                        <div style="font-size:11px; letter-spacing:.08em; text-transform:uppercase; color:var(--slate); margin-top:4px;">confidence</div></div></div>
                    </div>
                    <div style="flex:1; min-width:240px;">
                        <p style="font-size:13px; color:var(--slate); margin:0 0 8px;">Knowledge-sharing · ${esc(mName)}</p>
                        <h2 class="display-serif" style="font-size:40px; line-height:1.1; margin:0 0 14px;">
                            <span style="display:inline-block; padding:4px 22px 8px; border-radius:var(--r-full); background:${bg}; color:${fg};">${label}</span>
                        </h2>
                        <p style="font-size:15.5px; margin:0; max-width:520px;">${advice}</p>
                    </div>
                </div>
            </div>
            <p style="font-size:13px; color:var(--slate);"><i class="bi bi-info-circle me-1"></i>Hasil ini perkiraan, bukan penilaian pasti. Model belajar dari postingan 81 pengguna Facebook Indonesia (2019–2021) dan tepat sekitar 3 dari 4 kali pada data uji. Untuk pengguna baru, ketepatannya lebih rendah.</p>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('history') }}" class="btn btn-primary">Lihat riwayat <i class="bi bi-arrow-right ms-1"></i></a>
                <button type="button" class="btn btn-outline-primary" onclick="window.scrollTo({top:0, behavior:'smooth'})">Ubah jawaban</button>
            </div>
        `;
        requestAnimationFrame(() => requestAnimationFrame(() => {
            const r = document.getElementById('resultRing');
            if (r) r.style.setProperty('--p', conf);
        }));
        out.scrollIntoView({behavior: 'smooth', block: 'start'});
    } catch (err) {
        spin.style.display = 'none';
        out.innerHTML = `<div class="alert alert-danger">Gagal terhubung: ${err.message}</div>`;
    }
});

// CSV dropzone
const dropzone   = document.getElementById('dropzone');
const csvInput   = document.getElementById('csvFileInput');
const fileInfo   = document.getElementById('fileInfo');
const fileNameEl = document.getElementById('fileName');
let selectedFile = null;

dropzone.addEventListener('click', e => { if(!e.target.closest('button')&&!e.target.closest('#fileInfo')) csvInput.click(); });
dropzone.addEventListener('dragover', e => { e.preventDefault(); dropzone.classList.add('drag-over'); });
dropzone.addEventListener('dragleave', () => dropzone.classList.remove('drag-over'));
dropzone.addEventListener('drop', e => { e.preventDefault(); dropzone.classList.remove('drag-over'); const f=e.dataTransfer.files[0]; if(f) setFile(f); });
csvInput.addEventListener('change', () => { if(csvInput.files[0]) setFile(csvInput.files[0]); });
document.getElementById('removeFile').addEventListener('click', () => { selectedFile=null; csvInput.value=''; fileInfo.style.display='none'; });

function setFile(file) {
    if (!file.name.toLowerCase().endsWith('.csv')) { alert('Hanya file .csv yang diterima.'); return; }
    selectedFile = file;
    fileNameEl.textContent = file.name + ' (' + (file.size/1024).toFixed(1) + ' KB)';
    fileInfo.style.display = 'block';
}

// CSV template download
document.getElementById('downloadTemplate').addEventListener('click', e => {
    e.preventDefault();
    const cols = @json(\App\Models\Prediction::FEATURE_FIELDS);
    // Contoh = baris pertama dataset (post_index 1).
    const ex   = ['0','45.5','6','2','5','189','2','72','7','-1','-1','0','2','0','0','0','0','1','3','1','5'];
    const csv  = cols.join(',') + '\n' + ex.join(',');
    const url  = URL.createObjectURL(new Blob([csv], {type:'text/csv'}));
    const a    = document.createElement('a'); a.href=url; a.download='template_prediksi.csv'; a.click();
    URL.revokeObjectURL(url);
});

// CSV submit
document.getElementById('csvForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    if (!selectedFile) { alert('Pilih file CSV terlebih dahulu.'); return; }
    const model = document.querySelector('input[name="csv_model"]:checked')?.value;
    if (!model) { alert('Pilih model prediksi terlebih dahulu.'); return; }

    const section = document.getElementById('csvResultSection');
    const spin    = document.getElementById('csvLoadingSpinner');
    const out     = document.getElementById('csvResultContent');
    section.style.display = 'block'; spin.style.display = 'block'; out.innerHTML = '';
    section.scrollIntoView({behavior:'smooth', block:'start'});

    const fd = new FormData();
    fd.append('model', model);
    fd.append('csv', selectedFile);

    try {
        const res  = await fetch('{{ route("predict.csv") }}', {
            method: 'POST',
            headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            },
            body: fd,
        });
        const json = await res.json();
        spin.style.display = 'none';

        if (!res.ok || json.status !== 'success') {
            out.innerHTML = `<div class="alert alert-danger">${esc(json.message)||'Terjadi kesalahan'}</div>`;
            return;
        }

        const mName = modelLabels[json.model] ?? json.model;
        const ok    = json.results.filter(r=>r.status==='success').length;
        const fail  = json.total - ok;

        let rows = '';
        json.results.forEach(r => {
            if (r.status==='success') {
                const bg = riskBg[r.final_prediction]??'#ccc', fg=riskFg[r.final_prediction]??'#000';
                rows += `<tr>
                    <td style="color:var(--slate);font-size:13px;">${r.row}</td>
                    <td style="font-weight:500;">${esc(r.input.S8_WordCount)||'—'}</td>
                    <td>${esc(r.input.S15_LikesCount)||'—'}</td>
                    <td><span style="padding:3px 10px;border-radius:var(--r-full);background:${bg};color:${fg};font-size:12px;font-weight:700;">${riskText[r.final_prediction]??'?'}</span></td>
                    <td style="font-weight:700;color:var(--ink-deep);">${(r.confidence*100).toFixed(2)}%</td>
                    <td><span style="font-size:12px;font-weight:700;color:var(--success);">Berhasil</span></td>
                </tr>`;
            } else {
                rows += `<tr style="background:rgba(196,87,63,.05);">
                    <td style="color:var(--slate);font-size:13px;">${r.row}</td>
                    <td colspan="4" style="font-size:13px;color:var(--critical);">${esc(r.message)}</td>
                    <td><span style="font-size:12px;font-weight:700;color:var(--critical);">Gagal</span></td>
                </tr>`;
            }
        });

        out.innerHTML = `
            <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
                <div>
                    <p class="section-label mb-1">Hasil Prediksi Batch</p>
                    <p style="font-size:14px;color:var(--charcoal);margin:0;">Model: <strong style="color:var(--ink-deep);">${mName}</strong></p>
                </div>
                <div class="d-flex gap-2 flex-wrap">
                    <span style="padding:4px 12px;border-radius:var(--r-full);background:var(--surface-soft);border:1px solid var(--hairline-soft);font-size:13px;font-weight:700;color:var(--ink);">${json.total} baris</span>
                    <span style="padding:4px 12px;border-radius:var(--r-full);background:rgba(62,142,94,.12);font-size:13px;font-weight:700;color:var(--success);">${ok} berhasil</span>
                    ${fail>0?`<span style="padding:4px 12px;border-radius:var(--r-full);background:rgba(196,87,63,.10);font-size:13px;font-weight:700;color:var(--critical);">${fail} gagal</span>`:''}
                </div>
            </div>
            <div class="table-container mb-4">
                <table class="table mb-0">
                    <thead><tr><th>#</th><th>Jumlah kata</th><th>Like</th><th>Hasil</th><th>Confidence</th><th>Status</th></tr></thead>
                    <tbody>${rows}</tbody>
                </table>
            </div>
            <div class="alert alert-info">Semua baris yang berhasil telah disimpan ke riwayat prediksi.</div>
            <a href="{{ route('history') }}" class="btn btn-outline-primary">Lihat Riwayat &rarr;</a>
        `;
    } catch (err) {
        spin.style.display = 'none';
        out.innerHTML = `<div class="alert alert-danger">Gagal terhubung: ${err.message}</div>`;
    }
});
</script>
@endpush
