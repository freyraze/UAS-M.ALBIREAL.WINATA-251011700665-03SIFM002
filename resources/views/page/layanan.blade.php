@extends('Layouts.app')
@section('title', 'Layanan')
@section('band')
<div class="crumbs"><a href="{{ route('beranda') }}">Beranda</a> / <span>Layanan</span></div>
<h1>Jelajahi Semua Layanan</h1>
@endsection
@section('content')
@php $q = request()->except('page'); @endphp
<div class="row">
    <aside class="col-lg-3 mb-4">
        <div class="filter-judul">Kategori</div>
        <a class="filter-item {{ ! $kategori ? 'active' : '' }}" href="{{ route('layanan', array_filter(array_merge($q, ['kategori' => null]))) }}">Semua</a>
        @foreach ($kategoris as $k)
            <a class="filter-item {{ $kategori === $k ? 'active' : '' }}" href="{{ route('layanan', array_filter(array_merge($q, ['kategori' => $k]))) }}">{{ $k }}</a>
        @endforeach

        @if (count($semuaWarna))
        <div class="filter-judul mt-4">Warna</div>
        <div class="filter-warna">
            @foreach ($semuaWarna as $nama => $hex)
                <a href="{{ route('layanan', array_filter(array_merge($q, ['warna' => $warna === $nama ? null : $nama]))) }}"
                   class="{{ $warna === $nama ? 'active' : '' }}" title="{{ $nama }}" style="background: {{ $hex }}"></a>
            @endforeach
        </div>
        @endif

        <div class="filter-judul mt-4">Harga</div>
        @foreach ($rentang as $kunci => [$label])
            <a class="filter-item {{ $harga === $kunci ? 'active' : '' }}" href="{{ route('layanan', array_filter(array_merge($q, ['harga' => $harga === $kunci ? null : $kunci]))) }}">{{ $label }}</a>
        @endforeach

        <a href="{{ route('layanan') }}" class="btn btn-dky btn-sm mt-4">Reset filter</a>
    </aside>

    <div class="col-lg-9">
        <p class="text-secondary">
            Menampilkan {{ $layanans->total() }} layanan (harga per hari)
            @if ($cari) untuk "{{ $cari }}" @endif
        </p>
        <div class="row">
            @forelse ($layanans as $layanan)
            <div class="col-6 col-md-4 mb-4">@include('Partials.card-layanan')</div>
            @empty
            <div class="col-12"><p class="text-secondary">Layanan tidak ditemukan. Coba ubah filter atau kata kunci.</p></div>
            @endforelse
        </div>
        <div class="d-flex justify-content-center mt-3">{{ $layanans->links() }}</div>
    </div>
</div>
@endsection
