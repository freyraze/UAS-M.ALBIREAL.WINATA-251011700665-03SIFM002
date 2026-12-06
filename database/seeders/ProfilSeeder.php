<?php

namespace Database\Seeders;

use App\Models\Profil;
use Illuminate\Database\Seeder;

class ProfilSeeder extends Seeder
{
    public function run(): void
    {
        if (Profil::count() > 0) {
            return;
        }

        Profil::create([
            'nama_perusahaan' => 'Rental Kamera',
            'tagline'         => 'Alat foto lengkap untuk shooting besok pagi.',
            'deskripsi'       => 'Rental Kamera menyewakan kamera dan perlengkapan fotografi serta videografi. Kami melayani kreator konten, fotografer, dan videografer, dari produksi kecil sampai besar. Pilihan kami mencakup kamera DSLR, mirrorless, dan sinema, lalu lensa, tripod, lighting, gimbal, serta audio recorder.',
            'visi'            => 'Menjadi tempat sewa perlengkapan foto dan video yang paling dipercaya kreator di Yogyakarta.',
            'misi'            => 'Menyediakan alat berkualitas dan terawat, harga sewa transparan, serta pelayanan cepat untuk setiap kebutuhan produksi.',
            'alamat'          => 'Jl. Godean Km. 6 Ngabean, Nogotirto, Gamping, Sleman, Yogyakarta 55292',
            'telepon'         => '0858-9497-6193',
            'email'           => 'halo@rentalkamera.test',
        ]);
    }
}
