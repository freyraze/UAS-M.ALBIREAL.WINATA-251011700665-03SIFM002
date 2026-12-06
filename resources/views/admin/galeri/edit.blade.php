@extends('Layouts.admin')
@section('title', 'Ubah Foto Galeri')
@section('content')
<h1 class="h3 mb-4">Ubah Foto Galeri</h1>
<form action="{{ route('admin.galeri.update', $galeri->id) }}" method="POST" enctype="multipart/form-data" class="form-panel" novalidate>
    @csrf @method('PUT')
    @include('admin.galeri._form')
</form>
@endsection
