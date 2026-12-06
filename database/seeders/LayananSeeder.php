<?php

namespace Database\Seeders;

use App\Models\Layanan;
use Illuminate\Database\Seeder;

class LayananSeeder extends Seeder
{
    public function run(): void
    {
        // Jangan isi ulang jika data layanan sudah ada
        if (Layanan::count() > 0) {
            return;
        }

        // Harga hanya contoh, silakan sesuaikan
        $data = [
            ['Sewa Kamera DSLR', 'Kamera', 'Sewa kamera DSLR untuk foto event, produk, dan keperluan harian.', 150000, 'per hari', 'layanan1'],
            ['Sewa Kamera Mirrorless', 'Kamera', 'Kamera mirrorless ringkas dengan kualitas foto dan video tinggi.', 200000, 'per hari', 'layanan2'],
            ['Sewa Action Cam', 'Kamera', 'Action cam tahan guncangan untuk travel, olahraga, dan vlog.', 75000, 'per hari', 'layanan3'],
            ['Sewa Lensa Wide', 'Lensa', 'Lensa sudut lebar untuk lanskap, interior, dan foto grup.', 100000, 'per hari', 'layanan4'],
            ['Sewa Lensa Telephoto', 'Lensa', 'Lensa tele untuk objek jauh seperti wisuda, konser, dan olahraga.', 125000, 'per hari', 'layanan5'],
            ['Sewa Lensa Macro', 'Lensa', 'Lensa macro untuk foto detail produk dan objek kecil.', 100000, 'per hari', 'layanan6'],
            ['Sewa Lighting (Flash External)', 'Lighting', 'Flash eksternal untuk menambah pencahayaan saat foto.', 50000, 'per hari', 'layanan7'],
            ['Sewa Audio (Mic Clip-on)', 'Audio', 'Mic clip-on untuk rekaman suara jernih saat wawancara dan vlog.', 50000, 'per hari', 'layanan8'],
            ['Sewa Gimbal & Stabilizer', 'Stabilizer', 'Gimbal agar hasil video stabil dan halus saat bergerak.', 100000, 'per hari', 'layanan9'],
            ['Sewa iPhone', 'Kamera', 'iPhone untuk foto dan video praktis dengan kualitas bagus.', 150000, 'per hari', 'layanan10'],
            ['Paket Sewa Produksi', 'Paket', 'Paket lengkap kamera, lensa, lighting, dan audio untuk satu produksi.', 500000, 'per hari', 'layanan11'],
        ];

        foreach ($data as [$nama, $kategori, $deskripsi, $harga, $durasi, $gambar]) {
            $opsi = Layanan::OPSI_BAWAAN[$kategori] ?? [null, null];

            Layanan::create([
                'nama_layanan' => $nama,
                'kategori'     => $kategori,
                'deskripsi'    => $deskripsi,
                'harga'        => $harga,
                'durasi'       => $durasi,
                'gambar'       => "images/$gambar.jpg",
                'warna'        => $opsi[0],
                'varian'       => $opsi[1],
            ]);
        }
    }
}
