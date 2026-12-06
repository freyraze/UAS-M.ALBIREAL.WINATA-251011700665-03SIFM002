<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Layanan</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #0f1b2d; }
        h1 { font-size: 18px; margin: 0 0 2px; }
        .sub { color: #5d6b75; margin-bottom: 14px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #888; padding: 5px 6px; text-align: left; vertical-align: middle; }
        .foto { width: 72px; border-radius: 4px; }
        th { background: #2f6bff; color: #fff; }
        .kanan { text-align: right; }
        .tengah { text-align: center; }
        .total { margin-top: 12px; font-weight: bold; }
    </style>
</head>
<body>
    <h1>Laporan Data Layanan</h1>
    <div class="sub">Rental Kamera, Jl. Godean Km. 6, Gamping, Sleman, Yogyakarta<br>Dicetak: {{ $tanggal }}</div>

    <table>
        <thead>
            <tr>
                <th class="tengah" style="width:30px">No</th>
                <th class="tengah" style="width:80px">Foto</th>
                <th>Nama Layanan</th>
                <th>Kategori</th>
                <th class="kanan">Harga</th>
                <th>Durasi</th>
            </tr>
        </thead>
        <tbody>
        @foreach ($layanans as $i => $l)
            <tr>
                <td class="tengah">{{ $i + 1 }}</td>
                <td class="tengah">@if ($l->foto_pdf)<img src="{{ $l->foto_pdf }}" class="foto" alt="">@else - @endif</td>
                <td>{{ $l->nama_layanan }}</td>
                <td>{{ $l->kategori }}</td>
                <td class="kanan">Rp {{ number_format($l->harga, 0, ',', '.') }}</td>
                <td>{{ $l->durasi }}</td>
            </tr>
        @endforeach
        </tbody>
    </table>

    <div class="total">Total layanan: {{ $layanans->count() }}</div>
</body>
</html>