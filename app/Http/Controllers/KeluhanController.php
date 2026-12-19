<?php

namespace App\Http\Controllers;

use App\Models\Keluhan;
use Illuminate\Http\Request;

class KeluhanController extends Controller
{
    // Fitur 6 (sisi penghuni): ajukan keluhan + riwayat
    public function index()
    {
        $penghuni = auth()->user()->penghuni;
        abort_if(!$penghuni, 403, 'Akun Anda belum terhubung dengan data penghuni.');
        return view('keluhan.penghuni', ['keluhan' => $penghuni->keluhan()->latest()->get()]);
    }

    public function create()
    {
        return view('keluhan.create');
    }

    public function store(Request $request)
    {
        $penghuni = auth()->user()->penghuni;
        abort_if(!$penghuni, 403);
        $data = $request->validate([
            'judul' => 'required|max:150',
            'deskripsi' => 'required|string',
        ]);
        $penghuni->keluhan()->create($data);
        return redirect()->route('keluhan.index')->with('ok', 'Keluhan berhasil dikirim.');
    }

    // Fitur 6 (sisi pemilik): pantau & ubah status keluhan
    public function adminIndex(Request $request)
    {
        $keluhan = Keluhan::with('penghuni.kamar')
            ->when($request->status, fn ($q, $s) => $q->where('status', $s))
            ->latest()->get();
        return view('keluhan.admin', compact('keluhan'));
    }

    public function adminUpdate(Request $request, Keluhan $keluhan)
    {
        $keluhan->update($request->validate([
            'status' => 'required|in:baru,diproses,selesai',
            'tanggapan' => 'nullable|string',
        ]));
        return back()->with('ok', 'Status keluhan diperbarui.');
    }
}
