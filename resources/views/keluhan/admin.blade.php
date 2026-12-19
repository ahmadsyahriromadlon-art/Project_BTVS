@extends('layouts.app')
@section('title', 'Kelola Keluhan')
@section('content')
<h4 class="mb-3">Keluhan Penghuni</h4>
<div class="mb-3 btn-group">
    <a href="{{ route('admin.keluhan.index') }}" class="btn btn-sm btn-outline-dark {{ !request('status') ? 'active':'' }}">Semua</a>
    @foreach(['baru','diproses','selesai'] as $s)<a href="{{ route('admin.keluhan.index',['status'=>$s]) }}" class="btn btn-sm btn-outline-dark {{ request('status')==$s?'active':'' }}">{{ ucfirst($s) }}</a>@endforeach
</div>
@forelse($keluhan as $k)
<div class="card mb-3"><div class="card-body">
    <div class="d-flex justify-content-between"><strong>{{ $k->judul }}</strong><small class="text-muted">{{ $k->created_at->format('d M Y H:i') }}</small></div>
    <small class="text-muted">{{ $k->penghuni->nama }} &middot; Kamar {{ $k->penghuni->kamar->nomor ?? '-' }}</small>
    <p class="my-2">{{ $k->deskripsi }}</p>
    <form method="POST" action="{{ route('admin.keluhan.update', $k) }}" class="row g-2">
        @csrf @method('PATCH')
        <div class="col-md-3"><select name="status" class="form-select form-select-sm">
            @foreach(['baru','diproses','selesai'] as $s)<option value="{{ $s }}" @selected($k->status==$s)>{{ ucfirst($s) }}</option>@endforeach</select></div>
        <div class="col-md-7"><input name="tanggapan" class="form-control form-control-sm" placeholder="Tanggapan (opsional)" value="{{ $k->tanggapan }}"></div>
        <div class="col-md-2"><button class="btn btn-sm btn-dark w-100">Simpan</button></div>
    </form>
</div></div>
@empty<p class="text-muted">Tidak ada keluhan.</p>@endforelse
@endsection
