{{-- resources/views/admin/edit-objek-wisata.blade.php --}}
@extends('layouts.admin')
@section('title', '')
@section('content')
<h1>Edit Objek Wisata: {{ $objekWisata->nama }}</h1>
<form method="POST" action="{{ route('admin.objek-wisata.update', $objekWisata->id_objek_wisata) }}" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    @include('admin.forms.objek-wisata-form')
    <button type="submit" class="btn btn-primary">Perbarui</button>
</form>
@endsection