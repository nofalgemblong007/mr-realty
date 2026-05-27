@extends('layouts.app')

@section('title', 'Register - MR Realty')

@section('content')
<div class="login-page">
    <div class="login-box">
        <div class="login-header">
            <i class="fas fa-user-plus fa-3x mb-3"></i>
            <h3 class="mb-1 fw-bold">DAFTAR MARKETING</h3>
            <p class="mb-0 opacity-75">Buat akun baru untuk MR Realty</p>
        </div>
        
        <div class="login-body">
            <form action="{{ route('register') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Nama Lengkap</label>
                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" placeholder="Contoh: John Doe" required autofocus>
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Email Address</label>
                    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" placeholder="marketing@mrrealty.com" required>
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" placeholder="••••••••" required>
                    @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="mb-4">
                    <label class="form-label">Konfirmasi Password</label>
                    <input type="password" name="password_confirmation" class="form-control" placeholder="••••••••" required>
                </div>
                
                <button type="submit" class="btn btn-login">
                    <i class="fas fa-user-plus me-2"></i>DAFTAR SEKARANG
                </button>
            </form>
            
            <hr class="my-4">
            
            <div class="text-center">
                <p class="text-muted mb-0">Sudah punya akun? 
                    <a href="{{ route('login') }}" class="text-decoration-none fw-semibold">Login di sini</a>
                </p>
            </div>

            <div class="text-center mt-4">
                <small class="text-muted">© 2026 MR Realty Property Agent</small>
            </div>
        </div>
    </div>
</div>
@endsection