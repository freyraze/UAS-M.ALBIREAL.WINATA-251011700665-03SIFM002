<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Ulasan extends Model
{
    protected $table = 'ulasans';

    protected $fillable = ['layanan_id', 'nama', 'rating', 'komentar'];

    public function layanan(): BelongsTo
    {
        return $this->belongsTo(Layanan::class);
    }
}
