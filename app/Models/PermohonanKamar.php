<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PermohonanKamar extends Model
{
    protected $table = 'permohonan_kamar';

    protected $fillable = ['penghuni_id', 'kamar_id', 'status', 'catatan', 'tanggapan'];

    public function penghuni(): BelongsTo
    {
        return $this->belongsTo(Penghuni::class);
    }

    public function kamar(): BelongsTo
    {
        return $this->belongsTo(Kamar::class);
    }
}
