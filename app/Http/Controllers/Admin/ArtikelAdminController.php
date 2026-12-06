<?php

namespace App\Http\Controllers\Admin;

use App\Models\Artikel;
use Illuminate\Http\Request;

class ArtikelAdminController extends BaseAdminController
{
    private function aturan(bool $gambarWajib): array
    {
        return [
            'judul'     => ['required', 'string', 'max:255'],
            'penulis'   => ['required', 'string', 'max:100'],
            'ringkasan' => ['required', 'string', 'max:300'],
            'isi'       => ['required', 'string', 'min:20'],
            'gambar'    => [$gambarWajib ? 'required' : 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }

    private function atribut(): array
    {
        return [
            'judul' => 'Judul', 'penulis' => 'Penulis', 'ringkasan' => 'Ringkasan',
            'isi' => 'Isi artikel', 'gambar' => 'Gambar',
        ];
    }

    public function index(Request $request)
    {
        $cari = $request->query('cari');

        $artikels = Artikel::when($cari, fn ($q) => $q->where('judul', 'like', "%{$cari}%"))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.artikel.index', compact('artikels', 'cari'));
    }

    public function create()
    {
        return view('admin.artikel.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->aturan(true), $this->pesan(), $this->atribut());
        $data['gambar'] = $this->simpanGambar($request, 'gambar', 'artikel');

        Artikel::create($data);

        return redirect()->route('admin.artikel.index')->with('sukses', 'Artikel berhasil ditambahkan.');
    }

    public function edit(Artikel $artikel)
    {
        return view('admin.artikel.edit', compact('artikel'));
    }

    public function update(Request $request, Artikel $artikel)
    {
        $data = $request->validate($this->aturan(false), $this->pesan(), $this->atribut());

        if ($request->hasFile('gambar')) {
            $this->hapusGambar($artikel->gambar);
            $data['gambar'] = $this->simpanGambar($request, 'gambar', 'artikel');
        } else {
            unset($data['gambar']);
        }

        $artikel->update($data);

        return redirect()->route('admin.artikel.index')->with('sukses', 'Artikel berhasil diubah.');
    }

    public function destroy(Artikel $artikel)
    {
        $this->hapusGambar($artikel->gambar);
        $artikel->delete();

        return redirect()->route('admin.artikel.index')->with('sukses', 'Artikel berhasil dihapus.');
    }
}
