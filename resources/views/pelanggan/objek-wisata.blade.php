@extends('layouts.app')
@section('title', 'Daftar Objek Wisata')
@section('content')
<div class="container">
    <h1 class="mb-4"></h1>
    
    <!-- AWAL TAMBAHAN: Kolom Pencarian -->
    <div class="row mb-4">
        <div class="col-md-6 offset-md-3">
            <form action="{{ route('pelanggan.objek-wisata') }}" method="GET" class="d-flex">
                <input class="form-control me-2" type="search" name="search" placeholder="Cari nama atau lokasi wisata..." value="{{ $search ?? '' }}" aria-label="Search">
                <button class="btn btn-primary" type="submit">Cari</button>
            </form>
        </div>
    </div>
    <!-- AKHIR TAMBAHAN -->
    
    <div class="row">
        @forelse($objekWisata as $ow)
        <div class="col-md-4 mb-4">
            <div class="card h-100 shadow-sm">
                <img src="{{ asset('uploads/objek_wisata/' . $ow->gambar) }}" class="card-img-top" alt="{{ $ow->nama }}" style="height: 200px; object-fit: cover;">
                <div class="card-body d-flex flex-column">
                    <h5 class="card-title">{{ $ow->nama }}</h5>
                    <p class="card-text"><i class="fas fa-map-marker-alt"></i> {{ $ow->lokasi }}</p>
                    <p class="card-text"><strong>Rp. {{ number_format($ow->harga_tiket, 0, ',', '.') }}</strong></p>
                    <div class="mt-auto">
                        <a href="{{ route('pelanggan.objek-wisata.show', $ow->id_objek_wisata) }}" class="btn btn-primary btn-sm">Lihat Detail</a>
                        <a href="{{ route('pelanggan.pesan-tiket', $ow->id_objek_wisata) }}" class="btn btn-success btn-sm">Pesan Tiket</a>
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12">
            <p class="text-center">Belum ada objek wisata tersedia.</p>
        </div>
        @endforelse
    </div>
    
    <div class="d-flex justify-content-center">
        {{ $objekWisata->links() }}
    </div>
</div>
@endsection