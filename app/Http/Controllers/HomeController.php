<?php

namespace App\Http\Controllers;

use App\Models\Artikel;
use App\Models\Layanan;
use App\Models\Profil;

class HomeController extends Controller
{
    public function index()
    {
        return view('page.home', [
            'profil'    => Profil::utama(),
            'layanans'  => Layanan::withAvg('ulasans', 'rating')->orderBy('id')->take(4)->get(),
            'kategoris' => Layanan::select('kategori')->distinct()->orderBy('kategori')->pluck('kategori'),
            'artikels'  => Artikel::latest()->take(3)->get(),
            'mulai'     => Layanan::min('harga'),
        ]);
    }
}
