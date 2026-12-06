@extends('Layouts.app')
@section('title', 'Keranjang')
@section('band')
<div class="crumbs"><a href="{{ route('beranda') }}">Beranda</a> / <span>Keranjang</span></div>
<h1>Keranjang Sewa</h1>
@endsection
@section('content')
@if ($errors->any())
<div class="alert alert-danger" role="alert">
    <ul class="mb-0 pl-3">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
</div>
@endif

@if (count($item) === 0)
    <div class="text-center py-5">
        <h2 class="h4">Keranjang Anda masih kosong</h2>
        <p class="text-secondary">Pilih peralatan yang ingin disewa, lalu tambahkan ke keranjang.</p>
        <a href="{{ route('layanan') }}" class="btn btn-dky">Lihat layanan</a>
    </div>
@else
<div class="row">
    <div class="col-lg-8 mb-4">
        @foreach ($item as $x)
        <div class="keranjang-item">
            <img src="{{ asset($x['layanan']->gambar) }}" alt="{{ $x['layanan']->nama_layanan }}">
            <div class="keranjang-info">
                <a href="{{ route('layanan.show', $x['layanan']->id) }}" class="keranjang-nama">{{ $x['layanan']->nama_layanan }}</a>
                <div class="small text-secondary">
                    @if ($x['warna']) Warna: {{ $x['warna'] }} @endif
                    @if ($x['warna'] && $x['varian']) &middot; @endif
                    @if ($x['varian']) Varian: {{ $x['varian'] }} @endif
                </div>
                <div class="small text-secondary">Rp {{ number_format($x['layanan']->harga, 0, ',', '.') }} {{ $x['layanan']->durasi }}</div>

                <form action="{{ route('keranjang.ubah', $x['kunci']) }}" method="POST" class="form-inline mt-2">
                    @csrf @method('PATCH')
                    <label class="small mr-1">Unit</label>
                    <input type="number" name="jumlah" value="{{ $x['jumlah'] }}" min="1" max="20" class="form-control form-control-sm mr-2" style="width:70px">
                    <label class="small mr-1">Hari</label>
                    <input type="number" name="hari" value="{{ $x['hari'] }}" min="1" max="30" class="form-control form-control-sm mr-2" style="width:70px">
                    <button class="btn btn-soft btn-sm">Perbarui</button>
                </form>
            </div>
            <div class="keranjang-aksi">
                <strong>Rp {{ number_format($x['subtotal'], 0, ',', '.') }}</strong>
                <form action="{{ route('keranjang.hapus', $x['kunci']) }}" method="POST" onsubmit="return confirm('Hapus item ini?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-link btn-sm text-danger p-0">Hapus</button>
                </form>
            </div>
        </div>
        @endforeach
    </div>

    <div class="col-lg-4">
        <div class="info-card">
            <h2>Ringkasan</h2>
            <div class="d-flex justify-content-between mb-1"><span class="text-secondary">Jumlah item</span><span>{{ count($item) }}</span></div>
            <div class="d-flex justify-content-between mb-3"><span class="text-secondary">Total sewa</span><strong>Rp {{ number_format($total, 0, ',', '.') }}</strong></div>
            <a href="{{ $linkWa }}" target="_blank" rel="noopener" class="btn btn-dky btn-block mb-2">Kirim pesanan lewat WhatsApp</a>
            <a href="{{ route('layanan') }}" class="btn btn-soft btn-block mb-2">Tambah layanan lain</a>
            <form action="{{ route('keranjang.kosongkan') }}" method="POST" onsubmit="return confirm('Kosongkan keranjang?')">
                @csrf @method('DELETE')
                <button class="btn btn-link btn-sm text-danger btn-block">Kosongkan keranjang</button>
            </form>
        </div>
    </div>
</div>
@endif
@endsection
