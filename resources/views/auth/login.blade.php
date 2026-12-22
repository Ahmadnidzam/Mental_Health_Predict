@extends('layouts.app')

@section('title', 'Masuk — Lumen')

@section('content')
<div class="auth-wrap">
    <div class="auth-form">
        <div class="auth-card">
            <span class="section-label" data-reveal>Selamat datang kembali</span>
            <h1 data-reveal style="--d:1">Masuk ke <em class="text-italic-serif">Lumen</em></h1>
            <p style="color:var(--slate); margin-bottom:32px; --d:2;" data-reveal>Lanjutkan prediksi dan lihat riwayat Anda.</p>

            @if ($errors->any())
                <div class="alert alert-danger mb-4">{{ $errors->first() }}</div>
            @endif

            <form method="POST" action="{{ route('login') }}" data-reveal style="--d:2">
                @csrf
                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}"
                           class="form-control @error('email') is-invalid @enderror"
                           placeholder="contoh@email.com" required autofocus autocomplete="email">
                    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <div class="input-group">
                        <input type="password" id="password" name="password"
                               class="form-control @error('password') is-invalid @enderror"
                               placeholder="Masukkan password" required autocomplete="current-password">
                        <button class="btn pwd-toggle" type="button" onclick="togglePwd('password', this)" aria-label="Tampilkan password">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                </div>

                <div class="mb-4 d-flex align-items-center gap-2">
                    <input type="checkbox" class="form-check-input" id="remember" name="remember" style="margin:0;">
                    <label class="form-check-label" for="remember" style="font-size:14px; color:var(--charcoal);">Ingat saya</label>
                </div>

                <button type="submit" class="btn btn-primary w-100 btn-lg">Masuk <i class="bi bi-arrow-right ms-1"></i></button>
            </form>

            <p style="font-size:14px; color:var(--slate); margin:28px 0 0; text-align:center;">
                Belum punya akun? <a href="{{ route('register') }}" style="font-weight:600;">Daftar gratis</a>
            </p>
        </div>
    </div>
    @include('auth._aside')
</div>
@endsection
