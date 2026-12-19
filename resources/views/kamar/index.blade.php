@extends('layouts.app')
@section('title', 'Kelola Kamar')
@section('content')
@php $warna = ['kosong'=>'success','terisi'=>'secondary','perawatan'=>'warning']; @endphp
<div class="d-flex justify-content-between mb-3"><h4>Manajemen Kamar</h4>
    <a href="{{ route('admin.kamar.create') }}" class="btn btn-dark">+ Tambah Kamar</a></div>
<div class="table-responsive"><table class="table table-striped bg-white align-middle">
<thead><tr><th>Nomor</th><th>Tipe</th><th>Harga</th><th>Fasilitas</th><th>Status</th><th></th></tr></thead><tbody>
@forelse($kamar as $k)
<tr><td>{{ $k->nomor }}</td><td>{{ $k->tipe }}</td><td>Rp {{ number_format($k->harga,0,',','.') }}</td><td>{{ $k->fasilitas }}</td>
<td><span class="badge text-bg-{{ $warna[$k->status] }}">{{ $k->status }}</span></td>
<td class="text-nowrap">
    <a href="{{ route('admin.kamar.edit', $k) }}" class="btn btn-sm btn-outline-primary">Edit</a>
    <form method="POST" action="{{ route('admin.kamar.destroy', $k) }}" class="d-inline" onsubmit="return confirm('Hapus kamar ini?')">
        @csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Hapus</button></form>
</td></tr>
@empty<tr><td colspan="6" class="text-muted">Belum ada kamar.</td></tr>@endforelse
</tbody></table></div>
@endsection
