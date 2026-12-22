@extends('layouts.app')
@section('title', 'Daftar Penghuni')
@section('content')
<div class="row justify-content-center">
    <div class="col-md-6 col-lg-5">
        <div class="card shadow-sm"><div class="card-body p-4">
            <h4 class="mb-1">Buat akun penghuni</h4>
            <p class="text-muted mb-4">Daftar dulu, lalu pilih kamar dan tunggu persetujuan pemilik kos.</p>
            <form method="POST" action="{{ route('register') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Nama lengkap</label>
                    <input name="nama" value="{{ old('nama') }}" class="form-control @error('nama') is-invalid @enderror" required maxlength="100" autocomplete="name">
                    @error('nama')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" required autocomplete="email">
                    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="mb-3">
                    <label class="form-label">Nomor HP</label>
                    <input name="no_hp" value="{{ old('no_hp') }}" class="form-control @error('no_hp') is-invalid @enderror" required maxlength="20" autocomplete="tel">
                    @error('no_hp')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="mb-3">
                    <label class="form-label">Kata sandi</label>
                    <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" required minlength="8" autocomplete="new-password">
                    @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="mb-3">
                    <label class="form-label">Ulangi kata sandi</label>
                    <input type="password" name="password_confirmation" class="form-control" required minlength="8" autocomplete="new-password">
                </div>
                <button class="btn btn-dark w-100">Daftar dan lanjut pilih kamar</button>
            </form>
            <p class="text-center text-muted small mt-3 mb-0">Sudah punya akun? <a href="{{ route('login') }}">Masuk</a></p>
        </div></div>
    </div>
</div>
@endsection
