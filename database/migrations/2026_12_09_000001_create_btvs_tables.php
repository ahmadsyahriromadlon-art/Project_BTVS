<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $t) {
            $t->enum('role', ['admin', 'penghuni'])->default('penghuni')->after('password');
        });

        Schema::create('kamar', function (Blueprint $t) {
            $t->id();
            $t->string('nomor', 20)->unique();
            $t->string('tipe', 50)->default('Standar');
            $t->unsignedInteger('harga');
            $t->text('fasilitas')->nullable();
            $t->enum('status', ['kosong', 'terisi', 'perawatan'])->default('kosong');
            $t->timestamps();
        });

        Schema::create('penghuni', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $t->foreignId('kamar_id')->nullable()->constrained('kamar')->nullOnDelete();
            $t->string('nama', 100);
            $t->string('no_hp', 20);
            $t->string('no_ktp', 20);
            $t->string('foto_ktp')->nullable();
            $t->date('tanggal_masuk');
            $t->timestamps();
        });

        Schema::create('keluhan', function (Blueprint $t) {
            $t->id();
            $t->foreignId('penghuni_id')->constrained('penghuni')->cascadeOnDelete();
            $t->string('judul', 150);
            $t->text('deskripsi');
            $t->enum('status', ['baru', 'diproses', 'selesai'])->default('baru');
            $t->text('tanggapan')->nullable();
            $t->timestamps();
        });

        Schema::create('pengumuman', function (Blueprint $t) {
            $t->id();
            $t->string('judul', 150);
            $t->text('isi');
            $t->enum('jenis', ['pengumuman', 'tata_tertib'])->default('pengumuman');
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengumuman');
        Schema::dropIfExists('keluhan');
        Schema::dropIfExists('penghuni');
        Schema::dropIfExists('kamar');
        Schema::table('users', fn (Blueprint $t) => $t->dropColumn('role'));
    }
};
