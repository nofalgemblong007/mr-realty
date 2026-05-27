@extends('layouts.app')

@section('title', 'Login - MR Realty')

@section('content')
<div class="login-page">
    <div class="login-box">
        <div class="login-header">
            <i class="fas fa-building fa-3x mb-3"></i>
            <h3 class="mb-1">MR Realty</h3>
            <p class="mb-0 opacity-75">Tenant Monitoring System</p>
        </div>
        <div class="login-body">
            <form method="POST" action="{{ route('login') }}">
                @csrf
                
                @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-circle me-2"></i>
                    {{ $errors->first() }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                @endif

                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <div class="input-group">
                        <span class="input-group-text bg-white">
                            <i class="fas fa-envelope text-muted"></i>
                        </span>
                        <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" 
                               placeholder="email@contoh.com" required>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label">Password</label>
                    <div class="input-group">
                        <span class="input-group-text bg-white">
                            <i class="fas fa-lock text-muted"></i>
                        </span>
                        <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" 
                               placeholder="Password" required>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary btn-login">
                    <i class="fas fa-sign-in-alt me-2"></i> Login
                </button>
            </form>

            <hr class="my-4">

            <div class="text-center">
                <p class="text-muted mb-2">Belum punya akun?</p>
                <a href="{{ route('register') }}" class="btn btn-outline-primary btn-sm">
                    <i class="fas fa-user-plus me-1"></i> Daftar Marketing
                </a>
            </div>
        </div>
    </div>
</div>
@endsection