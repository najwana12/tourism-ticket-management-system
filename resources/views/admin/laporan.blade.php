@extends('layouts.admin')
@section('title', '')
@section('content')
<h2>Laporan Pendapatan Bulanan</h2>
<div class="table-responsive mb-5">
    <table class="table table-bordered align-middle">
        <thead class="table-light">
            <tr><th>Bulan</th><th>Tahun</th><th>Total Tiket Terjual</th><th>Total Pendapatan</th></tr>
        </thead>
        <tbody>
            @forelse($laporanBulanan as $lap)
            <tr>
                <td>{{ \Carbon\Carbon::createFromFormat('m', $lap->bulan)->locale('id')->monthName }}</td>
                <td>{{ $lap->tahun }}</td>
                <td>{{ $lap->total_tiket }}</td>
                <td>Rp. {{ number_format($lap->total_pendapatan, 0, ',', '.') }}</td>
            </tr>
            @empty
            <tr><td colspan="4" class="text-center">Belum ada data laporan.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<hr class="my-5">

<h2>Laporan Objek Wisata Terpopuler</h2>
<div class="table-responsive">
    <table class="table table-bordered align-middle">
        <thead class="table-light">
            <tr><th>Objek Wisata</th><th>Total Tiket Terjual</th><th>Total Pendapatan</th></tr>
        </thead>
        <tbody>
            @forelse($laporanObjekWisata as $lap)
            <tr>
                <td>{{ $lap->nama }}</td>
                <td>{{ $lap->total_tiket }}</td>
                <td>Rp. {{ number_format($lap->total_pendapatan, 0, ',', '.') }}</td>
            </tr>
            @empty
            <tr><td colspan="3" class="text-center">Belum ada data laporan.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection