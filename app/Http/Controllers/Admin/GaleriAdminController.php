<?php

namespace App\Http\Controllers\Admin;

use App\Models\Galeri;
use Illuminate\Http\Request;

class GaleriAdminController extends BaseAdminController
{
    private function aturan(bool $gambarWajib): array
    {
        return [
            'judul'      => ['required', 'string', 'max:150'],
            'keterangan' => ['required', 'string', 'max:300'],
            'gambar'     => [$gambarWajib ? 'required' : 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }

    private function atribut(): array
    {
        return ['judul' => 'Judul', 'keterangan' => 'Keterangan', 'gambar' => 'Gambar'];
    }

    public function index()
    {
        $galeris = Galeri::latest()->paginate(10);
        return view('admin.galeri.index', compact('galeris'));
    }

    public function create()
    {
        return view('admin.galeri.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->aturan(true), $this->pesan(), $this->atribut());
        $data['gambar'] = $this->simpanGambar($request, 'gambar', 'galeri');

        Galeri::create($data);

        return redirect()->route('admin.galeri.index')->with('sukses', 'Foto galeri berhasil ditambahkan.');
    }

    public function edit(Galeri $galeri)
    {
        return view('admin.galeri.edit', compact('galeri'));
    }

    public function update(Request $request, Galeri $galeri)
    {
        $data = $request->validate($this->aturan(false), $this->pesan(), $this->atribut());

        if ($request->hasFile('gambar')) {
            $this->hapusGambar($galeri->gambar);
            $data['gambar'] = $this->simpanGambar($request, 'gambar', 'galeri');
        } else {
            unset($data['gambar']);
        }

        $galeri->update($data);

        return redirect()->route('admin.galeri.index')->with('sukses', 'Foto galeri berhasil diubah.');
    }

    public function destroy(Galeri $galeri)
    {
        $this->hapusGambar($galeri->gambar);
        $galeri->delete();

        return redirect()->route('admin.galeri.index')->with('sukses', 'Foto galeri berhasil dihapus.');
    }
}
