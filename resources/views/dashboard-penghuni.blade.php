@extends('layouts.app')
@section('title', 'Dashboard Penghuni')
@section('content')
<h4 class="mb-3">Halo, {{ auth()->user()->name }}</h4>
<div class="row g-3">
    <div class="col-md-4"><div class="card"><div class="card-body">
        <h6 class="text-muted">Kamar Anda</h6>
        @if($penghuni && $penghuni->kamar)
            <div class="fs-3 fw-bold">{{ $penghuni->kamar->nomor }}</div>
            <div>{{ $penghuni->kamar->tipe }} &middot; Rp {{ number_format($penghuni->kamar->harga,0,',','.') }}/bln</div>
            <small class="text-muted">Masuk: {{ $penghuni->tanggal_masuk->format('d M Y') }}</small>
        @else <span class="text-muted">Belum terhubung dengan kamar.</span> @endif
        <div class="mt-3"><a href="{{ route('keluhan.create') }}" class="btn btn-dark btn-sm">Ajukan Keluhan</a></div>
    </div></div></div>
    <div class="col-md-4"><div class="card"><div class="card-header">Keluhan Terakhir</div>
        <ul class="list-group list-group-flush">
        @forelse($keluhan as $k)<li class="list-group-item d-flex justify-content-between">{{ $k->judul }}<span class="badge text-bg-info">{{ $k->status }}</span></li>
        @empty<li class="list-group-item text-muted">Belum ada.</li>@endforelse</ul></div></div>
    <div class="col-md-4"><div class="card"><div class="card-header">Pengumuman & Tata Tertib</div>
        <ul class="list-group list-group-flush">
        @forelse($pengumuman as $p)<li class="list-group-item"><strong>{{ $p->judul }}</strong><br><small>{{ $p->isi }}</small></li>
        @empty<li class="list-group-item text-muted">Belum ada.</li>@endforelse</ul></div></div>
</div>
@endsection
