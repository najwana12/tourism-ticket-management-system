{{-- resources/views/admin/create-objek-wisata.blade.php --}}
@extends('layouts.admin')
@section('title', 'Tambah Objek Wisata')
@section('content')
<h1>Tambah Objek Wisata Baru</h1>
<form method="POST" action="{{ route('admin.objek-wisata.store') }}" enctype="multipart/form-data">
    @csrf
    @include('admin.forms.objek-wisata-form')
    <button type="submit" class="btn btn-primary">Simpan</button>
</form>
@endsection