<?php

namespace App\Http\Controllers;

use App\Models\Kamar;
use App\Models\PermohonanKamar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class PermohonanKamarController extends Controller
{
    public function index()
    {
        $penghuni = auth()->user()->penghuni;
        abort_if(!$penghuni, 403, 'Profil penghuni belum tersedia.');

        return view('permohonan.index', [
            'penghuni' => $penghuni->load('kamar'),
            'kamar' => Kamar::where('status', 'kosong')->orderBy('nomor')->get(),
            'permohonan' => $penghuni->permohonanKamar()->with('kamar')->latest()->get(),
        ]);
    }

    public function store(Request $request)
    {
        $penghuni = auth()->user()->penghuni;
        abort_if(!$penghuni, 403, 'Profil penghuni belum tersedia.');

        $data = $request->validate([
            'kamar_id' => ['required', 'integer', Rule::exists('kamar', 'id')->where('status', 'kosong')],
            'catatan' => ['nullable', 'string', 'max:2000'],
        ], ['kamar_id.exists' => 'Kamar tersebut tidak tersedia.']);

        if ($penghuni->kamar_id) {
            return back()->with('err', 'Anda sudah memiliki kamar. Hubungi pemilik kos untuk perubahan kamar.');
        }

        if ($penghuni->permohonanKamar()->where('status', 'menunggu')->exists()) {
            return back()->with('err', 'Masih ada permohonan kamar yang menunggu keputusan.');
        }

        DB::transaction(function () use ($data, $penghuni) {
            $penghuni = $penghuni->newQuery()->whereKey($penghuni->id)->lockForUpdate()->firstOrFail();
            abort_if($penghuni->kamar_id, 422, 'Anda sudah memiliki kamar.');
            abort_if($penghuni->permohonanKamar()->where('status', 'menunggu')->exists(), 422, 'Permohonan Anda masih menunggu keputusan.');

            $kamar = Kamar::whereKey($data['kamar_id'])->lockForUpdate()->firstOrFail();
            abort_if($kamar->status !== 'kosong', 422, 'Kamar tersebut baru saja dipesan. Silakan pilih kamar lain.');

            $penghuni->permohonanKamar()->create([
                'kamar_id' => $kamar->id,
                'catatan' => $data['catatan'] ?? null,
            ]);
        });

        return redirect()->route('permohonan.index')->with('ok', 'Permohonan kamar dikirim. Tunggu persetujuan pemilik kos.');
    }

    public function adminIndex()
    {
        return view('permohonan.admin', [
            'permohonan' => PermohonanKamar::with(['penghuni.user', 'kamar'])->latest()->get(),
        ]);
    }

    public function adminUpdate(Request $request, PermohonanKamar $permohonanKamar)
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(['diterima', 'ditolak'])],
            'tanggapan' => ['nullable', 'string', 'max:2000'],
        ]);

        DB::transaction(function () use ($data, $permohonanKamar) {
            $permohonan = PermohonanKamar::whereKey($permohonanKamar->id)->lockForUpdate()->firstOrFail();
            abort_if($permohonan->status !== 'menunggu', 422, 'Permohonan ini sudah diproses.');

            if ($data['status'] === 'diterima') {
                $kamar = Kamar::whereKey($permohonan->kamar_id)->lockForUpdate()->firstOrFail();
                $penghuni = $permohonan->penghuni()->lockForUpdate()->firstOrFail();
                abort_if($kamar->status !== 'kosong' || $penghuni->kamar_id, 422, 'Kamar atau penghuni tidak lagi tersedia.');

                $kamar->update(['status' => 'terisi']);
                $penghuni->update(['kamar_id' => $kamar->id, 'tanggal_masuk' => now()->toDateString()]);
            }

            $permohonan->update($data);

            if ($data['status'] === 'diterima') {
                PermohonanKamar::where('status', 'menunggu')
                    ->where('id', '!=', $permohonan->id)
                    ->where(function ($query) use ($permohonan) {
                        $query->where('kamar_id', $permohonan->kamar_id)
                            ->orWhere('penghuni_id', $permohonan->penghuni_id);
                    })
                    ->update([
                        'status' => 'ditolak',
                        'tanggapan' => 'Kamar atau penghuni sudah dialokasikan melalui permohonan lain.',
                    ]);
            }
        });

        return back()->with('ok', 'Keputusan permohonan disimpan.');
    }
}
