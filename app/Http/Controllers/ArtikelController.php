<?php

namespace App\Http\Controllers;

use App\Models\Artikel;

// Halaman artikel untuk pengunjung (publik)
class ArtikelController extends Controller
{
    public function index()
    {
        $artikels = Artikel::latest()->paginate(6);
        return view('page.artikel', compact('artikels'));
    }

    public function show(Artikel $artikel)
    {
        return view('page.artikel-detail', compact('artikel'));
    }
}
