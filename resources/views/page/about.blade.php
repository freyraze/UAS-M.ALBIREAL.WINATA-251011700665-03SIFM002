@extends('Layouts.app')
@section('title', 'Tentang')
@section('band')
<div class="crumbs"><a href="{{ route('beranda') }}">Beranda</a> / <span>Tentang</span></div>
<h1>Tentang Kami</h1>
@endsection
@section('content')
<div class="row">
    <div class="col-lg-7 mb-4">
        <p class="lead">{{ $profil->tagline }}</p>
        <p>{{ $profil->deskripsi }}</p>
    </div>
    <div class="col-lg-5">
        <div class="row">
            <div class="col-12 mb-3"><div class="info-card"><h2>Visi</h2><p class="text-secondary">{{ $profil->visi }}</p></div></div>
            <div class="col-12"><div class="info-card"><h2>Misi</h2><p class="text-secondary">{{ $profil->misi }}</p></div></div>
        </div>
    </div>
</div>
@endsection
