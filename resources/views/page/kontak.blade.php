@extends('Layouts.app')
@section('title', 'Kontak')
@section('band')
<div class="crumbs"><a href="{{ route('beranda') }}">Beranda</a> / <span>Kontak</span></div>
<h1>Kontak</h1>
@endsection
@section('content')
@php
    $wa = preg_replace('/\D/', '', $profil->telepon);
    if (str_starts_with($wa, '0')) { $wa = '62' . substr($wa, 1); }
@endphp
<div class="row">
    <div class="col-md-4 mb-3"><div class="info-card"><h3>Alamat</h3><p class="text-secondary">{{ $profil->alamat }}</p></div></div>
    <div class="col-md-4 mb-3"><div class="info-card"><h3>WhatsApp</h3><p class="text-secondary">{{ $profil->telepon }}</p></div></div>
    <div class="col-md-4 mb-3"><div class="info-card"><h3>Email</h3><p class="text-secondary">{{ $profil->email }}</p></div></div>
</div>
<a href="https://wa.me/{{ $wa }}" target="_blank" rel="noopener" class="btn btn-dky mt-2">Chat lewat WhatsApp</a>
@endsection
