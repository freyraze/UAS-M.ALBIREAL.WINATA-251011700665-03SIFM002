<?php

namespace App\Http\Controllers\Admin;

use App\Models\Layanan;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class LayananAdminController extends BaseAdminController
{
    private function aturan(bool $gambarWajib): array
    {
        return [
            'nama_layanan' => ['required', 'string', 'max:255'],
            'kategori'     => ['required', 'string', 'max:100'],
            'deskripsi'    => ['required', 'string', 'min:10'],
            'harga'        => ['required', 'integer', 'min:0'],
            'durasi'       => ['required', 'string', 'max:50'],
            'warna'        => ['nullable', 'string', 'max:255'],
            'varian'       => ['nullable', 'string', 'max:255'],
            'gambar'       => [$gambarWajib ? 'required' : 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }

    private function atribut(): array
    {
        return [
            'nama_layanan' => 'Nama layanan',
            'kategori'     => 'Kategori',
            'deskripsi'    => 'Deskripsi',
            'harga'        => 'Harga',
            'durasi'       => 'Durasi',
            'warna'        => 'Pilihan warna',
            'varian'       => 'Pilihan varian',
            'gambar'       => 'Gambar',
        ];
    }

    public function index(Request $request)
    {
        $cari = $request->query('cari');

        $layanans = Layanan::when($cari, function ($q) use ($cari) {
                $q->where('nama_layanan', 'like', "%{$cari}%")
                  ->orWhere('kategori', 'like', "%{$cari}%");
            })
            ->orderBy('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.layanan.index', compact('layanans', 'cari'));
    }

    public function create()
    {
        return view('admin.layanan.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->aturan(true), $this->pesan(), $this->atribut());
        $data['gambar'] = $this->simpanGambar($request, 'gambar', 'layanan');

        Layanan::create($data);

        return redirect()->route('admin.layanan.index')->with('sukses', 'Layanan berhasil ditambahkan.');
    }

    public function edit(Layanan $layanan)
    {
        return view('admin.layanan.edit', compact('layanan'));
    }

    public function update(Request $request, Layanan $layanan)
    {
        $data = $request->validate($this->aturan(false), $this->pesan(), $this->atribut());

        if ($request->hasFile('gambar')) {
            $this->hapusGambar($layanan->gambar);
            $data['gambar'] = $this->simpanGambar($request, 'gambar', 'layanan');
        } else {
            unset($data['gambar']);
        }

        $layanan->update($data);

        return redirect()->route('admin.layanan.index')->with('sukses', 'Layanan berhasil diubah.');
    }

    public function destroy(Layanan $layanan)
    {
        $this->hapusGambar($layanan->gambar);
        $layanan->delete();

        return redirect()->route('admin.layanan.index')->with('sukses', 'Layanan berhasil dihapus.');
    }

    // Report PDF dari data layanan (DomPDF), lengkap dengan foto
    public function laporan()
    {
        $layanans = Layanan::orderBy('kategori')->orderBy('nama_layanan')->get();

        foreach ($layanans as $l) {
            $l->foto_pdf = $this->fotoUntukPdf($l->gambar);
        }

        $pdf = Pdf::loadView('admin.layanan.laporan', [
            'layanans' => $layanans,
            'tanggal'  => now()->format('d-m-Y H:i'),
        ])->setPaper('a4', 'portrait');

        return $pdf->stream('laporan-layanan.pdf');
    }

    // Ubah foto jadi data URI kecil agar pasti tampil di PDF dan ukuran file tetap ringan
    private function fotoUntukPdf(?string $path): ?string
    {
        $file = $path ? public_path($path) : null;

        if (! $file || ! is_file($file)) {
            return null;
        }

        if (extension_loaded('gd')) {
            $info = @getimagesize($file);
            $asal = match ($info[2] ?? null) {
                IMAGETYPE_JPEG => @imagecreatefromjpeg($file),
                IMAGETYPE_PNG  => @imagecreatefrompng($file),
                IMAGETYPE_WEBP => function_exists('imagecreatefromwebp') ? @imagecreatefromwebp($file) : false,
                default        => false,
            };

            if ($asal) {
                $lebar  = imagesx($asal);
                $tinggi = imagesy($asal);
                $baru   = 240;
                $tBaru  = max(1, (int) round($tinggi * $baru / $lebar));

                $kecil = imagecreatetruecolor($baru, $tBaru);
                imagefill($kecil, 0, 0, imagecolorallocate($kecil, 255, 255, 255));
                imagecopyresampled($kecil, $asal, 0, 0, 0, 0, $baru, $tBaru, $lebar, $tinggi);

                ob_start();
                imagejpeg($kecil, null, 80);
                $isi = ob_get_clean();

                imagedestroy($asal);
                imagedestroy($kecil);

                return 'data:image/jpeg;base64,' . base64_encode($isi);
            }
        }

        // Cadangan: pakai file asli jika GD tidak tersedia
        $mime = strtolower(pathinfo($file, PATHINFO_EXTENSION)) === 'png' ? 'image/png' : 'image/jpeg';

        return 'data:' . $mime . ';base64,' . base64_encode(file_get_contents($file));
    }
}