@extends('Layouts.app')
@section('title', 'Galeri')
@section('band')
<div class="crumbs"><a href="{{ route('beranda') }}">Beranda</a> / <span>Galeri</span></div>
<h1>Galeri</h1>
@endsection
@section('content')
<div class="row">
    @forelse ($galeris as $g)
    <div class="col-6 col-md-4 col-lg-3 mb-4">
        <div class="produk">
            <div class="produk-foto"><img src="{{ asset($g->gambar) }}" alt="{{ $g->judul }}"></div>
            <div class="produk-nama">{{ $g->judul }}</div>
            <p class="produk-ket">{{ $g->keterangan }}</p>
        </div>
    </div>
    @empty
    <p class="text-secondary">Belum ada foto.</p>
    @endforelse
</div>
<div class="d-flex justify-content-center mt-3">{{ $galeris->links() }}</div>
@endsection
