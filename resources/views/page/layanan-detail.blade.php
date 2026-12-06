@extends('Layouts.app')
@section('title', $layanan->nama_layanan)
@section('content')
@php
    $warnaList  = $layanan->daftarWarna();
    $varianList = $layanan->daftarVarian();
    $fp = \App\Models\Profil::utama();
    $wa = preg_replace('/\D/', '', $fp->telepon);
    if (str_starts_with($wa, '0')) { $wa = '62' . substr($wa, 1); }
@endphp

<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('beranda') }}">Beranda</a></li>
        <li class="breadcrumb-item"><a href="{{ route('layanan') }}">Layanan</a></li>
        <li class="breadcrumb-item active" aria-current="page">{{ $layanan->nama_layanan }}</li>
    </ol>
</nav>

@if ($errors->any())
<div class="alert alert-danger" role="alert">
    <ul class="mb-0 pl-3">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
</div>
@endif

<div class="row">
    <div class="col-md-6 mb-4">
        <div class="produk-foto detail-gambar"><span class="produk-badge">{{ $layanan->kategori }}</span><img src="{{ asset($layanan->gambar) }}" alt="{{ $layanan->nama_layanan }}"></div>
    </div>

    <div class="col-md-6 mb-4">
        <h1 class="h2 mb-2">{{ $layanan->nama_layanan }}</h1>
        <div class="mb-2">
            @include('Partials.bintang', ['nilai' => $rata])
            <a href="#ulasan" class="small ml-1">{{ $rata ?: 0 }} ({{ $jumlahUlasan }} ulasan)</a>
        </div>
        <div class="detail-harga mb-3">Rp {{ number_format($layanan->harga, 0, ',', '.') }} <small>{{ $layanan->durasi }}</small></div>
        <p class="text-secondary">{{ $layanan->deskripsi }}</p>

        <form action="{{ route('keranjang.tambah', $layanan->id) }}" method="POST">
            @csrf

            @if (count($warnaList))
            <div class="opsi-baris">
                <div class="opsi-label">Warna: <strong id="warna-terpilih">{{ old('warna', $warnaList[0]['nama']) }}</strong></div>
                <div class="swatches">
                    @foreach ($warnaList as $i => $w)
                    <label class="swatch" title="{{ $w['nama'] }}">
                        <input type="radio" name="warna" value="{{ $w['nama'] }}" {{ old('warna', $warnaList[0]['nama']) === $w['nama'] ? 'checked' : '' }}>
                        <span style="background: {{ $w['hex'] }}"></span>
                    </label>
                    @endforeach
                </div>
            </div>
            @endif

            @if (count($varianList))
            <div class="opsi-baris">
                <div class="opsi-label">Varian</div>
                <div class="pilihan">
                    @foreach ($varianList as $v)
                    <label class="pilih">
                        <input type="radio" name="varian" value="{{ $v }}" {{ old('varian', $varianList[0]) === $v ? 'checked' : '' }}>
                        <span>{{ $v }}</span>
                    </label>
                    @endforeach
                </div>
            </div>
            @endif

            <div class="form-row opsi-baris">
                <div class="col-6">
                    <div class="opsi-label">Jumlah unit</div>
                    <div class="qty">
                        <button type="button" data-aksi="kurang" data-target="jumlah" aria-label="Kurangi">-</button>
                        <input type="number" id="jumlah" name="jumlah" value="{{ old('jumlah', 1) }}" min="1" max="20">
                        <button type="button" data-aksi="tambah" data-target="jumlah" aria-label="Tambah">+</button>
                    </div>
                </div>
                <div class="col-6">
                    <div class="opsi-label">Lama sewa (hari)</div>
                    <div class="qty">
                        <button type="button" data-aksi="kurang" data-target="hari" aria-label="Kurangi">-</button>
                        <input type="number" id="hari" name="hari" value="{{ old('hari', 1) }}" min="1" max="30">
                        <button type="button" data-aksi="tambah" data-target="hari" aria-label="Tambah">+</button>
                    </div>
                </div>
            </div>

            <div class="d-flex mb-2">
                <button type="submit" class="btn btn-dky flex-fill mr-2">Tambah ke keranjang</button>
                <a href="https://wa.me/{{ $wa }}?text={{ urlencode('Halo, saya ingin bertanya tentang: ' . $layanan->nama_layanan) }}" target="_blank" rel="noopener" class="btn btn-soft" aria-label="Tanya lewat WhatsApp">Tanya</a>
            </div>
            <button type="submit" name="langsung" value="1" class="btn btn-soft btn-block">Sewa sekarang</button>
        </form>
    </div>
</div>

