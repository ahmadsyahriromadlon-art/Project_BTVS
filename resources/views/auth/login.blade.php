@extends('layouts.app')
@section('title', 'Masuk')
@section('content')
<div class="row justify-content-center">
    <div class="col-md-5">
        <div class="card shadow-sm"><div class="card-body p-4">
            <h4 class="mb-3">Masuk ke BTVS</h4>
            <form method="POST" action="{{ route('login') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" required autofocus>
                    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="mb-3">
                    <label class="form-label">Kata Sandi</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <div class="form-check mb-3"><input class="form-check-input" type="checkbox" name="remember" id="r"><label class="form-check-label" for="r">Ingat saya</label></div>
                <button class="btn btn-dark w-100">Masuk</button>
            </form>
            <p class="text-center text-muted small mt-3 mb-0">Belum punya akun? <a href="{{ route('register') }}">Daftar sebagai penghuni</a></p>
            <hr><small class="text-muted">Demo: admin@btvs.test / password123</small>
        </div></div>
    </div>
</div>
@endsection
