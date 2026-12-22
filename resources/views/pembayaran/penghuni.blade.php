@extends('layouts.app')
@section('title', 'Pembayaran Kos')
@section('content')
<h4 class="mb-1">Tagihan dan Pembayaran</h4>
<p class="text-muted mb-3">Catatan pembayaran kos yang dibuat oleh pemilik. Pembayaran dikonfirmasi oleh pemilik kos.</p>
<div class="card shadow-sm"><div class="table-responsive"><table class="table align-middle mb-0">
    <thead><tr><th>Periode</th><th>Jumlah</th><th>Jatuh tempo</th><th>Status</th><th>Dikonfirmasi</th></tr></thead>
    <tbody>
    @forelse($pembayaran as $item)
        <tr>
            <td>{{ $item->namaBulan() }} {{ $item->tahun }}</td>
            <td>Rp {{ number_format($item->jumlah, 0, ',', '.') }}</td>
            <td>{{ $item->jatuh_tempo->format('d M Y') }}</td>
            <td><span class="badge text-bg-{{ $item->status === 'lunas' ? 'success' : 'warning' }}">{{ $item->status === 'lunas' ? 'Lunas' : 'Belum dibayar' }}</span></td>
            <td>{{ $item->dibayar_pada?->format('d M Y H:i') ?? '—' }}</td>
        </tr>
    @empty
        <tr><td colspan="5" class="text-center text-muted py-4">Belum ada tagihan.</td></tr>
    @endforelse
    </tbody>
</table></div></div>
@endsection
