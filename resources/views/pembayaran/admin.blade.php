@extends('layouts.app')
@section('title', 'Pembayaran')
@section('content')
<h4 class="mb-1">Tagihan dan Pembayaran</h4>
<p class="text-muted mb-3">Buat tagihan dari tarif kamar penghuni, lalu tandai lunas setelah pembayaran diterima.</p>
<div class="card shadow-sm mb-4"><div class="card-body">
    <h5>Buat tagihan</h5>
    @if($penghuni->isEmpty())
        <p class="text-muted mb-0">Belum ada penghuni yang menempati kamar.</p>
    @else
        <form method="POST" action="{{ route('admin.pembayaran.store') }}" class="row g-3">
            @csrf
            <div class="col-md-4"><label class="form-label">Penghuni</label>
                <select name="penghuni_id" class="form-select" required>
                    <option value="">Pilih penghuni</option>
                    @foreach($penghuni as $orang)
                        <option value="{{ $orang->id }}" @selected(old('penghuni_id') == $orang->id)>{{ $orang->nama }} — kamar {{ $orang->kamar->nomor }} — Rp {{ number_format($orang->kamar->harga, 0, ',', '.') }}/bln</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2"><label class="form-label">Bulan</label>
                <select name="bulan" class="form-select" required>
                    @foreach(range(1, 12) as $bulan)<option value="{{ $bulan }}" @selected(old('bulan', now()->month) == $bulan)>{{ [1=>'Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'][$bulan] }}</option>@endforeach
                </select>
            </div>
            <div class="col-md-2"><label class="form-label">Tahun</label><input type="number" name="tahun" class="form-control" min="2020" max="2100" value="{{ old('tahun', now()->year) }}" required></div>
            <div class="col-md-2"><label class="form-label">Jatuh tempo</label><input type="date" name="jatuh_tempo" class="form-control" value="{{ old('jatuh_tempo', now()->addDays(7)->toDateString()) }}" required></div>
            <div class="col-md-2 d-flex align-items-end"><button class="btn btn-dark w-100">Buat tagihan</button></div>
        </form>
    @endif
</div></div>

<div class="card shadow-sm"><div class="card-header">Riwayat tagihan</div><div class="table-responsive"><table class="table align-middle mb-0">
    <thead><tr><th>Penghuni</th><th>Periode</th><th>Jumlah</th><th>Jatuh tempo</th><th>Status</th><th>Tindakan</th></tr></thead>
    <tbody>
    @forelse($pembayaran as $item)
        <tr>
            <td>{{ $item->penghuni->nama }} <small class="text-muted">(kamar {{ $item->penghuni->kamar->nomor ?? '—' }})</small></td>
            <td>{{ $item->namaBulan() }} {{ $item->tahun }}</td>
            <td>Rp {{ number_format($item->jumlah, 0, ',', '.') }}</td>
            <td>{{ $item->jatuh_tempo->format('d M Y') }}</td>
            <td><span class="badge text-bg-{{ $item->status === 'lunas' ? 'success' : 'warning' }}">{{ $item->status === 'lunas' ? 'Lunas' : 'Belum dibayar' }}</span></td>
            <td>
                @if($item->status !== 'lunas')
                    <form method="POST" action="{{ route('admin.pembayaran.lunas', $item) }}">@csrf @method('PATCH')<button class="btn btn-success btn-sm">Tandai lunas</button></form>
                @else
                    <small class="text-muted">{{ $item->dibayar_pada?->format('d M Y H:i') }}</small>
                @endif
            </td>
        </tr>
    @empty
        <tr><td colspan="6" class="text-center text-muted py-4">Belum ada tagihan.</td></tr>
    @endforelse
    </tbody>
</table></div></div>
@endsection
