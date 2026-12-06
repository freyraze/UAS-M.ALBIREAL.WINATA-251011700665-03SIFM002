<?php

namespace App\Http\Controllers;

use App\Models\Layanan;
use Illuminate\Http\Request;

class LayananController extends Controller
{
    // Rentang harga untuk filter: kunci => [label, minimal, maksimal]
    public const RENTANG_HARGA = [
        'a' => ['Di bawah Rp 100.000', 0, 99999],
        'b' => ['Rp 100.000 - 200.000', 100000, 200000],
        'c' => ['Di atas Rp 200.000', 200001, null],
    ];

    public function index(Request $request)
    {
        $kategori = $request->query('kategori');
        $warna    = $request->query('warna');
        $harga    = $request->query('harga');
        $cari     = $request->query('cari');

        $layanans = Layanan::withAvg('ulasans', 'rating')
            ->when($kategori, fn ($q) => $q->where('kategori', $kategori))
            ->when($warna, fn ($q) => $q->where('warna', 'like', "%{$warna}%"))
            ->when($cari, fn ($q) => $q->where('nama_layanan', 'like', "%{$cari}%"))
            ->when(isset(self::RENTANG_HARGA[$harga]), function ($q) use ($harga) {
                [, $min, $maks] = self::RENTANG_HARGA[$harga];
                $q->where('harga', '>=', $min);
                if ($maks !== null) {
                    $q->where('harga', '<=', $maks);
                }
            })
            ->orderBy('id')
            ->paginate(9)
            ->withQueryString();

        $kategoris = Layanan::select('kategori')->distinct()->orderBy('kategori')->pluck('kategori');
        $semuaWarna = Layanan::semuaWarna();
        $rentang = self::RENTANG_HARGA;

        return view('page.layanan', compact(
            'layanans', 'kategoris', 'semuaWarna', 'rentang', 'kategori', 'warna', 'harga', 'cari'
        ));
    }

    public function show(Layanan $layanan)
    {
        $lainnya = Layanan::withAvg('ulasans', 'rating')
            ->where('id', '!=', $layanan->id)
            ->where('kategori', $layanan->kategori)
            ->get();

        $ulasans      = $layanan->ulasans()->latest()->take(10)->get();
        $jumlahUlasan = $layanan->ulasans()->count();
        $rata         = $jumlahUlasan ? round((float) $layanan->ulasans()->avg('rating'), 1) : 0;
        $sebaran      = $layanan->ulasans()
            ->selectRaw('rating, count(*) as total')
            ->groupBy('rating')
            ->pluck('total', 'rating');

        return view('page.layanan-detail', compact(
            'layanan', 'lainnya', 'ulasans', 'jumlahUlasan', 'rata', 'sebaran'
        ));
    }
}
