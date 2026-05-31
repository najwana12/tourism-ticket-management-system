@extends('layouts.app')
@section('title', '')
@section('content')
<div class="container">
    <h1>Dashboard, {{ Auth::guard('pelanggan')->user()->nama }}!</h1>
    <p class="lead">Selamat datang di dashboard Anda.</p>
    
    <div class="row">
        <div class="col-md-4">
            <div class="card text-center bg-info text-white">
                <div class="card-body">
                    <h5 class="card-title">Tiket Pending</h5>
                    <h2>{{ $tiketPending }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-center bg-success text-white">
                <div class="card-body">
                    <h5 class="card-title">Tiket Dibayar</h5>
                    <h2>{{ $tiketDibayar }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-center bg-secondary text-white">
                <div class="card-body">
                    <h5 class="card-title">Total Transaksi</h5>
                    <h2>{{ $totalTransaksi }}</h2>
                </div>
            </div>
        </div>
    </div>
    
    <div class="row mt-4">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5>Aksi Cepat</h5>
                </div>
                <div class="card-body">
                    <a href="{{ route('pelanggan.objek-wisata') }}" class="btn btn-primary btn-sm m-1"><i class="fas fa-search"></i> Cari Objek Wisata</a>
                    <a href="{{ route('pelanggan.tiket-saya') }}" class="btn btn-info btn-sm m-1"><i class="fas fa-ticket-alt"></i> Lihat Tiket Saya</a>
                    <a href="{{ route('pelanggan.profil') }}" class="btn btn-secondary btn-sm m-1"><i class="fas fa-user"></i> Edit Profil</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection