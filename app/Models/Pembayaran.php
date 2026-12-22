<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pembayaran extends Model
{
    protected $table = 'pembayaran';

    protected $fillable = ['penghuni_id', 'bulan', 'tahun', 'jumlah', 'jatuh_tempo', 'dibayar_pada', 'status'];

    protected function casts(): array
    {
        return ['jatuh_tempo' => 'date', 'dibayar_pada' => 'datetime'];
    }

    public function penghuni(): BelongsTo
    {
        return $this->belongsTo(Penghuni::class);
    }

    public function namaBulan(): string
    {
        return [1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'][$this->bulan] ?? '-';
    }
}