<div class="row mt-2">
    <div class="col-lg-4 mb-4">
        <div class="info-card">
            <h2>Detail layanan</h2>
            <p class="text-secondary">{{ $layanan->deskripsi }}</p>
            <table class="table table-sm detail-table mb-0">
                <tr><th>Kategori</th><td>{{ $layanan->kategori }}</td></tr>
                <tr><th>Tarif</th><td>Rp {{ number_format($layanan->harga, 0, ',', '.') }} {{ $layanan->durasi }}</td></tr>
                @if (count($warnaList))<tr><th>Warna</th><td>{{ collect($warnaList)->pluck('nama')->implode(', ') }}</td></tr>@endif
                @if (count($varianList))<tr><th>Varian</th><td>{{ implode(', ', $varianList) }}</td></tr>@endif
            </table>
        </div>
    </div>

    <div class="col-lg-4 mb-4" id="ulasan">
        <div class="info-card">
            <h2>Ulasan pelanggan</h2>
            <div class="rata-besar">{{ $rata ?: '0' }} <span>&#9733;</span></div>
            <p class="text-secondary small">Berdasarkan {{ $jumlahUlasan }} ulasan</p>
            @foreach ([5, 4, 3, 2, 1] as $r)
                @php $t = (int) ($sebaran[$r] ?? 0); $persen = $jumlahUlasan ? round($t / $jumlahUlasan * 100) : 0; @endphp
                <div class="bar-baris"><span>{{ $r }} &#9733;</span><div class="bar"><div style="width: {{ $persen }}%"></div></div><span>{{ $t }}</span></div>
            @endforeach

            <div class="ulasan-daftar">
                @forelse ($ulasans as $u)
                <div class="ulasan-item">
                    @include('Partials.bintang', ['nilai' => $u->rating])
                    <strong>{{ $u->nama }}</strong> <small class="text-muted">{{ $u->created_at->format('d M Y') }}</small>
                    <p class="mb-0 small">{{ $u->komentar }}</p>
                </div>
                @empty
                <p class="small text-secondary mt-3 mb-0">Belum ada ulasan. Jadilah yang pertama.</p>
                @endforelse
            </div>

            <hr>
            <h3 class="h6">Tulis ulasan</h3>
            <form action="{{ route('ulasan.simpan', $layanan->id) }}" method="POST" novalidate>
                @csrf
                <div class="rating-input mb-1">
                    @foreach ([5, 4, 3, 2, 1] as $r)
                    <input type="radio" id="r{{ $r }}" name="rating" value="{{ $r }}" {{ (int) old('rating') === $r ? 'checked' : '' }}>
                    <label for="r{{ $r }}" title="{{ $r }} bintang">&#9733;</label>
                    @endforeach
                </div>
                @error('rating') <div class="text-danger small mb-2">{{ $message }}</div> @enderror
                <div class="form-group">
                    <input type="text" name="nama" value="{{ old('nama') }}" placeholder="Nama Anda" class="form-control form-control-sm @error('nama') is-invalid @enderror">
                    @error('nama') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="form-group">
                    <textarea name="komentar" rows="3" placeholder="Ceritakan pengalaman Anda" class="form-control form-control-sm @error('komentar') is-invalid @enderror">{{ old('komentar') }}</textarea>
                    @error('komentar') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <button type="submit" class="btn btn-dky btn-sm btn-block">Kirim ulasan</button>
            </form>
        </div>
    </div>

    <div class="col-lg-4 mb-4">
        <div class="info-card">
            <h2>Pertanyaan umum</h2>
            <details class="faq" open>
                <summary>Bagaimana cara memesan?</summary>
                <p>Pilih warna dan varian, atur jumlah serta lama sewa, masukkan ke keranjang, lalu kirim pesanan lewat WhatsApp.</p>
            </details>
            <details class="faq">
                <summary>Bagaimana tarif dihitung?</summary>
                <p>Tarif {{ $layanan->durasi }}, dikali jumlah unit dan lama sewa. Totalnya terlihat di keranjang.</p>
            </details>
            <details class="faq">
                <summary>Bagaimana dengan syarat dan jaminan?</summary>
                <p>Hubungi kami lewat WhatsApp di {{ $fp->telepon }} untuk syarat dan ketentuan sewa.</p>
            </details>
        </div>
    </div>
</div>

@if ($lainnya->count())
<div class="bagian-judul"><h2>Layanan {{ $layanan->kategori }} lainnya</h2></div>
<div class="row">
    @foreach ($lainnya as $l)
    <div class="col-6 col-md-3 mb-4">@include('Partials.card-layanan', ['layanan' => $l])</div>
    @endforeach
</div>
@endif

<script>
    document.querySelectorAll('.swatch input').forEach(function (el) {
        el.addEventListener('change', function () {
            document.getElementById('warna-terpilih').textContent = el.value;
        });
    });
    document.querySelectorAll('.qty button').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var input = document.getElementById(btn.dataset.target);
            var nilai = parseInt(input.value, 10) || 1;
            nilai += btn.dataset.aksi === 'tambah' ? 1 : -1;
            input.value = Math.min(parseInt(input.max, 10), Math.max(parseInt(input.min, 10), nilai));
        });
    });
</script>
@endsection
