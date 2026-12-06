@extends('Layouts.admin')
@section('title', 'Ulasan')
@section('content')
<h1 class="h3 mb-3">Ulasan Pelanggan</h1>

<div class="table-responsive">
<table class="table table-bordered">
    <thead class="thead-soft">
        <tr><th>#</th><th>Layanan</th><th>Nama</th><th>Rating</th><th>Komentar</th><th>Tanggal</th><th style="width:90px">Aksi</th></tr>
    </thead>
    <tbody>
    @forelse ($ulasans as $i => $u)
        <tr>
            <td>{{ $ulasans->firstItem() + $i }}</td>
            <td>{{ $u->layanan->nama_layanan ?? '-' }}</td>
            <td>{{ $u->nama }}</td>
            <td>@include('Partials.bintang', ['nilai' => $u->rating])</td>
            <td>{{ $u->komentar }}</td>
            <td>{{ $u->created_at->format('d/m/Y') }}</td>
            <td>
                <form action="{{ route('admin.ulasan.destroy', $u->id) }}" method="POST" onsubmit="return confirm('Hapus ulasan ini?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-danger">Hapus</button>
                </form>
            </td>
        </tr>
    @empty
        <tr><td colspan="7" class="text-center text-secondary">Belum ada ulasan.</td></tr>
    @endforelse
    </tbody>
</table>
</div>
<div class="d-flex justify-content-center">{{ $ulasans->links() }}</div>
@endsection
