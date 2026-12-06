@extends('Layouts.admin')
@section('title', 'Tambah Layanan')
@section('content')
<h1 class="h3 mb-4">Tambah Layanan</h1>
<form action="{{ route('admin.layanan.store') }}" method="POST" enctype="multipart/form-data" class="form-panel" novalidate>
    @csrf
    @include('admin.layanan._form')
</form>
@endsection
