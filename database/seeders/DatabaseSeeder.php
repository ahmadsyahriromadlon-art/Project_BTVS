<?php

namespace Database\Seeders;

use App\Models\Kamar;
use App\Models\Penghuni;
use App\Models\Pengumuman;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create(['name' => 'Ibu Sri Sulasmi', 'email' => 'admin@btvs.test', 'password' => 'password123', 'role' => 'admin']);

        foreach (range(1, 8) as $i) {
            Kamar::create([
                'nomor' => 'A' . $i,
                'tipe' => $i <= 4 ? 'Standar' : 'Deluxe',
                'harga' => $i <= 4 ? 650000 : 850000,
                'fasilitas' => $i <= 4 ? 'Kasur, lemari, kamar mandi luar, WiFi' : 'Kasur, lemari, kamar mandi dalam, AC, WiFi',
                'status' => 'kosong',
            ]);
        }
        Kamar::where('nomor', 'A8')->update(['status' => 'perawatan']);

        $u = User::create(['name' => 'Budi Santoso', 'email' => 'budi@btvs.test', 'password' => 'password123', 'role' => 'penghuni']);
        $k = Kamar::where('nomor', 'A1')->first();
        Penghuni::create([
            'user_id' => $u->id, 'kamar_id' => $k->id, 'nama' => 'Budi Santoso',
            'no_hp' => '081234567890', 'no_ktp' => '3404010101000001', 'tanggal_masuk' => now()->subMonths(2),
        ]);
        $k->update(['status' => 'terisi']);

        Pengumuman::create(['judul' => 'Jam Malam', 'isi' => 'Pintu gerbang dikunci pukul 23.00 WIB.', 'jenis' => 'tata_tertib']);
        Pengumuman::create(['judul' => 'Tamu Dilarang Menginap', 'isi' => 'Tamu lawan jenis dilarang masuk kamar.', 'jenis' => 'tata_tertib']);
        Pengumuman::create(['judul' => 'Pembayaran Kos', 'isi' => 'Pembayaran paling lambat tanggal 5 setiap bulan.', 'jenis' => 'pengumuman']);
    }
}
