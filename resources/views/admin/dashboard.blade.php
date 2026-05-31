@extends('layouts.admin')
@section('title', 'Dashboard')

@section('content')

{{-- ===== DASHBOARD 4 KOTAK UTAMA ===== --}}
<div class="dashboard-row">

    <div class="dashboard-card card border-left-primary shadow h-100 py-2">
        <div class="card-body">
            <div class="row no-gutters align-items-center">
                <div class="col mr-2">
                    <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Pelanggan</div>
                    <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $totalPelanggan }}</div>
                </div>
                <div class="col-auto">
                    <i class="fas fa-users fa-2x text-gray-300"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="dashboard-card card border-left-success shadow h-100 py-2">
        <div class="card-body">
            <div class="row no-gutters align-items-center">
                <div class="col mr-2">
                    <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Objek Wisata</div>
                    <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $totalObjekWisata }}</div>
                </div>
                <div class="col-auto">
                    <i class="fas fa-map-marked-alt fa-2x text-gray-300"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="dashboard-card card border-left-info shadow h-100 py-2">
        <div class="card-body">
            <div class="row no-gutters align-items-center">
                <div class="col mr-2">
                    <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Total Tiket</div>
                    <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $totalTiket }}</div>
                </div>
                <div class="col-auto">
                    <i class="fas fa-ticket-alt fa-2x text-gray-300"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="dashboard-card card border-left-warning shadow h-100 py-2">
        <div class="card-body">
            <div class="row no-gutters align-items-center">
                <div class="col mr-2">
                    <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Pendapatan</div>
                    <div class="h5 mb-0 font-weight-bold text-gray-800">
                        Rp. {{ number_format($totalPendapatan, 0, ',', '.') }}
                    </div>
                </div>
                <div class="col-auto">
                    <i class="fas fa-dollar-sign fa-2x text-gray-300"></i>
                </div>
            </div>
        </div>
    </div>

</div>


{{-- ===== RINGKASAN STATUS TIKET ===== --}}
<h3 class="mt-4">Ringkasan Status Tiket</h3>

<div class="dashboard-row">

    <div class="dashboard-card card text-center bg-warning text-white">
        <div class="card-body">
            <h5>Pending</h5>
            <h2>{{ $tiketPending }}</h2>
        </div>
    </div>

    <div class="dashboard-card card text-center bg-success text-white">
        <div class="card-body">
            <h5>Dibayar</h5>
            <h2>{{ $tiketDibayar }}</h2>
        </div>
    </div>

    <div class="dashboard-card card text-center bg-danger text-white">
        <div class="card-body">
            <h5>Dibatalkan</h5>
            <h2>{{ $tiketDibatalkan }}</h2>
        </div>
    </div>

</div>

@endsection
