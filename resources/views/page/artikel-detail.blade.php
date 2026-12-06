@extends('Layouts.app')
@section('title', $artikel->judul)
@section('content')
<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('beranda') }}">Beranda</a></li>
        <li class="breadcrumb-item"><a href="{{ route('artikel') }}">Artikel</a></li>
        <li class="breadcrumb-item active" aria-current="page">{{ $artikel->judul }}</li>
    </ol>
</nav>
<div class="row">
    <div class="col-lg-8">
        <h1 class="h2 mb-2">{{ $artikel->judul }}</h1>
        <p class="text-secondary">{{ $artikel->penulis }} &middot; {{ $artikel->created_at->format('d M Y') }}</p>
        <div class="produk-foto lebar mb-4"><img src="{{ asset($artikel->gambar) }}" alt="{{ $artikel->judul }}"></div>
        <div>{!! nl2br(e($artikel->isi)) !!}</div>
        <a href="{{ route('artikel') }}" class="btn btn-soft mt-4">Kembali ke artikel</a>
    </div>
</div>
@endsection
