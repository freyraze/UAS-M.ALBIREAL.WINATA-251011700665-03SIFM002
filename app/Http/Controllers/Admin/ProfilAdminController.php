<?php

namespace App\Http\Controllers\Admin;

use App\Models\Profil;
use Illuminate\Http\Request;

class ProfilAdminController extends BaseAdminController
{
    public function edit()
    {
        $profil = Profil::utama();
        return view('admin.profil.edit', compact('profil'));
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'nama_perusahaan' => ['required', 'string', 'max:150'],
            'tagline'         => ['required', 'string', 'max:200'],
            'deskripsi'       => ['required', 'string', 'min:20'],
            'visi'            => ['required', 'string', 'max:500'],
            'misi'            => ['required', 'string', 'max:1000'],
            'alamat'          => ['required', 'string', 'max:255'],
            'telepon'         => ['required', 'string', 'max:30'],
            'email'           => ['required', 'email', 'max:150'],
        ], $this->pesan(), [
            'nama_perusahaan' => 'Nama perusahaan',
            'tagline'         => 'Tagline',
            'deskripsi'       => 'Deskripsi',
            'visi'            => 'Visi',
            'misi'            => 'Misi',
            'alamat'          => 'Alamat',
            'telepon'         => 'Telepon',
            'email'           => 'Email',
        ]);

        $profil = Profil::first();

        if ($profil) {
            $profil->update($data);
        } else {
            Profil::create($data);
        }

        return redirect()->route('admin.profil.edit')->with('sukses', 'Profil perusahaan berhasil disimpan.');
    }
}
