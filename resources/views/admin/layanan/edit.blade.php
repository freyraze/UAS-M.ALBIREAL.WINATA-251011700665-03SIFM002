@extends('Layouts.admin')
@section('title', 'Ubah Layanan')
@section('content')
<h1 class="h3 mb-4">Ubah Layanan</h1>
<form action="{{ route('admin.layanan.update', $layanan->id) }}" method="POST" enctype="multipart/form-data" class="form-panel" novalidate>
    @csrf @method('PUT')
    @include('admin.layanan._form')
</form>
@endsection
