@extends('layouts.app')
@section('title', 'Data Penghuni')
@section('content')
<div class="d-flex justify-content-between mb-3"><h4>Data Penghuni</h4>
    <a href="{{ route('admin.penghuni.create') }}" class="btn btn-dark">+ Tambah Penghuni</a></div>
<div class="table-responsive"><table class="table table-striped bg-white align-middle">
<thead><tr><th>Nama</th><th>Kamar</th><th>No. HP</th><th>No. KTP</th><th>KTP</th><th>Masuk</th><th></th></tr></thead><tbody>
@forelse($penghuni as $p)
<tr><td>{{ $p->nama }}<br><small class="text-muted">{{ $p->user->email }}</small></td><td>{{ $p->kamar->nomor ?? '-' }}</td>
<td>{{ $p->no_hp }}</td><td>{{ $p->no_ktp }}</td>
<td>@if($p->foto_ktp)<a href="{{ asset('storage/'.$p->foto_ktp) }}" target="_blank">Lihat</a>@else - @endif</td>
<td>{{ $p->tanggal_masuk->format('d/m/Y') }}</td>
<td class="text-nowrap"><a href="{{ route('admin.penghuni.edit', $p) }}" class="btn btn-sm btn-outline-primary">Edit</a>
<form method="POST" action="{{ route('admin.penghuni.destroy', $p) }}" class="d-inline" onsubmit="return confirm('Hapus penghuni ini?')">
@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Hapus</button></form></td></tr>
@empty<tr><td colspan="7" class="text-muted">Belum ada penghuni.</td></tr>@endforelse
</tbody></table></div>
@endsection
