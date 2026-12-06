<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ulasan;

class UlasanAdminController extends Controller
{
    public function index()
    {
        $ulasans = Ulasan::with('layanan')->latest()->paginate(10);

        return view('admin.ulasan.index', compact('ulasans'));
    }

    public function destroy(Ulasan $ulasan)
    {
        $ulasan->delete();

        return redirect()->route('admin.ulasan.index')->with('sukses', 'Ulasan berhasil dihapus.');
    }
}
