<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

abstract class BaseAdminController extends Controller
{
    // Pesan validasi berbahasa Indonesia untuk semua form admin
    protected function pesan(): array
    {
        return [
            'required' => ':attribute wajib diisi.',
            'string'   => ':attribute harus berupa teks.',
            'max'      => ':attribute melebihi batas maksimum (:max).',
            'min'      => ':attribute kurang dari batas minimum (:min).',
            'integer'  => ':attribute harus berupa angka bulat.',
            'email'    => 'Format :attribute tidak valid.',
            'image'    => ':attribute harus berupa gambar.',
            'mimes'    => ':attribute harus berformat :values.',
        ];
    }

    // Simpan file gambar ke public/uploads/{folder}, kembalikan path relatifnya
    protected function simpanGambar(Request $request, string $field, string $folder): ?string
    {
        if (! $request->hasFile($field)) {
            return null;
        }

        $file = $request->file($field);
        $nama = $file->hashName();
        $file->move(public_path('uploads/' . $folder), $nama);

        return 'uploads/' . $folder . '/' . $nama;
    }

    // Hapus gambar lama, hanya untuk file hasil upload (gambar bawaan seeder tidak disentuh)
    protected function hapusGambar(?string $path): void
    {
        if ($path && str_starts_with($path, 'uploads/') && file_exists(public_path($path))) {
            @unlink(public_path($path));
        }
    }
}
