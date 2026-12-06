@extends('Layouts.admin')
@section('title', 'Kelola Galeri')
@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-2">Data Galeri</h1>
    <a href="{{ route('admin.galeri.create') }}" class="btn btn-dky mb-2">+ Tambah Foto</a>
</div>

<div class="table-responsive">
<table class="table table-bordered bg-white">
    <thead class="thead-soft">
        <tr><th>#</th><th>Foto</th><th>Judul</th><th>Keterangan</th><th style="width:150px">Aksi</th></tr>
    </thead>
    <tbody>
    @forelse ($galeris as $i => $g)
        <tr>
            <td>{{ $galeris->firstItem() + $i }}</td>
            <td><img src="{{ asset($g->gambar) }}" alt="" class="thumb"></td>
            <td>{{ $g->judul }}</td>
            <td>{{ $g->keterangan }}</td>
            <td>
                <a href="{{ route('admin.galeri.edit', $g->id) }}" class="btn btn-sm btn-outline-dark">Ubah</a>
                <form action="{{ route('admin.galeri.destroy', $g->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus foto ini?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-danger">Hapus</button>
                </form>
            </td>
        </tr>
    @empty
        <tr><td colspan="5" class="text-center text-secondary">Belum ada foto.</td></tr>
    @endforelse
    </tbody>
</table>
</div>
<div class="d-flex justify-content-center">{{ $galeris->links() }}</div>
@endsection
