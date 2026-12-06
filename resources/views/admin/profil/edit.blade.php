@extends('Layouts.admin')
@section('title', 'Profil Perusahaan')
@section('content')
<h1 class="h3 mb-4">Profil Perusahaan</h1>
<form action="{{ route('admin.profil.update') }}" method="POST" class="form-panel" novalidate>
    @csrf @method('PUT')

    @foreach ([
        ['nama_perusahaan', 'Nama Perusahaan', 'text'],
        ['tagline', 'Tagline', 'text'],
        ['alamat', 'Alamat', 'text'],
    ] as [$f, $label, $tipe])
    <div class="form-group">
        <label for="{{ $f }}">{{ $label }}</label>
        <input type="{{ $tipe }}" id="{{ $f }}" name="{{ $f }}" value="{{ old($f, $profil->$f) }}"
               class="form-control @error($f) is-invalid @enderror">
        @error($f) <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    @endforeach

    <div class="form-row">
        <div class="form-group col-md-6">
            <label for="telepon">Telepon / WhatsApp</label>
            <input type="text" id="telepon" name="telepon" value="{{ old('telepon', $profil->telepon) }}"
                   class="form-control @error('telepon') is-invalid @enderror">
            @error('telepon') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="form-group col-md-6">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="{{ old('email', $profil->email) }}"
                   class="form-control @error('email') is-invalid @enderror">
            @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
    </div>

    @foreach ([
        ['deskripsi', 'Deskripsi Perusahaan', 4],
        ['visi', 'Visi', 2],
        ['misi', 'Misi', 3],
    ] as [$f, $label, $baris])
    <div class="form-group">
        <label for="{{ $f }}">{{ $label }}</label>
        <textarea id="{{ $f }}" name="{{ $f }}" rows="{{ $baris }}"
                  class="form-control @error($f) is-invalid @enderror">{{ old($f, $profil->$f) }}</textarea>
        @error($f) <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    @endforeach

    <button type="submit" class="btn btn-dky">Simpan Perubahan</button>
</form>
@endsection
