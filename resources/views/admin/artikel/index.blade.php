@extends('Layouts.admin')
@section('title', 'Kelola Artikel')
@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-2">Data Artikel</h1>
    <a href="{{ route('admin.artikel.create') }}" class="btn btn-dky mb-2">+ Tambah Artikel</a>
</div>

<form action="{{ route('admin.artikel.index') }}" method="GET" class="form-inline mb-3">
    <input type="text" name="cari" value="{{ $cari }}" class="form-control mr-2" placeholder="Cari judul artikel">
    <button class="btn btn-outline-dark">Cari</button>
</form>

<div class="table-responsive">
<table class="table table-bordered bg-white">
    <thead class="thead-soft">
        <tr><th>#</th><th>Gambar</th><th>Judul</th><th>Penulis</th><th>Tanggal</th><th style="width:150px">Aksi</th></tr>
    </thead>
    <tbody>
    @forelse ($artikels as $i => $a)
        <tr>
            <td>{{ $artikels->firstItem() + $i }}</td>
            <td><img src="{{ asset($a->gambar) }}" alt="" class="thumb"></td>
            <td>{{ $a->judul }}</td>
            <td>{{ $a->penulis }}</td>
            <td>{{ $a->created_at->format('d/m/Y') }}</td>
            <td>
                <a href="{{ route('admin.artikel.edit', $a->id) }}" class="btn btn-sm btn-outline-dark">Ubah</a>
                <form action="{{ route('admin.artikel.destroy', $a->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus artikel ini?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-danger">Hapus</button>
                </form>
            </td>
        </tr>
    @empty
        <tr><td colspan="6" class="text-center text-secondary">Data tidak ditemukan.</td></tr>
    @endforelse
    </tbody>
</table>
</div>
<div class="d-flex justify-content-center">{{ $artikels->links() }}</div>
@endsection
