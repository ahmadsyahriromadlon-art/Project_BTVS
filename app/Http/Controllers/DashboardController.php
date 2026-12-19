<?php

namespace App\Http\Controllers;

use App\Models\Keluhan;
use App\Models\Kamar;
use App\Models\Penghuni;
use App\Models\Pengumuman;

class DashboardController extends Controller
{
    // Fitur 2: Dashboard (pemilik & penghuni)
    public function index()
    {
        $user = auth()->user();

        if ($user->isAdmin()) {
            return view('dashboard-admin', [
                'total' => Kamar::count(),
                'kosong' => Kamar::where('status', 'kosong')->count(),
                'terisi' => Kamar::where('status', 'terisi')->count(),
                'perawatan' => Kamar::where('status', 'perawatan')->count(),
                'penghuni' => Penghuni::count(),
                'keluhanBaru' => Keluhan::where('status', 'baru')->count(),
                'keluhanTerbaru' => Keluhan::with('penghuni.kamar')->latest()->take(5)->get(),
            ]);
        }

        $penghuni = $user->penghuni?->load('kamar');
        return view('dashboard-penghuni', [
            'penghuni' => $penghuni,
            'keluhan' => $penghuni ? $penghuni->keluhan()->latest()->take(5)->get() : collect(),
            'pengumuman' => Pengumuman::latest()->take(5)->get(),
        ]);
    }
}
