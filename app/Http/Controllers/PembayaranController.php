<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use App\Models\Penghuni;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PembayaranController extends Controller
{
    public function index()
    {
        $penghuni = auth()->user()->penghuni;
        abort_if(!$penghuni, 403, 'Profil penghuni belum tersedia.');

        return view('pembayaran.penghuni', [
            'pembayaran' => $penghuni->pembayaran()->latest('tahun')->latest('bulan')->get(),
        ]);
    }

    public function adminIndex()
    {
        return view('pembayaran.admin', [
            'pembayaran' => Pembayaran::with(['penghuni.kamar'])->latest()->get(),
            'penghuni' => Penghuni::with('kamar')->whereNotNull('kamar_id')->orderBy('nama')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'penghuni_id' => ['required', 'integer', Rule::exists('penghuni', 'id')->whereNotNull('kamar_id')],
            'bulan' => [
                'required', 'integer', 'between:1,12',
                Rule::unique('pembayaran')->where(fn ($query) => $query
                    ->where('penghuni_id', $request->input('penghuni_id'))
                    ->where('tahun', $request->input('tahun'))),
            ],
            'tahun' => ['required', 'integer', 'between:2020,2100'],
            'jatuh_tempo' => ['required', 'date'],
        ], [
            'penghuni_id.exists' => 'Pilih penghuni yang sudah memiliki kamar.',
            'bulan.unique' => 'Tagihan untuk penghuni dan periode tersebut sudah tersedia.',
        ]);

        $penghuni = Penghuni::with('kamar')->findOrFail($data['penghuni_id']);
        Pembayaran::create([
            'penghuni_id' => $penghuni->id,
            'bulan' => $data['bulan'],
            'tahun' => $data['tahun'],
            'jumlah' => $penghuni->kamar->harga,
            'jatuh_tempo' => $data['jatuh_tempo'],
        ]);

        return back()->with('ok', 'Tagihan berhasil dibuat berdasarkan harga kamar penghuni.');
    }

    public function markPaid(Pembayaran $pembayaran)
    {
        if ($pembayaran->status !== 'lunas') {
            $pembayaran->update(['status' => 'lunas', 'dibayar_pada' => now()]);
        }

        return back()->with('ok', 'Status pembayaran diperbarui menjadi lunas.');
    }
}
