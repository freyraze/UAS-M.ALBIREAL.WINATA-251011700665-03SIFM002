<?php

namespace App\Http\Controllers;

use App\Models\Layanan;
use App\Models\Profil;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

// Keranjang sewa disimpan di session Laravel
class KeranjangController extends Controller
{
    private function pesan(): array
    {
        return [
            'required' => ':attribute wajib dipilih atau diisi.',
            'integer'  => ':attribute harus berupa angka bulat.',
            'min'      => ':attribute minimal :min.',
            'max'      => ':attribute maksimal :max.',
            'in'       => ':attribute yang dipilih tidak tersedia.',
        ];
    }

    private function atribut(): array
    {
        return ['warna' => 'Warna', 'varian' => 'Varian', 'jumlah' => 'Jumlah', 'hari' => 'Lama sewa'];
    }

    public function index()
    {
        $isi = session('keranjang', []);
        $layanans = Layanan::whereIn('id', collect($isi)->pluck('layanan_id')->unique())->get()->keyBy('id');

        $item = [];
        $total = 0;

        foreach ($isi as $kunci => $b) {
            $l = $layanans->get($b['layanan_id']);
            if (! $l) {
                continue;
            }
            $subtotal = $l->harga * $b['jumlah'] * $b['hari'];
            $total += $subtotal;
            $item[] = [
                'kunci'    => $kunci,
                'layanan'  => $l,
                'warna'    => $b['warna'],
                'varian'   => $b['varian'],
                'jumlah'   => $b['jumlah'],
                'hari'     => $b['hari'],
                'subtotal' => $subtotal,
            ];
        }

        // Pesan WhatsApp berisi isi keranjang
        $teks = "Halo, saya ingin menyewa:\n";
        foreach ($item as $i => $x) {
            $opsi = collect([$x['warna'], $x['varian']])->filter()->implode(', ');
            $teks .= ($i + 1) . '. ' . $x['layanan']->nama_layanan
                . ($opsi ? " ($opsi)" : '')
                . ' x' . $x['jumlah'] . ' unit, ' . $x['hari'] . ' hari = Rp '
                . number_format($x['subtotal'], 0, ',', '.') . "\n";
        }
        $teks .= 'Total: Rp ' . number_format($total, 0, ',', '.');

        $wa = preg_replace('/\D/', '', Profil::utama()->telepon ?? '');
        if (str_starts_with($wa, '0')) {
            $wa = '62' . substr($wa, 1);
        }
        $linkWa = 'https://wa.me/' . $wa . '?text=' . urlencode($teks);

        return view('page.keranjang', compact('item', 'total', 'linkWa'));
    }

    public function tambah(Request $request, Layanan $layanan)
    {
        $warna  = $layanan->daftarWarna();
        $varian = $layanan->daftarVarian();

        $data = $request->validate([
            'warna'  => [count($warna) ? 'required' : 'nullable', Rule::in(array_column($warna, 'nama'))],
            'varian' => [count($varian) ? 'required' : 'nullable', Rule::in($varian)],
            'jumlah' => ['required', 'integer', 'min:1', 'max:20'],
            'hari'   => ['required', 'integer', 'min:1', 'max:30'],
        ], $this->pesan(), $this->atribut());

        $kunci = md5($layanan->id . '|' . ($data['warna'] ?? '') . '|' . ($data['varian'] ?? ''));
        $isi = session('keranjang', []);

        if (isset($isi[$kunci])) {
            $isi[$kunci]['jumlah'] = min(20, $isi[$kunci]['jumlah'] + $data['jumlah']);
            $isi[$kunci]['hari'] = $data['hari'];
        } else {
            $isi[$kunci] = [
                'layanan_id' => $layanan->id,
                'warna'      => $data['warna'] ?? null,
                'varian'     => $data['varian'] ?? null,
                'jumlah'     => $data['jumlah'],
                'hari'       => $data['hari'],
            ];
        }

        session(['keranjang' => $isi]);

        if ($request->boolean('langsung')) {
            return redirect()->route('keranjang');
        }

        return back()->with('sukses', $layanan->nama_layanan . ' ditambahkan ke keranjang.');
    }

    public function ubah(Request $request, string $kunci)
    {
        $data = $request->validate([
            'jumlah' => ['required', 'integer', 'min:1', 'max:20'],
            'hari'   => ['required', 'integer', 'min:1', 'max:30'],
        ], $this->pesan(), $this->atribut());

        $isi = session('keranjang', []);

        if (isset($isi[$kunci])) {
            $isi[$kunci]['jumlah'] = $data['jumlah'];
            $isi[$kunci]['hari'] = $data['hari'];
            session(['keranjang' => $isi]);
        }

        return redirect()->route('keranjang')->with('sukses', 'Keranjang diperbarui.');
    }

    public function hapus(string $kunci)
    {
        $isi = session('keranjang', []);
        unset($isi[$kunci]);
        session(['keranjang' => $isi]);

        return redirect()->route('keranjang')->with('sukses', 'Item dihapus dari keranjang.');
    }

    public function kosongkan()
    {
        session()->forget('keranjang');

        return redirect()->route('keranjang')->with('sukses', 'Keranjang dikosongkan.');
    }
}
