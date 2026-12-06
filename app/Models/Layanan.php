<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Layanan extends Model
{
    protected $table = 'layanans';

    protected $fillable = [
        'nama_layanan', 'kategori', 'deskripsi', 'harga', 'durasi', 'gambar',
        'warna', 'varian',
    ];

    // Pilihan warna & varian awal per kategori: [warna, varian]
    public const OPSI_BAWAAN = [
        'Kamera'     => ['Hitam,Silver', 'Body only,Kit lensa'],
        'Lensa'      => ['Hitam,Putih', 'Standar,Dengan filter'],
        'Lighting'   => ['Hitam', 'Flash saja,Dengan stand'],
        'Audio'      => ['Hitam,Putih', 'Mic saja,Dengan windscreen'],
        'Stabilizer' => ['Hitam,Abu-abu', 'Standar,Dengan tripod'],
        'Paket'      => ['Hitam', 'Paket basic,Paket lengkap'],
    ];

    // Nama warna -> kode warna untuk bulatan pilihan
    public const PETA_WARNA = [
        'hitam' => '#111827', 'putih' => '#ffffff', 'silver' => '#c0c4cc',
        'abu-abu' => '#9ca3af', 'abu' => '#9ca3af', 'merah' => '#dc2626',
        'biru' => '#2563eb', 'hijau' => '#16a34a', 'kuning' => '#facc15',
        'pink' => '#f472b6', 'emas' => '#d4a017', 'coklat' => '#92400e',
        'oranye' => '#f97316', 'ungu' => '#7c3aed',
    ];

    public function ulasans(): HasMany
    {
        return $this->hasMany(Ulasan::class);
    }

    // Kode warna dari teks "Nama" atau "Nama:#aabbcc"
    public static function hexWarna(string $teks): string
    {
        if (preg_match('/:(#[0-9a-fA-F]{3,6})$/', $teks, $m)) {
            return $m[1];
        }

        return self::PETA_WARNA[strtolower(trim($teks))] ?? '#9ca3af';
    }

    // Daftar warna layanan ini: [['nama' => 'Hitam', 'hex' => '#111827'], ...]
    public function daftarWarna(): array
    {
        $hasil = [];

        foreach (explode(',', (string) $this->warna) as $w) {
            $w = trim($w);
            if ($w === '') {
                continue;
            }
            $nama = preg_replace('/:#[0-9a-fA-F]{3,6}$/', '', $w);
            $hasil[] = ['nama' => $nama, 'hex' => self::hexWarna($w)];
        }

        return $hasil;
    }

    public function daftarVarian(): array
    {
        return array_values(array_filter(array_map('trim', explode(',', (string) $this->varian))));
    }

    // Semua warna yang dipakai di seluruh layanan (untuk filter): ['Hitam' => '#111827', ...]
    public static function semuaWarna(): array
    {
        $hasil = [];

        foreach (static::query()->pluck('warna') as $baris) {
            foreach (explode(',', (string) $baris) as $w) {
                $w = trim($w);
                if ($w === '') {
                    continue;
                }
                $nama = preg_replace('/:#[0-9a-fA-F]{3,6}$/', '', $w);
                $hasil[$nama] = self::hexWarna($w);
            }
        }

        ksort($hasil);

        return $hasil;
    }
}
