@extends('layouts.app')
@section('title', $objekWisata->nama)
@section('content')
<div class="container">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Beranda</a></li>
            <li class="breadcrumb-item"><a href="{{ route('pelanggan.objek-wisata') }}">Objek Wisata</a></li>
            <li class="breadcrumb-item active">{{ $objekWisata->nama }}</li>
        </ol>
    </nav>
    
    <div class="row">
        <div class="col-md-8">
            <img src="{{ asset('uploads/objek_wisata/' . $objekWisata->gambar) }}" class="img-fluid rounded" alt="{{ $objekWisata->nama }}">
        </div>
        <div class="col-md-4">
            <h1>{{ $objekWisata->nama }}</h1>
            <p><i class="fas fa-map-marker-alt"></i> <strong>Lokasi:</strong> {{ $objekWisata->lokasi }}</p>
            <p><i class="fas fa-clock"></i> <strong>Jam Buka:</strong> {{ $objekWisata->jam_buka }} - {{ $objekWisata->jam_tutup }}</p>
            <h3 class="text-success">Rp. {{ number_format($objekWisata->harga_tiket, 0, ',', '.') }} / orang</h3>
            <hr>
            <a href="{{ route('pelanggan.pesan-tiket', $objekWisata->id_objek_wisata) }}" class="btn btn-primary btn-lg w-100"><i class="fas fa-shopping-cart"></i> Pesan Tiket Sekarang</a>
        </div>
    </div>
    
    <hr>
    
    <div class="mt-4">
        <h3>Deskripsi</h3>
        <p>{{ $objekWisata->deskripsi }}</p>
    </div>
</div>
@endsection