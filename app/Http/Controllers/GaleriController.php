<?php

namespace App\Http\Controllers;

use App\Models\Galeri;

// Halaman galeri untuk pengunjung (publik)
class GaleriController extends Controller
{
    public function index()
    {
        $galeris = Galeri::latest()->paginate(12);
        return view('page.galeri', compact('galeris'));
    }
}
