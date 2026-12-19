<?php

namespace App\Http\Controllers;

use App\Models\Kamar;
use App\Models\Pengumuman;
use Illuminate\Http\Request;

class PublicController extends Controller
{
    // Fitur 4: Informasi ketersediaan kamar untuk calon penghuni
    public function index(Request $request)
    {
        $kamar = Kamar::query()
            ->when($request->status, fn ($q, $s) => $q->where('status', $s))
            ->orderBy('nomor')->get();

        return view('home', [
            'kamar' => $kamar,
            'jumlahKosong' => Kamar::where('status', 'kosong')->count(),
            'tataTertib' => Pengumuman::where('jenis', 'tata_tertib')->latest()->get(),
            'pengumuman' => Pengumuman::where('jenis', 'pengumuman')->latest()->take(3)->get(),
        ]);
    }
}
