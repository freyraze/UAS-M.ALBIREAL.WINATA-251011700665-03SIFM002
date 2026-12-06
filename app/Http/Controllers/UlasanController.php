<?php

namespace App\Http\Controllers;

use App\Models\Layanan;
use Illuminate\Http\Request;

// Pengunjung memberi rating dan ulasan pada layanan
class UlasanController extends Controller
{
    public function store(Request $request, Layanan $layanan)
    {
        $data = $request->validate([
            'nama'     => ['required', 'string', 'max:60'],
            'rating'   => ['required', 'integer', 'between:1,5'],
            'komentar' => ['required', 'string', 'min:5', 'max:500'],
        ], [
            'nama.required'     => 'Nama wajib diisi.',
            'nama.max'          => 'Nama maksimal 60 karakter.',
            'rating.required'   => 'Pilih rating bintang 1 sampai 5.',
            'rating.integer'    => 'Rating tidak valid.',
            'rating.between'    => 'Rating harus 1 sampai 5.',
            'komentar.required' => 'Ulasan wajib diisi.',
            'komentar.min'      => 'Ulasan minimal 5 karakter.',
            'komentar.max'      => 'Ulasan maksimal 500 karakter.',
        ]);

        $layanan->ulasans()->create($data);

        return redirect()->to(route('layanan.show', $layanan->id) . '#ulasan')
            ->with('sukses', 'Terima kasih, ulasan Anda sudah dikirim.');
    }
}
