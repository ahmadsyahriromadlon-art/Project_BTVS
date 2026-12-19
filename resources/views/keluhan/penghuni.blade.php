@extends('layouts.app')
@section('title', 'Keluhan Saya')
@section('content')
<div class="d-flex justify-content-between mb-3"><h4>Riwayat Keluhan</h4>
    <a href="{{ route('keluhan.create') }}" class="btn btn-dark">+ Ajukan Keluhan</a></div>
@forelse($keluhan as $k)
<div class="card mb-2"><div class="card-body">
    <div class="d-flex justify-content-between"><strong>{{ $k->judul }}</strong><span class="badge text-bg-info">{{ $k->status }}</span></div>
    <p class="mb-1">{{ $k->deskripsi }}</p>
    @if($k->tanggapan)<div class="alert alert-light py-1 mb-1"><small><strong>Tanggapan pemilik:</strong> {{ $k->tanggapan }}</small></div>@endif
    <small class="text-muted">{{ $k->created_at->format('d M Y H:i') }}</small>
</div></div>
@empty<p class="text-muted">Belum ada keluhan.</p>@endforelse
@endsection
