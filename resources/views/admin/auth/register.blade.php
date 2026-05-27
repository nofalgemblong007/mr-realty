@extends('layouts.app')

@section('title', 'Register - MR Realty')

@section('content')
<div class="login-page">
    <div class="login-box">
        <div class="login-header">
            <i class="fas fa-user-plus fa-3x mb-3"></i>
            <h3 class="mb-1">Daftar Marketing</h3>
            <p class="mb-0 opacity-75">MR Realty</p>
        </div>
        <div class="login-body">
            <form method="POST" action="{{ route('register') }}">
                @csrf
                
                <div class="mb-3">
                    <label class="form-label">Nama Lengkap</label>
                    <input type="text" name="name" class="form-control" placeholder="Nama lengkap Anda" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" placeholder="email@contoh.com" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">No. WhatsApp</label>
                    <input type="text" name="phone" class="form-control" placeholder="0812xxxxxxx">
                </div>

                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" placeholder="Min. 8 karakter" required>
                </div>

                <div class="mb-4">
                    <label class="form-label">Konfirmasi Password</label>
                    <input type="password" name="password_confirmation" class="form-control" placeholder="Ulangi password" required>
                </div>

                <button type="submit" class="btn btn-primary btn-login">
                    <i class="fas fa-user-plus me-2"></i> Daftar
                </button>
            </form>

            <hr class="my-4">

            <div class="text-center">
                <p class="text-muted mb-2">Sudah punya akun?</p>
                <a href="{{ route('login') }}" class="btn btn-outline-primary btn-sm">
                    <i class="fas fa-sign-in-alt me-1"></i> Login
                </a>
            </div>
        </div>
    </div>
</div>
@endsection