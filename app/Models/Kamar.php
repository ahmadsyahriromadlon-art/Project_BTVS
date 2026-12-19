<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kamar extends Model
{
    protected $table = 'kamar';
    protected $fillable = ['nomor', 'tipe', 'harga', 'fasilitas', 'status'];

    public function penghuni(): HasMany
    {
        return $this->hasMany(Penghuni::class);
    }
}
