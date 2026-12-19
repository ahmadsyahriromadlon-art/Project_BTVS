@extends('layouts.app')
@section('title', 'Form Penghuni')
@section('content')
<h4>{{ $penghuni->exists ? 'Edit' : 'Tambah' }} Penghuni</h4>
<form method="POST" enctype="multipart/form-data" class="card card-body mt-3"
      action="{{ $penghuni->exists ? route('admin.penghuni.update', $penghuni) : route('admin.penghuni.store') }}">
    @csrf @if($penghuni->exists) @method('PUT') @endif
    <div class="row g-3">
        <div class="col-md-6"><label class="form-label">Nama Lengkap</label><input name="nama" class="form-control" value="{{ old('nama', $penghuni->nama) }}" required></div>
        @unless($penghuni->exists)
        <div class="col-md-3"><label class="form-label">Email (login)</label><input type="email" name="email" class="form-control" value="{{ old('email') }}" required></div>
        <div class="col-md-3"><label class="form-label">Kata Sandi</label><input type="password" name="password" class="form-control" required></div>
        @endunless
        <div class="col-md-4"><label class="form-label">No. HP</label><input name="no_hp" class="form-control" value="{{ old('no_hp', $penghuni->no_hp) }}" required></div>
        <div class="col-md-4"><label class="form-label">No. KTP</label><input name="no_ktp" class="form-control" value="{{ old('no_ktp', $penghuni->no_ktp) }}" required></div>
        <div class="col-md-4"><label class="form-label">Tanggal Masuk</label><input type="date" name="tanggal_masuk" class="form-control" value="{{ old('tanggal_masuk', optional($penghuni->tanggal_masuk)->format('Y-m-d')) }}" required></div>
        <div class="col-md-6"><label class="form-label">Kamar</label>
            <select name="kamar_id" class="form-select" required>
                <option value="">-- pilih kamar kosong --</option>
                @foreach($kamar as $k)<option value="{{ $k->id }}" @selected(old('kamar_id', $penghuni->kamar_id) == $k->id)>{{ $k->nomor }} - {{ $k->tipe }}</option>@endforeach
            </select></div>
        <div class="col-md-6"><label class="form-label">Foto KTP (opsional, maks 2MB)</label><input type="file" name="foto_ktp" accept="image/*" class="form-control"></div>
    </div>
    <div class="mt-3"><button class="btn btn-dark">Simpan</button> <a href="{{ route('admin.penghuni.index') }}" class="btn btn-light">Batal</a></div>
</form>
@endsection
