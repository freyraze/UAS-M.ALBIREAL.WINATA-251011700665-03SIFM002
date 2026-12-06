<?php

namespace Database\Seeders;

use App\Models\Artikel;
use Illuminate\Database\Seeder;

class ArtikelSeeder extends Seeder
{
    public function run(): void
    {
        if (Artikel::count() > 0) {
            return;
        }

        $data = [
            ['Tips Memilih Kamera untuk Pemula', 'Tim Rental Kamera', 'Bingung memilih antara DSLR dan mirrorless? Ini panduan singkat untuk pemula.', 'Kamera DSLR cocok bagi yang ingin ergonomi klasik dan baterai awet, sedangkan mirrorless lebih ringkas dan unggul untuk video. Tentukan dulu kebutuhan: foto produk, event, atau konten harian, lalu sesuaikan dengan anggaran sewa Anda.', 'layanan1'],
            ['Kapan Perlu Menyewa Lensa Telephoto?', 'Tim Rental Kamera', 'Lensa tele membuat objek jauh terasa dekat. Kenali situasi yang paling membutuhkannya.', 'Lensa telephoto sangat berguna untuk wisuda, konser, dan olahraga karena Anda tidak perlu mendekat ke objek. Sewa saja saat dibutuhkan agar lebih hemat dibanding membeli.', 'layanan5'],
            ['Cara Membuat Video Stabil dengan Gimbal', 'Tim Rental Kamera', 'Video goyang bikin penonton tidak nyaman. Gimbal adalah solusi paling praktis.', 'Gimbal menjaga kamera tetap stabil saat Anda berjalan atau bergerak. Pastikan kamera sudah diseimbangkan sebelum merekam dan gunakan langkah kaki yang pelan.', 'layanan9'],
            ['Pentingnya Audio Jernih untuk Vlog', 'Tim Rental Kamera', 'Penonton lebih toleran pada gambar biasa daripada suara yang buruk.', 'Mic clip-on murah untuk disewa dan membuat suara wawancara atau vlog jauh lebih jernih. Letakkan mic sekitar 15 cm dari mulut dan hindari ruangan yang bergema.', 'layanan8'],
            ['Paket Sewa Produksi: Apa Saja Isinya?', 'Tim Rental Kamera', 'Satu paket lengkap untuk sekali produksi tanpa repot mencari alat satu per satu.', 'Paket sewa produksi berisi kamera, lensa, lighting, dan audio. Cocok untuk company profile, iklan produk, atau film pendek dengan jadwal shooting yang padat.', 'layanan11'],
        ];

        foreach ($data as [$judul, $penulis, $ringkasan, $isi, $gambar]) {
            Artikel::create([
                'judul'     => $judul,
                'penulis'   => $penulis,
                'ringkasan' => $ringkasan,
                'isi'       => $isi,
                'gambar'    => "images/$gambar.jpg",
            ]);
        }
    }
}
