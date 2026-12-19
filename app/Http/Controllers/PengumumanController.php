<?php

namespace App\Http\Controllers;

use App\Models\Pengumuman;
use Illuminate\Http\Request;

class PengumumanController extends Controller
{
    // Fitur 7: Pengumuman & tata tertib
    public function index()
    {
        return view('pengumuman.index', ['data' => Pengumuman::latest()->get()]);
    }

    public function create()
    {
        return view('pengumuman.form', ['item' => new Pengumuman()]);
    }

    private function rules(): array
    {
        return ['judul' => 'required|max:150', 'isi' => 'required|string', 'jenis' => 'required|in:pengumuman,tata_tertib'];
    }

    public function store(Request $request)
    {
        Pengumuman::create($request->validate($this->rules()));
        return redirect()->route('admin.pengumuman.index')->with('ok', 'Berhasil disimpan.');
    }

    public function edit(Pengumuman $pengumuman)
    {
        return view('pengumuman.form', ['item' => $pengumuman]);
    }

    public function update(Request $request, Pengumuman $pengumuman)
    {
        $pengumuman->update($request->validate($this->rules()));
        return redirect()->route('admin.pengumuman.index')->with('ok', 'Berhasil diperbarui.');
    }

    public function destroy(Pengumuman $pengumuman)
    {
        $pengumuman->delete();
        return back()->with('ok', 'Berhasil dihapus.');
    }
}
