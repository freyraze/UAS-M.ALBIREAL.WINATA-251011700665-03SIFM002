@extends('Layouts.admin')
@section('title', 'Kelola Layanan')
@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-2">Data Layanan</h1>
    <div>
        <a href="{{ route('admin.layanan.laporan') }}" target="_blank" class="btn btn-outline-dark mb-2">Cetak Report PDF</a>
        <a href="{{ route('admin.layanan.create') }}" class="btn btn-dky mb-2">+ Tambah Layanan</a>
    </div>
</div>

<form action="{{ route('admin.layanan.index') }}" method="GET" class="form-inline mb-3">
    <input type="text" name="cari" value="{{ $cari }}" class="form-control mr-2" placeholder="Cari nama atau kategori">
    <button class="btn btn-outline-dark">Cari</button>
</form>

<div class="table-responsive">
<table class="table table-bordered bg-white">
    <thead class="thead-soft">
        <tr><th>#</th><th>Gambar</th><th>Nama Layanan</th><th>Kategori</th><th>Harga</th><th>Durasi</th><th style="width:150px">Aksi</th></tr>
    </thead>
    <tbody>
    @forelse ($layanans as $i => $l)
        <tr>
            <td>{{ $layanans->firstItem() + $i }}</td>
            <td><img src="{{ asset($l->gambar) }}" alt="" class="thumb"></td>
            <td>{{ $l->nama_layanan }}</td>
            <td>{{ $l->kategori }}</td>
            <td>Rp {{ number_format($l->harga, 0, ',', '.') }}</td>
            <td>{{ $l->durasi }}</td>
            <td>
                <a href="{{ route('admin.layanan.edit', $l->id) }}" class="btn btn-sm btn-outline-dark">Ubah</a>
                <form action="{{ route('admin.layanan.destroy', $l->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus layanan ini?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-danger">Hapus</button>
                </form>
            </td>
        </tr>
    @empty
        <tr><td colspan="7" class="text-center text-secondary">Data tidak ditemukan.</td></tr>
    @endforelse
    </tbody>
</table>
</div>
<div class="d-flex justify-content-center">{{ $layanans->links() }}</div>
@endsection
