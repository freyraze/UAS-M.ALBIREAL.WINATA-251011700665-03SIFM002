@extends('Layouts.admin')
@section('title', 'Tambah Foto Galeri')
@section('content')
<h1 class="h3 mb-4">Tambah Foto Galeri</h1>
<form action="{{ route('admin.galeri.store') }}" method="POST" enctype="multipart/form-data" class="form-panel" novalidate>
    @csrf
    @include('admin.galeri._form')
</form>
@endsection
