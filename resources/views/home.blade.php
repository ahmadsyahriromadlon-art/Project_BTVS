@extends('layouts.app')
@section('title', 'Info Kamar')
@section('content')
@php $warna = ['kosong'=>'success','terisi'=>'secondary','perawatan'=>'warning']; @endphp
<div class="p-4 mb-4 bg-white rounded shadow-sm">
    <h3>Kos Ibu Sri Sulasmi</h3>
    <p class="mb-0 text-muted">Jl. Pandega Marta VI, Caturtunggal, Depok, Sleman, DIY. Saat ini tersedia
        <strong class="text-success">{{ $jumlahKosong }} kamar kosong</strong>.</p>
</div>

<div class="mb-3 btn-group">
    <a href="{{ route('home') }}" class="btn btn-sm btn-outline-dark {{ !request('status') ? 'active' : '' }}">Semua</a>
    @foreach(['kosong','terisi','perawatan'] as $s)
        <a href="{{ route('home', ['status'=>$s]) }}" class="btn btn-sm btn-outline-dark {{ request('status')==$s ? 'active' : '' }}">{{ ucfirst($s) }}</a>
    @endforeach
</div>

<div class="row g-3 mb-4">
    @forelse($kamar as $k)
    <div class="col-md-4 col-lg-3">
        <div class="card h-100 shadow-sm">
            <div class="card-body">
                <div class="d-flex justify-content-between"><h5>Kamar {{ $k->nomor }}</h5>
                    <span class="badge text-bg-{{ $warna[$k->status] }}">{{ ucfirst($k->status) }}</span></div>
                <div class="text-muted small">{{ $k->tipe }}</div>
                <div class="fw-bold my-2">Rp {{ number_format($k->harga, 0, ',', '.') }} / bulan</div>
                <div class="small">{{ $k->fasilitas }}</div>
            </div>
        </div>
    </div>
    @empty <p class="text-muted">Belum ada data kamar.</p> @endforelse
</div>

<div class="row g-3">
    <div class="col-md-6"><div class="card"><div class="card-header">Tata Tertib</div>
        <ul class="list-group list-group-flush">
            @forelse($tataTertib as $t)<li class="list-group-item"><strong>{{ $t->judul }}</strong><br><small>{{ $t->isi }}</small></li>
            @empty<li class="list-group-item text-muted">Belum ada.</li>@endforelse
        </ul></div></div>
    <div class="col-md-6"><div class="card"><div class="card-header">Pengumuman</div>
        <ul class="list-group list-group-flush">
            @forelse($pengumuman as $t)<li class="list-group-item"><strong>{{ $t->judul }}</strong><br><small>{{ $t->isi }}</small></li>
            @empty<li class="list-group-item text-muted">Belum ada.</li>@endforelse
        </ul></div></div>
</div>
@endsection
