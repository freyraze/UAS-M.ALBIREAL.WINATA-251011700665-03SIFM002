@extends('Layouts.admin')
@section('title', 'Ubah Artikel')
@section('content')
<h1 class="h3 mb-4">Ubah Artikel</h1>
<form action="{{ route('admin.artikel.update', $artikel->id) }}" method="POST" enctype="multipart/form-data" class="form-panel" novalidate>
    @csrf @method('PUT')
    @include('admin.artikel._form')
</form>
@endsection
