@extends('layouts.app')
@section('title', 'Form Pengumuman')
@section('content')
<h4>{{ $item->exists ? 'Edit' : 'Tambah' }} Pengumuman / Tata Tertib</h4>
<form method="POST" class="card card-body mt-3" action="{{ $item->exists ? route('admin.pengumuman.update', $item) : route('admin.pengumuman.store') }}">
    @csrf @if($item->exists) @method('PUT') @endif
    <div class="mb-3"><label class="form-label">Jenis</label>
        <select name="jenis" class="form-select">
            @foreach(['pengumuman'=>'Pengumuman','tata_tertib'=>'Tata Tertib'] as $v=>$l)<option value="{{ $v }}" @selected(old('jenis',$item->jenis)==$v)>{{ $l }}</option>@endforeach
        </select></div>
    <div class="mb-3"><label class="form-label">Judul</label><input name="judul" class="form-control" value="{{ old('judul',$item->judul) }}" required></div>
    <div class="mb-3"><label class="form-label">Isi</label><textarea name="isi" rows="4" class="form-control" required>{{ old('isi',$item->isi) }}</textarea></div>
    <div><button class="btn btn-dark">Simpan</button> <a href="{{ route('admin.pengumuman.index') }}" class="btn btn-light">Batal</a></div>
</form>
@endsection
