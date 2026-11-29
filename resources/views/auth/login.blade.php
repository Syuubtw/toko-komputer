@extends('layouts.app')

@section('title', 'Admin Login')

@section('content')
<div class="container" style="max-width:460px;">

    <div class="form-card mt-3">
        <div class="text-center mb-4">
            <div class="brand-icon mx-auto mb-3" style="width:48px;height:48px;font-size:20px;">
                <i class="fas fa-shield-alt"></i>
            </div>
            <h1 style="font-family:var(--font-head);font-size:22px;font-weight:800;margin-bottom:4px;">
                Login Admin TechStore
            </h1>
            <p class="text-muted" style="font-size:13.5px;">
                Masuk untuk mengelola produk dan kategori toko
            </p>
        </div>

        @if($errors->any())
            <div class="error-box">
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('login.submit') }}" method="POST">
            @csrf

            <div class="form-group">
                <label class="form-label" for="email">Email Admin</label>
                <input type="email" id="email" name="email" class="form-control"
                       value="{{ old('email') }}" placeholder="admin@techstore.id" required autofocus>
            </div>

            <div class="form-group">
                <label class="form-label" for="password">Password</label>
                <input type="password" id="password" name="password" class="form-control"
                       placeholder="••••••••" required>
            </div>

            <div class="form-check mb-3">
                <input type="checkbox" class="form-check-input" id="remember" name="remember">
                <label class="form-check-label text-muted" for="remember" style="font-size:13px;">
                    Ingat saya
                </label>
            </div>

            <button type="submit" class="btn-primary btn-block">
                <i class="fas fa-sign-in-alt"></i> Masuk
            </button>
        </form>

        <div class="mt-4 p-3 rounded-3" style="background:var(--surface2);border:1px solid var(--border);font-size:13px;">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="fw-bold text-dark"><i class="fas fa-key text-primary me-1"></i> Akun Demo Admin</span>
                <button type="button" class="btn-outline-primary" style="padding:3px 10px;font-size:12px;"
                        onclick="document.getElementById('email').value='admin@techstore.id';document.getElementById('password').value='TechStore#2026';">
                    Isi Otomatis
                </button>
            </div>
            <div class="text-muted">Email: <code class="text-dark">admin@techstore.id</code></div>
            <div class="text-muted">Password: <code class="text-dark">TechStore#2026</code></div>
        </div>
    </div>

</div>
@endsection
