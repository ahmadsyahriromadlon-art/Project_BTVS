@extends('layouts.app')
@section('title', 'Pengumuman')
@section('content')
<div class="d-flex justify-content-between mb-3"><h4>Pengumuman & Tata Tertib</h4>
    <a href="{{ route('admin.pengumuman.create') }}" class="btn btn-dark">+ Tambah</a></div>
<table class="table table-striped bg-white"><thead><tr><th>Jenis</th><th>Judul</th><th>Isi</th><th></th></tr></thead><tbody>
@forelse($data as $d)
<tr><td><span class="badge text-bg-{{ $d->jenis=='tata_tertib'?'dark':'primary' }}">{{ str_replace('_',' ',$d->jenis) }}</span></td>
<td>{{ $d->judul }}</td><td>{{ $d->isi }}</td>
<td class="text-nowrap"><a href="{{ route('admin.pengumuman.edit', $d) }}" class="btn btn-sm btn-outline-primary">Edit</a>
<form method="POST" action="{{ route('admin.pengumuman.destroy', $d) }}" class="d-inline" onsubmit="return confirm('Hapus?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Hapus</button></form></td></tr>
@empty<tr><td colspan="4" class="text-muted">Belum ada data.</td></tr>@endforelse
</tbody></table>
@endsection
