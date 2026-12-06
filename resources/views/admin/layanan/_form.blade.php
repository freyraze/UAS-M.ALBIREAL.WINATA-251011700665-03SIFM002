@php $edit = isset($layanan); @endphp
<div class="form-group">
    <label for="nama_layanan">Nama Layanan</label>
    <input type="text" id="nama_layanan" name="nama_layanan" value="{{ old('nama_layanan', $layanan->nama_layanan ?? '') }}"
           class="form-control @error('nama_layanan') is-invalid @enderror">
    @error('nama_layanan') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>
<div class="form-row">
    <div class="form-group col-md-4">
        <label for="kategori">Kategori</label>
        <input type="text" id="kategori" name="kategori" value="{{ old('kategori', $layanan->kategori ?? '') }}"
               class="form-control @error('kategori') is-invalid @enderror" placeholder="Kamera / Lensa / Lighting">
        @error('kategori') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="form-group col-md-4">
        <label for="harga">Harga (Rp)</label>
        <input type="number" id="harga" name="harga" value="{{ old('harga', $layanan->harga ?? '') }}"
               class="form-control @error('harga') is-invalid @enderror">
        @error('harga') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="form-group col-md-4">
        <label for="durasi">Durasi</label>
        <input type="text" id="durasi" name="durasi" value="{{ old('durasi', $layanan->durasi ?? 'per hari') }}"
               class="form-control @error('durasi') is-invalid @enderror">
        @error('durasi') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>
<div class="form-group">
    <label for="deskripsi">Deskripsi</label>
    <textarea id="deskripsi" name="deskripsi" rows="4"
              class="form-control @error('deskripsi') is-invalid @enderror">{{ old('deskripsi', $layanan->deskripsi ?? '') }}</textarea>
    @error('deskripsi') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>
<div class="form-row">
    <div class="form-group col-md-6">
        <label for="warna">Pilihan warna</label>
        <input type="text" id="warna" name="warna" value="{{ old('warna', $layanan->warna ?? '') }}"
               class="form-control @error('warna') is-invalid @enderror" placeholder="Hitam, Silver, Biru:#1e40af">
        @error('warna') <div class="invalid-feedback">{{ $message }}</div> @enderror
        <small class="text-secondary">Pisahkan dengan koma. Untuk warna khusus, tulis Nama:#kodehex.</small>
    </div>
    <div class="form-group col-md-6">
        <label for="varian">Pilihan varian</label>
        <input type="text" id="varian" name="varian" value="{{ old('varian', $layanan->varian ?? '') }}"
               class="form-control @error('varian') is-invalid @enderror" placeholder="Body only, Kit lensa">
        @error('varian') <div class="invalid-feedback">{{ $message }}</div> @enderror
        <small class="text-secondary">Pisahkan dengan koma. Kosongkan jika tidak ada pilihan.</small>
    </div>
</div>
<div class="form-group">
    <label for="gambar">Gambar {{ $edit ? '(kosongkan jika tidak diganti)' : '' }}</label>
    @if ($edit)
        <div class="mb-2"><img src="{{ asset($layanan->gambar) }}" alt="" class="thumb-besar"></div>
    @endif
    <input type="file" id="gambar" name="gambar" accept="image/*" class="form-control-file">
    @error('gambar') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
    <small class="text-secondary">Format jpg, jpeg, png, webp. Maksimal 2 MB.</small>
</div>
<button type="submit" class="btn btn-dky">Simpan</button>
<a href="{{ route('admin.layanan.index') }}" class="btn btn-outline-dark">Batal</a>
