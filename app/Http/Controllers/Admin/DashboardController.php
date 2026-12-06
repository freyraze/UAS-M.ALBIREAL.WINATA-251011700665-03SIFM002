<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Artikel;
use App\Models\Galeri;
use App\Models\Layanan;
use App\Models\Ulasan;

class DashboardController extends Controller
{
    public function index()
    {
        $jumlah = [
            'layanan' => Layanan::count(),
            'artikel' => Artikel::count(),
            'galeri'  => Galeri::count(),
            'ulasan'  => Ulasan::count(),
        ];

        $artikelTerbaru = Artikel::latest()->take(5)->get();
        $layananTerbaru = Layanan::latest()->take(5)->get();

        return view('admin.dashboard', compact('jumlah', 'artikelTerbaru', 'layananTerbaru'));
    }
}
