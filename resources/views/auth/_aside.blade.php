{{-- Panel informasi untuk halaman auth (dipakai login & register) --}}
@push('head')
<style>
    .auth-wrap { min-height: calc(100vh - 64px); display: grid; grid-template-columns: 1fr 1fr; gap: 0; }
    @media (max-width: 991.98px) { .auth-wrap { grid-template-columns: 1fr; } .auth-aside { display: none !important; } }
    .auth-form { display: flex; align-items: center; justify-content: center; padding: 56px 24px; }
    .auth-card { width: 100%; max-width: 420px; }
    .auth-card h1 { font-size: 44px; line-height: 1.05; margin: 14px 0 10px; }
    .auth-aside {
        margin: 16px; border-radius: var(--r-feature); background: var(--ink-deep); color: #fff;
        display: flex; flex-direction: column; justify-content: space-between; padding: 44px; min-height: 560px;
    }
    .auth-aside .label { font-family: var(--font-mono); font-size: 11.5px; letter-spacing: .04em; text-transform: uppercase; color: rgba(255,255,255,.5); }
    .post-card { background: #fff; color: var(--ink-deep); border-radius: var(--r-xl); padding: 20px; max-width: 420px; }
    .post-card .lines span { display: block; height: 7px; border-radius: 2px; background: var(--surface-soft); margin-top: 8px; }
    .post-card dl { display: grid; grid-template-columns: auto 1fr; gap: 4px 14px; margin: 16px 0 0; font-family: var(--font-mono); font-size: 12px; }
    .post-card dt { color: var(--steel); font-weight: 400; } .post-card dd { margin: 0; color: var(--ink); }
    .post-card .out { display: flex; justify-content: space-between; align-items: center; margin-top: 16px; padding-top: 14px; border-top: 1px solid var(--hairline-soft); }
    .auth-aside h2 { color: #fff; font-size: 30px; line-height: 1.2; max-width: 440px; margin: 0; }
    .auth-aside h2 em { color: #9EADFF; }
    .auth-aside .meta { font-size: 13px; color: rgba(255,255,255,.55); margin: 14px 0 0; }
    .pwd-toggle { border: 1px solid var(--hairline); border-left: 0; background: var(--canvas); color: var(--slate); }
    .pwd-toggle:hover { background: var(--surface-soft); color: var(--ink-deep); }
</style>
@endpush

<aside class="auth-aside">
    <div>
        <span class="label">Contoh input → output</span>
        <div class="post-card mt-3" aria-hidden="true">
            <div class="lines"><span style="width:92%"></span><span style="width:80%"></span><span style="width:64%"></span></div>
            <dl>
                <dt>S8 kata</dt><dd>214</dd>
                <dt>S9 kalimat</dt><dd>11</dd>
                <dt>S15 like</dt><dd>37</dd>
                <dt>S19 topik</dt><dd>3</dd>
            </dl>
            <div class="out">
                <span class="mono" style="font-size:12px; color:var(--slate);">XGBoost + FS</span>
                <span class="mono" style="font-size:12px; padding:3px 8px; border-radius:4px; background:var(--risk-1-bg); color:var(--risk-1-fg);">KSC · 0.82</span>
            </div>
        </div>
    </div>
    <div>
        <h2>Dari 21 fitur sebuah postingan, model menebak apakah isinya <em>berbagi pengetahuan.</em></h2>
        <p class="meta">Lumen · data 1.841 postingan Facebook Indonesia (Yuliazmi dkk., CC BY 4.0)</p>
    </div>
</aside>

@push('scripts')
<script>
function togglePwd(id, btn) {
    const inp = document.getElementById(id);
    const ic  = btn.querySelector('i');
    const show = inp.type === 'password';
    inp.type = show ? 'text' : 'password';
    ic.className = show ? 'bi bi-eye-slash' : 'bi bi-eye';
}
</script>
@endpush
