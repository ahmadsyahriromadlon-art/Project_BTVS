<?php

namespace App\Http\Controllers;

use App\Models\Kamar;
use App\Models\Penghuni;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class PenghuniController extends Controller
{
    // Fitur 5: Data penghuni + identitas (KTP) terpusat
    public function index()
    {
        return view('penghuni.index', ['penghuni' => Penghuni::with(['kamar', 'user'])->latest()->get()]);
    }

    private function kamarTersedia(?Penghuni $p = null)
    {
        return Kamar::where('status', 'kosong')
            ->when($p?->kamar_id, fn ($q, $id) => $q->orWhere('id', $id))
            ->orderBy('nomor')->get();
    }

    public function create()
    {
        return view('penghuni.form', ['penghuni' => new Penghuni(), 'kamar' => $this->kamarTersedia()]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama' => 'required|max:100',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6',
            'no_hp' => 'required|max:20',
            'no_ktp' => 'required|max:20',
            'foto_ktp' => 'nullable|image|max:2048',
            'kamar_id' => 'required|exists:kamar,id',
            'tanggal_masuk' => 'required|date',
        ]);

        DB::transaction(function () use ($data, $request) {
            $user = User::create([
                'name' => $data['nama'], 'email' => $data['email'],
                'password' => $data['password'], 'role' => 'penghuni',
            ]);
            $foto = $request->file('foto_ktp')?->store('ktp', 'public');
            Penghuni::create([
                'user_id' => $user->id, 'kamar_id' => $data['kamar_id'],
                'nama' => $data['nama'], 'no_hp' => $data['no_hp'], 'no_ktp' => $data['no_ktp'],
                'foto_ktp' => $foto, 'tanggal_masuk' => $data['tanggal_masuk'],
            ]);
            Kamar::whereKey($data['kamar_id'])->update(['status' => 'terisi']);
        });

        return redirect()->route('admin.penghuni.index')->with('ok', 'Penghuni berhasil ditambahkan.');
    }

    public function edit(Penghuni $penghuni)
    {
        return view('penghuni.form', ['penghuni' => $penghuni, 'kamar' => $this->kamarTersedia($penghuni)]);
    }

    public function update(Request $request, Penghuni $penghuni)
    {
        $data = $request->validate([
            'nama' => 'required|max:100',
            'no_hp' => 'required|max:20',
            'no_ktp' => 'required|max:20',
            'foto_ktp' => 'nullable|image|max:2048',
            'kamar_id' => 'required|exists:kamar,id',
            'tanggal_masuk' => 'required|date',
        ]);

        DB::transaction(function () use ($data, $request, $penghuni) {
            if ($request->hasFile('foto_ktp')) {
                if ($penghuni->foto_ktp) Storage::disk('public')->delete($penghuni->foto_ktp);
                $data['foto_ktp'] = $request->file('foto_ktp')->store('ktp', 'public');
            }
            if ($penghuni->kamar_id != $data['kamar_id']) {
                Kamar::whereKey($penghuni->kamar_id)->update(['status' => 'kosong']);
                Kamar::whereKey($data['kamar_id'])->update(['status' => 'terisi']);
            }
            $penghuni->update($data);
            $penghuni->user->update(['name' => $data['nama']]);
        });

        return redirect()->route('admin.penghuni.index')->with('ok', 'Data penghuni diperbarui.');
    }

    public function destroy(Penghuni $penghuni)
    {
        DB::transaction(function () use ($penghuni) {
            Kamar::whereKey($penghuni->kamar_id)->update(['status' => 'kosong']);
            if ($penghuni->foto_ktp) Storage::disk('public')->delete($penghuni->foto_ktp);
            $penghuni->user->delete(); // penghuni ikut terhapus (cascade)
        });
        return back()->with('ok', 'Penghuni dihapus dan kamar menjadi kosong.');
    }
}
