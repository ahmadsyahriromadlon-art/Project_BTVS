<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Penghuni extends Model
{
    protected $table = 'penghuni';
    protected $fillable = ['user_id', 'kamar_id', 'nama', 'no_hp', 'no_ktp', 'foto_ktp', 'tanggal_masuk'];
    protected $casts = ['tanggal_masuk' => 'date'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function kamar(): BelongsTo
    {
        return $this->belongsTo(Kamar::class);
    }

    public function keluhan(): HasMany
    {
        return $this->hasMany(Keluhan::class);
    }
}
