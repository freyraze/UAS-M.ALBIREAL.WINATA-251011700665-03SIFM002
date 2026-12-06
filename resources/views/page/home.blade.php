@extends('Layouts.app')
@section('title', 'Beranda')
@section('content')
<section class="hero">
    <div class="row align-items-center">
        <div class="col-lg-6 mb-4 mb-lg-0">
            <span class="hero-pill">Rental kamera Yogyakarta</span>
            <h1>{{ $profil->tagline }}</h1>
            <p>{{ \Illuminate\Support\Str::limit($profil->deskripsi, 150) }}</p>
            <a href="{{ route('layanan') }}" class="btn btn-dky mt-2 mr-2">Lihat semua layanan</a>
            <a href="{{ route('kontak') }}" class="btn btn-soft mt-2">Hubungi kami</a>
        </div>
        <div class="col-lg-6">
            <div class="hero-foto">
                <img src="{{ asset($layanans->first()->gambar ?? 'images/layanan2.jpg') }}" alt="Peralatan Rental Kamera">
                @if ($mulai)
                <div class="hero-tag">Mulai dari<strong>Rp {{ number_format($mulai, 0, ',', '.') }} / hari</strong></div>
                @endif
            </div>
        </div>
    </div>
</section>

<div class="mb-2">
    @foreach ($kategoris as $k)
        <a href="{{ route('layanan', ['kategori' => $k]) }}" class="chip">{{ $k }}</a>
    @endforeach
</div>

<div class="bagian-judul">
    <h2>Layanan populer</h2>
    <a href="{{ route('layanan') }}">Lihat semua</a>
</div>
<div class="row">
    @foreach ($layanans as $layanan)
    <div class="col-6 col-md-3 mb-4">@include('Partials.card-layanan')</div>
    @endforeach
</div>

@if ($artikels->count())
<div class="bagian-judul">
    <h2>Artikel terbaru</h2>
    <a href="{{ route('artikel') }}">Lihat semua</a>
</div>
<div class="row">
    @foreach ($artikels as $a)
    <div class="col-md-4 mb-4">
        <a href="{{ route('artikel.show', $a->id) }}" class="produk">
            <div class="produk-foto lebar"><img src="{{ asset($a->gambar) }}" alt="{{ $a->judul }}"></div>
            <div class="produk-nama">{{ $a->judul }}</div>
            <p class="produk-ket">{{ $a->ringkasan }}</p>
        </a>
    </div>
    @endforeach
</div>
@endif

<div class="cta-banner">
    <div>
        <h2>Butuh paket khusus untuk produksi Anda?</h2>
        <p>Ceritakan kebutuhan shooting Anda, kami bantu pilih alatnya.</p>
    </div>
    <a href="{{ route('kontak') }}" class="btn btn-dky">Hubungi kami</a>
</div>
@endsection
