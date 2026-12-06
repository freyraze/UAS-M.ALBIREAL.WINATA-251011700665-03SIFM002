@extends('Layouts.admin')
@section('title', 'Dashboard')
@section('content')
<h1 class="h3 mb-1">Dashboard</h1>
<p class="text-secondary mb-4">Ringkasan data dan menu pengelolaan website.</p>

<div class="row">
    <div class="col-6 col-lg-3 mb-3">
        <div class="stat-box"><span>Layanan</span><strong>{{ $jumlah['layanan'] }}</strong></div>
    </div>
    <div class="col-6 col-lg-3 mb-3">
        <div class="stat-box"><span>Artikel</span><strong>{{ $jumlah['artikel'] }}</strong></div>
    </div>
    <div class="col-6 col-lg-3 mb-3">
        <div class="stat-box"><span>Foto Galeri</span><strong>{{ $jumlah['galeri'] }}</strong></div>
    </div>
    <div class="col-6 col-lg-3 mb-3">
        <div class="stat-box"><span>Ulasan</span><strong>{{ $jumlah['ulasan'] }}</strong></div>
    </div>
</div>

<h2 class="h5 mt-4 mb-3">Menu Pengelolaan</h2>
<div class="row">
    <div class="col-md-6 col-lg-3 mb-3">
        <a href="{{ route('admin.profil.edit') }}" class="menu-box">Profil Perusahaan<small>Ubah identitas, visi, misi, kontak</small></a>
    </div>
    <div class="col-md-6 col-lg-3 mb-3">
        <a href="{{ route('admin.layanan.index') }}" class="menu-box">Kelola Layanan<small>Tambah, ubah, hapus, cetak laporan PDF</small></a>
    </div>
    <div class="col-md-6 col-lg-3 mb-3">
        <a href="{{ route('admin.artikel.index') }}" class="menu-box">Kelola Artikel<small>Berita dan tulisan dengan gambar</small></a>
    </div>
    <div class="col-md-6 col-lg-3 mb-3">
        <a href="{{ route('admin.galeri.index') }}" class="menu-box">Kelola Galeri<small>Foto kegiatan dan produk</small></a>
    </div>
</div>

<div class="row mt-3">
    <div class="col-lg-6 mb-4">
        <h2 class="h5 mb-3">Artikel Terbaru</h2>
        <table class="table table-sm table-bordered bg-white">
            <thead><tr><th>Judul</th><th>Penulis</th><th>Tanggal</th></tr></thead>
            <tbody>
            @forelse ($artikelTerbaru as $a)
                <tr><td>{{ $a->judul }}</td><td>{{ $a->penulis }}</td><td>{{ $a->created_at->format('d/m/Y') }}</td></tr>
            @empty
                <tr><td colspan="3" class="text-center text-secondary">Belum ada artikel.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="col-lg-6 mb-4">
        <h2 class="h5 mb-3">Layanan Terbaru</h2>
        <table class="table table-sm table-bordered bg-white">
            <thead><tr><th>Nama</th><th>Kategori</th><th>Harga</th></tr></thead>
            <tbody>
            @forelse ($layananTerbaru as $l)
                <tr><td>{{ $l->nama_layanan }}</td><td>{{ $l->kategori }}</td><td>Rp {{ number_format($l->harga, 0, ',', '.') }}</td></tr>
            @empty
                <tr><td colspan="3" class="text-center text-secondary">Belum ada layanan.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
