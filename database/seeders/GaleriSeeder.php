<?php

namespace Database\Seeders;

use App\Models\Galeri;
use Illuminate\Database\Seeder;

class GaleriSeeder extends Seeder
{
    public function run(): void
    {
        if (Galeri::count() > 0) {
            return;
        }

        $data = [
            ['Kamera DSLR', 'Koleksi kamera DSLR siap sewa.', 'layanan1'],
            ['Kamera Mirrorless', 'Mirrorless ringkas untuk foto dan video.', 'layanan2'],
            ['Action Cam', 'Action cam untuk travel dan olahraga.', 'layanan3'],
            ['Lensa Wide', 'Lensa sudut lebar untuk lanskap dan interior.', 'layanan4'],
            ['Gimbal', 'Gimbal untuk video yang stabil.', 'layanan9'],
            ['Paket Produksi', 'Paket lengkap untuk satu produksi.', 'layanan11'],
        ];

        foreach ($data as [$judul, $keterangan, $gambar]) {
            Galeri::create([
                'judul'      => $judul,
                'keterangan' => $keterangan,
                'gambar'     => "images/$gambar.jpg",
            ]);
        }
    }
}
