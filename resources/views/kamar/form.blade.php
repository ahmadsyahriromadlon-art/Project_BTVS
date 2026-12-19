@extends('layouts.app')
@section('title', 'Form Kamar')
@section('content')
<h4>{{ $kamar->exists ? 'Edit' : 'Tambah' }} Kamar</h4>
<form method="POST" class="card card-body mt-3" action="{{ $kamar->exists ? route('admin.kamar.update', $kamar) : route('admin.kamar.store') }}">
    @csrf @if($kamar->exists) @method('PUT') @endif
    <div class="row g-3">
        <div class="col-md-4"><label class="form-label">Nomor</label><input name="nomor" class="form-control" value="{{ old('nomor', $kamar->nomor) }}" required></div>
        <div class="col-md-4"><label class="form-label">Tipe</label><input name="tipe" class="form-control" value="{{ old('tipe', $kamar->tipe ?? 'Standar') }}" required></div>
        <div class="col-md-4"><label class="form-label">Harga / bulan (Rp)</label><input type="number" name="harga" class="form-control" value="{{ old('harga', $kamar->harga) }}" required></div>
        <div class="col-md-8"><label class="form-label">Fasilitas</label><textarea name="fasilitas" rows="2" class="form-control">{{ old('fasilitas', $kamar->fasilitas) }}</textarea></div>
        <div class="col-md-4"><label class="form-label">Status</label>
            <select name="status" class="form-select">
                @foreach(['kosong','terisi','perawatan'] as $s)<option value="{{ $s }}" @selected(old('status', $kamar->status ?? 'kosong') == $s)>{{ ucfirst($s) }}</option>@endforeach
            </select></div>
    </div>
    <div class="mt-3"><button class="btn btn-dark">Simpan</button> <a href="{{ route('admin.kamar.index') }}" class="btn btn-light">Batal</a></div>
</form>
@endsection
