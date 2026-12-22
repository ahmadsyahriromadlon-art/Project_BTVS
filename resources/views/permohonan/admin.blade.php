@extends('layouts.app')
@section('title', 'Persetujuan Kamar')
@section('content')
<h4 class="mb-1">Permohonan Kamar</h4>
<p class="text-muted mb-3">Setujui permohonan untuk menandai kamar terisi dan menghubungkan kamar ke profil penghuni.</p>
<div class="card shadow-sm"><div class="table-responsive"><table class="table align-middle mb-0">
    <thead><tr><th>Calon penghuni</th><th>Kamar</th><th>Tanggal</th><th>Catatan</th><th>Status</th><th style="min-width:280px">Tindakan / Tanggapan</th></tr></thead>
    <tbody>
    @forelse($permohonan as $item)
        <tr>
            <td>{{ $item->penghuni->nama }}<br><small class="text-muted">{{ $item->penghuni->user->email }} · {{ $item->penghuni->no_hp }}</small></td>
            <td>{{ $item->kamar->nomor }}<br><small class="text-muted">{{ $item->kamar->tipe }} · Rp {{ number_format($item->kamar->harga, 0, ',', '.') }}/bln</small></td>
            <td>{{ $item->created_at->format('d M Y') }}</td>
            <td>{{ $item->catatan ?: '-' }}</td>
            <td><span class="badge text-bg-{{ ['menunggu' => 'warning', 'diterima' => 'success', 'ditolak' => 'danger'][$item->status] }}">{{ ucfirst($item->status) }}</span></td>
            <td>
                @if($item->status === 'menunggu')
                    <form method="POST" action="{{ route('admin.permohonan.update', $item) }}" class="d-grid gap-2">
                        @csrf @method('PATCH')
                        <input name="tanggapan" class="form-control form-control-sm" placeholder="Tanggapan (opsional)" maxlength="2000">
                        <div class="d-flex gap-2">
                            <button name="status" value="diterima" class="btn btn-success btn-sm">Setujui</button>
                            <button name="status" value="ditolak" class="btn btn-outline-danger btn-sm">Tolak</button>
                        </div>
                    </form>
                @else
                    {{ $item->tanggapan ?: '—' }}
                @endif
            </td>
        </tr>
    @empty
        <tr><td colspan="6" class="text-center text-muted py-4">Belum ada permohonan kamar.</td></tr>
    @endforelse
    </tbody>
</table></div></div>
@endsection
