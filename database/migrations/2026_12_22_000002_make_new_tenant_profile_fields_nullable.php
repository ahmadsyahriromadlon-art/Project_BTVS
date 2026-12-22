<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public $withinTransaction = false;

    public function up(): void
    {
        if (DB::connection()->getDriverName() === 'sqlite') {
            $this->rebuildSqliteTenantTable(true);

            return;
        }

        Schema::table('penghuni', function (Blueprint $table) {
            $table->string('no_ktp', 20)->nullable()->change();
            $table->date('tanggal_masuk')->nullable()->change();
        });
    }

    public function down(): void
    {
        if (DB::connection()->getDriverName() === 'sqlite') {
            $this->rebuildSqliteTenantTable(false);

            return;
        }

        Schema::table('penghuni', function (Blueprint $table) {
            $table->string('no_ktp', 20)->nullable(false)->change();
            $table->date('tanggal_masuk')->nullable(false)->change();
        });
    }

    private function rebuildSqliteTenantTable(bool $nullable): void
    {
        $ktpNullability = $nullable ? 'NULL' : 'NOT NULL';
        $moveInNullability = $nullable ? 'NULL' : 'NOT NULL';
        $ktpValue = $nullable ? 'no_ktp' : "COALESCE(no_ktp, '')";
        $moveInValue = $nullable ? 'tanggal_masuk' : "COALESCE(tanggal_masuk, date('now'))";

        DB::statement('PRAGMA foreign_keys = OFF');

        try {
            DB::statement("CREATE TABLE penghuni_new (
                id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL,
                user_id INTEGER NOT NULL,
                kamar_id INTEGER NULL,
                nama VARCHAR(100) NOT NULL,
                no_hp VARCHAR(20) NOT NULL,
                no_ktp VARCHAR(20) {$ktpNullability},
                foto_ktp VARCHAR(255) NULL,
                tanggal_masuk DATE {$moveInNullability},
                created_at DATETIME NULL,
                updated_at DATETIME NULL,
                FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
                FOREIGN KEY (kamar_id) REFERENCES kamar(id) ON DELETE SET NULL
            )");

            DB::statement("INSERT INTO penghuni_new (id, user_id, kamar_id, nama, no_hp, no_ktp, foto_ktp, tanggal_masuk, created_at, updated_at)
                SELECT id, user_id, kamar_id, nama, no_hp, {$ktpValue}, foto_ktp, {$moveInValue}, created_at, updated_at
                FROM penghuni");

            DB::statement('DROP TABLE penghuni');
            DB::statement('ALTER TABLE penghuni_new RENAME TO penghuni');
        } finally {
            DB::statement('PRAGMA foreign_keys = ON');
        }
    }
};
