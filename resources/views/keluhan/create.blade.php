@extends('layouts.app')
@section('title', 'Ajukan Keluhan')
@section('content')
<h4>Ajukan Keluhan / Kerusakan Fasilitas</h4>
<form method="POST" action="{{ route('keluhan.store') }}" class="card card-body mt-3">
    @csrf
    <div class="mb-3"><label class="form-label">Judul</label><input name="judul" class="form-control" value="{{ old('judul') }}" required></div>
    <div class="mb-3"><label class="form-label">Deskripsi</label><textarea name="deskripsi" rows="4" class="form-control" required>{{ old('deskripsi') }}</textarea></div>
    <div><button class="btn btn-dark">Kirim</button> <a href="{{ route('keluhan.index') }}" class="btn btn-light">Batal</a></div>
</form>
@endsection
