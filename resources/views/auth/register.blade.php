@extends('layouts.app')
@section('title', 'Registrasi - Lost and Found UMAH Palembang')

@section('content')
<div class="auth-wrapper">
    <div class="auth-card">
        <div class="auth-logo">
            <i class="bi bi-person-plus"></i>
        </div>
        <h3 class="text-center mb-1" style="font-weight:700;color:var(--neutral-800)">Daftar Akun</h3>
        <p class="text-center mb-4" style="color:var(--neutral-500);font-size:0.875rem">Lost and Found UMAH Palembang</p>

        @if(session('error'))
            <div class="alert alert-danger" style="border-radius:8px;font-size:0.85rem">
                <i class="bi bi-exclamation-circle"></i> {{ session('error') }}
            </div>
        @endif

        <form method="POST" action="{{ route('register') }}">
            @csrf
            <div class="mb-3">
                <label class="form-label" style="font-weight:600;font-size:0.85rem">Nama Lengkap</label>
                <input type="text" name="name" class="form-control" value="{{ old('name') }}" placeholder="masukkan nama lengkap" required autofocus>
            </div>
            <div class="mb-3">
                <label class="form-label" style="font-weight:600;font-size:0.85rem">Email</label>
                <input type="email" name="email" class="form-control" value="{{ old('email') }}" placeholder="masukkan email" required>
            </div>
            <div class="mb-3">
                <label class="form-label" style="font-weight:600;font-size:0.85rem">Password</label>
                <input type="password" name="password" class="form-control" placeholder="minimal 6 karakter" required>
            </div>
            <div class="mb-3">
                <label class="form-label" style="font-weight:600;font-size:0.85rem">Konfirmasi Password</label>
                <input type="password" name="password_confirmation" class="form-control" placeholder="ulangi password" required>
            </div>

            <div class="mb-3">
                <div class="g-recaptcha" data-sitekey="{{ config('services.recaptcha.site_key', '6LeIxAcTAAAAAJcZVRqyHh71UMIEGNQ_MXjiZKhI') }}"></div>
            </div>

            <button type="submit" class="btn btn-primary w-100 mb-3" style="padding:0.7rem;font-size:0.9rem">
                <i class="bi bi-person-plus"></i> Daftar
            </button>
        </form>

        <div class="text-center my-3" style="position:relative">
            <hr style="border-color:var(--neutral-200)">
            <span style="position:absolute;top:50%;left:50%;transform:translate(-50%,-50%);background:white;padding:0 0.75rem;font-size:0.8rem;color:var(--neutral-400)">atau</span>
        </div>

        <a href="{{ route('auth.google') }}" class="google-btn">
            <svg width="18" height="18" viewBox="0 0 24 24"><path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/><path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/><path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"/><path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84C6.71 7.31 9.14 5.38 12 5.38z"/></svg>
            Daftar dengan Google
        </a>

        <p class="text-center mt-4 mb-0" style="font-size:0.85rem;color:var(--neutral-500)">
            Sudah punya akun? <a href="{{ route('login') }}" style="color:var(--primary);font-weight:600">Masuk</a>
        </p>
    </div>
</div>

<script src="https://www.google.com/recaptcha/api.js"></script>
@endsection
