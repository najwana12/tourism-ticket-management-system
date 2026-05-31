@extends('layouts.app')
@section('title', 'Beranda')
@section('content')

@if($user)
    <!-- TAMPILAN UNTUK PELANGGAN YANG SUDAH LOGIN -->
    <div class="container mt-5">
        <div class="alert alert-success" role="alert">
            <h4 class="alert-heading">Selamat datang kembali, {{ $user->nama }}!</h4>
            <p>Anda sudah login. Silakan menuju dashboard Anda untuk mengelola tiket atau melihat penawaran lainnya.</p>
            <hr>
            <a href="{{ route('pelanggan.dashboard') }}" class="btn btn-primary">Ke Dashboard Saya</a>
            <a href="{{ route('pelanggan.objek-wisata') }}" class="btn btn-secondary">Lihat Objek Wisata</a>
        </div>
    </div>
@else

    {{-- ================= HERO SECTION ================= --}}
        @section('hero')
    <div class="hero-video-container">
        <video autoplay muted loop playsinline class="hero-video">
            <source src="{{ asset('video/video8.mp4') }}" type="video/mp4">
        </video>

        <div class="hero-overlay"></div>

        <div class="hero-text">
            <h1>Selamat Datang di PariwisataKu</h1>
            <p>Jelajahi keindahan objek wisata Indonesia dengan mudah dan aman.</p>
        </div>
    </div>
    @endsection


    {{-- ================= OBJEK WISATA ================= --}}
    <div class="container my-5">
        <h2 class="text-center mb-4">Objek Wisata Populer</h2>

        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
            @forelse($objekWisata as $ow)
            <div class="col">
                <div class="card h-100 shadow-sm d-flex flex-column">
                    <img src="{{ asset('uploads/objek_wisata/' . $ow->gambar) }}" class="card-img-top" alt="{{ $ow->nama }}">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title">{{ $ow->nama }}</h5>
                        <p class="card-text"><i class="fas fa-map-marker-alt me-2"></i> {{ $ow->lokasi }}</p>
                        <p class="card-text"><strong>Rp. {{ number_format($ow->harga_tiket, 0, ',', '.') }}</strong></p>

                        <div class="mt-auto">
                            <a href="{{ route('pelanggan.objek-wisata.show', $ow->id_objek_wisata) }}" class="btn btn-outline-primary btn-sm me-2">
                                Lihat Detail
                            </a>
                            <a href="{{ route('pelanggan.pesan-tiket', $ow->id_objek_wisata) }}" class="btn btn-success btn-sm">
                                Pesan Tiket
                            </a>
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
    </div>

    {{-- ================= CTA SECTION ================= --}}
    <div class="bg-light py-5 mt-5">
        <div class="container cta-container">
            <h3 class="text-center">Siap untuk Memulai Petualangan?</h3>
            <p class="lead text-center">Temukan destinasi impian Anda dan pesan tiket dengan mudah.</p>
            <div class="text-center mt-3">
                <a href="{{ route('pelanggan.objek-wisata') }}" class="btn btn-primary btn-lg">
                    Lihat Semua Objek Wisata
                </a>
            </div>
        </div>
    </div>

@endif

@endsection
