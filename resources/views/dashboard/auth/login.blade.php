@extends('layouts.app')

@section('title', 'Login Customer')

@section('content')
<div class="login-card">
    <div class="text-center mb-4">
        <h2 class="fw-bold">Login Customer</h2>
        <p class="text-muted">Masukkan email dan password Anda</p>
    </div>
    
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    
    @if(session('loginError'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('loginError') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    
    <form action="{{ url('/login') }}" method="POST">
        @csrf
        
        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" 
                   class="form-control @error('email') is-invalid @enderror" 
                   id="email" 
                   name="email" 
                   value="{{ old('email') }}"
                   placeholder="customer@example.com"
                   required>
            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        
        <div class="mb-3">
            <label for="password" class="form-label">Password</label>
            <input type="password" 
                   class="form-control @error('password') is-invalid @enderror" 
                   id="password" 
                   name="password" 
                   placeholder="Masukkan password Anda"
                   required>
            @error('password')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        
        <div class="d-grid gap-2">
            <button type="submit" class="btn btn-primary btn-lg">
                Login
            </button>
        </div>
    </form>
    
    <div class="text-center mt-4">
        <p class="text-muted">Belum punya akun? <a href="{{ url('/register') }}" class="text-decoration-none">Daftar disini</a></p>
    </div>

    @if(session('registerSuccess'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('registerSuccess') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
</div>
@endsection