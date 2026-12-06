@php $edit = isset($artikel); @endphp
<div class="form-row">
    <div class="form-group col-md-8">
        <label for="judul">Judul</label>
        <input type="text" id="judul" name="judul" value="{{ old('judul', $artikel->judul ?? '') }}"
               class="form-control @error('judul') is-invalid @enderror">
        @error('judul') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="form-group col-md-4">
        <label for="penulis">Penulis</label>
        <input type="text" id="penulis" name="penulis" value="{{ old('penulis', $artikel->penulis ?? session('admin_name')) }}"
               class="form-control @error('penulis') is-invalid @enderror">
        @error('penulis') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>
<div class="form-group">
    <label for="ringkasan">Ringkasan (maks. 300 karakter)</label>
    <textarea id="ringkasan" name="ringkasan" rows="2"
              class="form-control @error('ringkasan') is-invalid @enderror">{{ old('ringkasan', $artikel->ringkasan ?? '') }}</textarea>
    @error('ringkasan') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>
<div class="form-group">
    <label for="isi">Isi Artikel</label>
    <textarea id="isi" name="isi" rows="8"
              class="form-control @error('isi') is-invalid @enderror">{{ old('isi', $artikel->isi ?? '') }}</textarea>
    @error('isi') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>
<div class="form-group">
    <label for="gambar">Gambar {{ $edit ? '(kosongkan jika tidak diganti)' : '' }}</label>
    @if ($edit && $artikel->gambar)
        <div class="mb-2"><img src="{{ asset($artikel->gambar) }}" alt="" class="thumb-besar"></div>
    @endif
    <input type="file" id="gambar" name="gambar" accept="image/*" class="form-control-file">
    @error('gambar') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
    <small class="text-secondary">Format jpg, jpeg, png, webp. Maksimal 2 MB.</small>
</div>
<button type="submit" class="btn btn-dky">Simpan</button>
<a href="{{ route('admin.artikel.index') }}" class="btn btn-outline-dark">Batal</a>
