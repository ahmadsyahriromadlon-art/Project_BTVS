<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'BTVS') - Kos Ibu Sri Sulasmi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>body{background:#f6f7f9}.navbar-brand{font-weight:700;letter-spacing:.5px}</style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="{{ route('home') }}"><i class="bi bi-house-door"></i> BTVS</a>
        <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#nav"><span class="navbar-toggler-icon"></span></button>
        <div id="nav" class="collapse navbar-collapse">
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link" href="{{ route('home') }}">Info Kamar</a></li>
                @auth
                    <li class="nav-item"><a class="nav-link" href="{{ route('dashboard') }}">Dashboard</a></li>
                    @if(auth()->user()->isAdmin())
                        <li class="nav-item"><a class="nav-link" href="{{ route('admin.kamar.index') }}">Kamar</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('admin.penghuni.index') }}">Penghuni</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('admin.keluhan.index') }}">Keluhan</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('admin.permohonan.index') }}">Permohonan</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('admin.pembayaran.index') }}">Pembayaran</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('admin.pengumuman.index') }}">Pengumuman</a></li>
                    @else
                        <li class="nav-item"><a class="nav-link" href="{{ route('keluhan.index') }}">Keluhan Saya</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('permohonan.index') }}">Permohonan Kamar</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('pembayaran.index') }}">Pembayaran</a></li>
                    @endif
                @endauth
            </ul>
            @auth
                <form method="POST" action="{{ route('logout') }}" class="d-flex align-items-center gap-2">
                    @csrf
                    <span class="text-white-50 small">{{ auth()->user()->name }}</span>
                    <button class="btn btn-outline-light btn-sm">Keluar</button>
                </form>
            @else
                <div class="d-flex gap-2">
                    <a href="{{ route('login') }}" class="btn btn-outline-light btn-sm">Masuk</a>
                    <a href="{{ route('register') }}" class="btn btn-light btn-sm">Daftar</a>
                </div>
            @endauth
        </div>
    </div>
</nav>

<main class="container py-4">
    @if(session('ok'))<div class="alert alert-success">{{ session('ok') }}</div>@endif
    @if(session('err'))<div class="alert alert-danger">{{ session('err') }}</div>@endif
    @if($errors->any() && !request()->routeIs('login'))
        <div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
    @endif
    @yield('content')
</main>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
