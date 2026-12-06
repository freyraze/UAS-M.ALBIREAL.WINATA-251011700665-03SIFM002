@extends('Layouts.admin')
@section('title', 'Tambah Artikel')
@section('content')
<h1 class="h3 mb-4">Tambah Artikel</h1>
<form action="{{ route('admin.artikel.store') }}" method="POST" enctype="multipart/form-data" class="form-panel" novalidate>
    @csrf
    @include('admin.artikel._form')
</form>
@endsection
