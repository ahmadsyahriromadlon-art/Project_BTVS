<?php

namespace App\Http\Controllers;

use App\Models\Kamar;
use Illuminate\Http\Request;

class KamarController extends Controller
{
    // Fitur 3: CRUD kamar + status ketersediaan
    public function index()
    {
        return view('kamar.index', ['kamar' => Kamar::orderBy('nomor')->get()]);
    }

    public function create()
    {
        return view('kamar.form', ['kamar' => new Kamar()]);
    }

    private function rules(?Kamar $kamar = null): array
    {
        return [
            'nomor' => 'required|max:20|unique:kamar,nomor' . ($kamar ? ',' . $kamar->id : ''),
            'tipe' => 'required|max:50',
            'harga' => 'required|integer|min:0',
            'fasilitas' => 'nullable|string',
            'status' => 'required|in:kosong,terisi,perawatan',
        ];
    }

    public function store(Request $request)
    {
        Kamar::create($request->validate($this->rules()));
        return redirect()->route('admin.kamar.index')->with('ok', 'Kamar berhasil ditambahkan.');
    }

    public function edit(Kamar $kamar)
    {
        return view('kamar.form', compact('kamar'));
    }

    public function update(Request $request, Kamar $kamar)
    {
        $kamar->update($request->validate($this->rules($kamar)));
        return redirect()->route('admin.kamar.index')->with('ok', 'Kamar berhasil diperbarui.');
    }

    public function destroy(Kamar $kamar)
    {
        if ($kamar->penghuni()->exists()) {
            return back()->with('err', 'Kamar masih memiliki penghuni, tidak bisa dihapus.');
        }
        $kamar->delete();
        return back()->with('ok', 'Kamar berhasil dihapus.');
    }
}
