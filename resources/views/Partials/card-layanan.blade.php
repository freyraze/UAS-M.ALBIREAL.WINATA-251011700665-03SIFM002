@php
    $titik = $layanan->daftarWarna();
    $rata  = $layanan->ulasans_avg_rating ?? null;
@endphp
<a href="{{ route('layanan.show', $layanan->id) }}" class="produk">
    <div class="produk-foto">
        <span class="produk-badge">{{ $layanan->kategori }}</span>
        <img src="{{ asset($layanan->gambar) }}" alt="{{ $layanan->nama_layanan }}">
    </div>
    <div class="produk-nama">{{ $layanan->nama_layanan }}</div>
    @if ($rata)
        <div class="produk-rating">@include('Partials.bintang', ['nilai' => $rata]) <span>{{ number_format($rata, 1) }}</span></div>
    @endif
    <div class="produk-harga">Rp {{ number_format($layanan->harga, 0, ',', '.') }} <small>{{ $layanan->durasi }}</small></div>
    @if (count($titik))
        <div class="produk-warna">@foreach ($titik as $w)<span title="{{ $w['nama'] }}" style="background: {{ $w['hex'] }}"></span>@endforeach</div>
    @endif
</a>
