@extends('layouts.app')
@section('title', 'Dashboard Pemilik')
@section('content')
<h4 class="mb-3">Dashboard Pemilik Kos</h4>
<div class="row g-3 mb-4">
    @foreach([['Total Kamar',$total,'dark'],['Kosong',$kosong,'success'],['Terisi',$terisi,'secondary'],['Perawatan',$perawatan,'warning'],['Penghuni',$penghuni,'primary'],['Keluhan Baru',$keluhanBaru,'danger']] as [$l,$v,$c])
    <div class="col-6 col-md-4 col-lg-2"><div class="card text-bg-{{ $c }} text-center"><div class="card-body">
        <div class="fs-2 fw-bold">{{ $v }}</div><div class="small">{{ $l }}</div></div></div></div>
    @endforeach
</div>
<div class="card"><div class="card-header">Keluhan Terbaru</div>
<table class="table mb-0"><thead><tr><th>Penghuni</th><th>Kamar</th><th>Judul</th><th>Status</th></tr></thead><tbody>
@forelse($keluhanTerbaru as $k)
<tr><td>{{ $k->penghuni->nama }}</td><td>{{ $k->penghuni->kamar->nomor ?? '-' }}</td><td>{{ $k->judul }}</td><td><span class="badge text-bg-info">{{ $k->status }}</span></td></tr>
@empty <tr><td colspan="4" class="text-muted">Belum ada keluhan.</td></tr> @endforelse
</tbody></table></div>
@endsection
