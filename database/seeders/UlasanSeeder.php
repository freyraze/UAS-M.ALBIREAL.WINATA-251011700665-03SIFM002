<?php

namespace Database\Seeders;

use App\Models\Layanan;
use App\Models\Ulasan;
use Illuminate\Database\Seeder;

class UlasanSeeder extends Seeder
{
    public function run(): void
    {
        if (Ulasan::count() > 0) {
            return;
        }

        $data = [
            ['Rina', 5, 'Alatnya bersih dan berfungsi baik, hasil fotonya tajam.'],
            ['Budi', 4, 'Proses sewa cepat, hanya perlu menunggu sebentar saat pengambilan.'],
            ['Sari', 5, 'Sangat membantu untuk shooting produk saya. Pasti sewa lagi.'],
            ['Dimas', 4, 'Harga sewa sesuai dan alatnya terawat.'],
        ];

        foreach (Layanan::orderBy('id')->take(6)->get() as $i => $layanan) {
            // Dua ulasan contoh untuk tiap layanan, bergantian
            foreach ([$data[$i % 4], $data[($i + 1) % 4]] as [$nama, $rating, $komentar]) {
                Ulasan::create([
                    'layanan_id' => $layanan->id,
                    'nama'       => $nama,
                    'rating'     => $rating,
                    'komentar'   => $komentar,
                ]);
            }
        }
    }
}
