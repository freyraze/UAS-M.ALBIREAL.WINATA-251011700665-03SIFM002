<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Profil extends Model
{
    protected $table = 'profils';

    protected $fillable = [
        'nama_perusahaan', 'tagline', 'deskripsi', 'visi', 'misi',
        'alamat', 'telepon', 'email',
    ];

    // Profil perusahaan hanya satu baris data
    public static function utama(): self
    {
        return static::first() ?? new static([
            'nama_perusahaan' => 'Rental Kamera',
        ]);
    }
}
