@extends('layouts.app')

@section('title', 'Login - MR Realty')

@section('content')
<div class="login-page">
    <div class="login-box">
        <div class="login-header">
            <i class="fas fa-building fa-3x mb-3"></i>
            <h3 class="mb-1 fw-bold">MR REALTY</h3>
            <p class="mb-0 opacity-75">Silakan login untuk memantau kontrak</p>
        </div>
        
        <div class="login-body">
            <form action="{{ route('login') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Email Address</label>
                    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" placeholder="admin@mrrealty.com" required autofocus>
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                </div>
                
                <div class="mb-4 form-check">
                    <input type="checkbox" name="remember" class="form-check-input" id="remember">
                    <label class="form-check-label" for="remember">Ingat saya</label>
                </div>
                
                <button type="submit" class="btn btn-login">
                    <i class="fas fa-sign-in-alt me-2"></i>LOGIN
                </button>
            </form>
            
            <hr class="my-4">
            
            <div class="text-center">
                <p class="text-muted mb-2">Bukan Admin?</p>
                <a href="{{ route('register') }}" class="btn btn-outline-secondary w-100">
                    <i class="fas fa-user-plus me-2"></i>DAFTAR MARKETING SEKARANG
                </a>
            </div>

            <div class="text-center mt-4">
                <small class="text-muted">© 2026 MR Realty Property Agent</small>
            </div>
        </div>
    </div>
</div>
@endsection