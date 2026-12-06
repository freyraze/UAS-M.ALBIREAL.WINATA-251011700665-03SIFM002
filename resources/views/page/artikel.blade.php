@extends('Layouts.app')
@section('title', 'Artikel')
@section('band')
<div class="crumbs"><a href="{{ route('beranda') }}">Beranda</a> / <span>Artikel</span></div>
<h1>Artikel</h1>
@endsection
@section('content')
<div class="row">
    @forelse ($artikels as $a)
    <div class="col-12 col-md-6 col-lg-4 mb-4">
        <a href="{{ route('artikel.show', $a->id) }}" class="produk">
            <div class="produk-foto lebar"><img src="{{ asset($a->gambar) }}" alt="{{ $a->judul }}"></div>
            <div class="produk-nama">{{ $a->judul }}</div>
            <p class="produk-ket">{{ $a->ringkasan }}</p>
            <p class="produk-ket">{{ $a->penulis }} &middot; {{ $a->created_at->format('d M Y') }}</p>
        </a>
    </div>
    @empty
    <p class="text-secondary">Belum ada artikel.</p>
    @endforelse
</div>
<div class="d-flex justify-content-center mt-3">{{ $artikels->links() }}</div>
@endsection
