@php $edit = isset($galeri); @endphp
<div class="form-group">
    <label for="judul">Judul</label>
    <input type="text" id="judul" name="judul" value="{{ old('judul', $galeri->judul ?? '') }}"
           class="form-control @error('judul') is-invalid @enderror">
    @error('judul') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>
<div class="form-group">
    <label for="keterangan">Keterangan</label>
    <textarea id="keterangan" name="keterangan" rows="3"
              class="form-control @error('keterangan') is-invalid @enderror">{{ old('keterangan', $galeri->keterangan ?? '') }}</textarea>
    @error('keterangan') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>
<div class="form-group">
    <label for="gambar">Foto {{ $edit ? '(kosongkan jika tidak diganti)' : '' }}</label>
    @if ($edit)
        <div class="mb-2"><img src="{{ asset($galeri->gambar) }}" alt="" class="thumb-besar"></div>
    @endif
    <input type="file" id="gambar" name="gambar" accept="image/*" class="form-control-file">
    @error('gambar') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
    <small class="text-secondary">Format jpg, jpeg, png, webp. Maksimal 2 MB.</small>
</div>
<button type="submit" class="btn btn-dky">Simpan</button>
<a href="{{ route('admin.galeri.index') }}" class="btn btn-outline-dark">Batal</a>
