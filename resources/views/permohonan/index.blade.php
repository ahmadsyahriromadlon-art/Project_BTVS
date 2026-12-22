@extends('layouts.app')
@section('title', 'Permohonan Kamar')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div><h4 class="mb-1">Permohonan Kamar</h4><p class="text-muted mb-0">Ajukan kamar yang tersedia; kamar baru terisi setelah disetujui pemilik.</p></div>
    @if($penghuni->kamar)<span class="badge text-bg-success">Kamar {{ $penghuni->kamar->nomor }}</span>@endif
</div>

@if(!$penghuni->kamar && !$permohonan->contains('status', 'menunggu'))
    <div class="card shadow-sm mb-4"><div class="card-body">
        <h5>Pilih kamar</h5>
        @if($kamar->isEmpty())
            <p class="text-muted mb-0">Belum ada kamar kosong saat ini. Silakan cek kembali nanti.</p>
        @else
            <form method="POST" action="{{ route('permohonan.store') }}" class="row g-3">
                @csrf
                <div class="col-md-5">
                    <label class="form-label">Kamar tersedia</label>
                    <select name="kamar_id" class="form-select" required>
                        <option value="">Pilih kamar</option>
                        @foreach($kamar as $item)
                            <option value="{{ $item->id }}" @selected(old('kamar_id') == $item->id)>Kamar {{ $item->nomor }} — {{ $item->tipe }} — Rp {{ number_format($item->harga, 0, ',', '.') }}/bulan</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-5">
                    <label class="form-label">Catatan untuk pemilik (opsional)</label>
                    <input name="catatan" value="{{ old('catatan') }}" class="form-control" maxlength="2000" placeholder="Contoh: rencana mulai tinggal bulan depan">
                </div>
                <div class="col-md-2 d-flex align-items-end"><button class="btn btn-dark w-100">Ajukan</button></div>
            </form>
        @endif
    </div></div>
@elseif(!$penghuni->kamar)
    <div class="alert alert-info">Permohonan Anda sedang menunggu keputusan pemilik kos.</div>
@endif

<div class="card shadow-sm"><div class="card-header">Riwayat Permohonan</div>
    <div class="table-responsive"><table class="table align-middle mb-0">
        <thead><tr><th>Kamar</th><th>Tanggal</th><th>Catatan</th><th>Status</th><th>Tanggapan</th></tr></thead>
        <tbody>
        @forelse($permohonan as $item)
            <tr>
                <td>{{ $item->kamar->nomor }} <span class="text-muted">({{ $item->kamar->tipe }})</span></td>
                <td>{{ $item->created_at->format('d M Y') }}</td>
                <td>{{ $item->catatan ?: '-' }}</td>
                <td><span class="badge text-bg-{{ ['menunggu' => 'warning', 'diterima' => 'success', 'ditolak' => 'danger'][$item->status] }}">{{ ucfirst($item->status) }}</span></td>
                <td>{{ $item->tanggapan ?: '-' }}</td>
            </tr>
        @empty
            <tr><td colspan="5" class="text-center text-muted py-3">Belum ada permohonan.</td></tr>
        @endforelse
        </tbody>
    </table></div>
</div>
@endsection
