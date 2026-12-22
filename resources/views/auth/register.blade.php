@extends('layouts.app')

@section('title', 'Daftar — Lumen')

@section('content')
<div class="auth-wrap">
    <div class="auth-form">
        <div class="auth-card">
            <span class="section-label" data-reveal>Akun baru</span>
            <h1 data-reveal style="--d:1">Mulai dengan <em class="text-italic-serif">tenang.</em></h1>
            <p style="color:var(--slate); margin-bottom:32px; --d:2;" data-reveal>Gratis. Riwayat prediksi tersimpan di akun Anda.</p>

            @if ($errors->any())
                <div class="alert alert-danger mb-4">
                    <ul class="mb-0 ps-3">
                        @foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('register') }}" data-reveal style="--d:2">
                @csrf
                <div class="mb-3">
                    <label for="name" class="form-label">Nama lengkap</label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}"
                           class="form-control @error('name') is-invalid @enderror"
                           placeholder="Nama lengkap Anda" required autofocus autocomplete="name">
                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}"
                           class="form-control @error('email') is-invalid @enderror"
                           placeholder="contoh@email.com" required autocomplete="email">
                    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="row g-3 mb-4">
                    <div class="col-sm-6">
                        <label for="password" class="form-label">Password</label>
                        <div class="input-group">
                            <input type="password" id="password" name="password"
                                   class="form-control @error('password') is-invalid @enderror"
                                   placeholder="Min. 8 karakter" required autocomplete="new-password">
                            <button class="btn pwd-toggle" type="button" onclick="togglePwd('password', this)" aria-label="Tampilkan password">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                        @error('password')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-sm-6">
                        <label for="password_confirmation" class="form-label">Ulangi password</label>
                        <div class="input-group">
                            <input type="password" id="password_confirmation" name="password_confirmation"
                                   class="form-control" placeholder="Ulangi" required autocomplete="new-password">
                            <button class="btn pwd-toggle" type="button" onclick="togglePwd('password_confirmation', this)" aria-label="Tampilkan password">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary w-100 btn-lg">Buat akun <i class="bi bi-arrow-right ms-1"></i></button>
            </form>

            <p style="font-size:14px; color:var(--slate); margin:28px 0 0; text-align:center;">
                Sudah punya akun? <a href="{{ route('login') }}" style="font-weight:600;">Masuk di sini</a>
            </p>
        </div>
    </div>
    @include('auth._aside')
</div>
@endsection
