@extends('layouts.app')
@section('title', 'Instruksi Pembayaran')
@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card">
                <div class="card-header bg-success text-white">
                    <h4>Selesaikan Pembayaran Anda</h4>
                </div>
                <div class="card-body">
                    <div class="row">
                        <!-- Kolom Kiri: Detail Pembayaran -->
                        <div class="col-md-6">
                            <h5>Detail Pembayaran</h5>
                            <table class="table table-borderless">
                                <tr>
                                    <td><strong>Nomor Invoice:</strong></td>
                                    <td>{{ $tiket->invoice_number }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Objek Wisata:</strong></td>
                                    <td>{{ $tiket->objekWisata->nama }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Total Pembayaran:</strong></td>
                                    <td><h4 class="text-success">Rp. {{ number_format($tiket->total_harga, 0, ',', '.') }}</h4></td>
                                </tr>
                            </table>

                            <hr>

                            <h5>Metode Pembayaran</h5>
                            <div class="d-flex align-items-center p-3 border rounded">
                                @if($tiket->paymentMethod->logo)
                                    <img src="{{ asset('images/payment-logos/' . $tiket->paymentMethod->logo) }}" alt="{{ $tiket->paymentMethod->name }}" style="max-height: 40px;" class="me-3">
                                @endif
                                <div>
                                    <strong>{{ $tiket->paymentMethod->name }}</strong><br>
                                    <small>No. Tujuan: {{ $tiket->paymentMethod->account_number }}</small>
                                </div>
                            </div>
                        </div>

                        <!-- Kolom Kanan: QR Code & Upload Bukti -->
                        <div class="col-md-6 text-center">
                            <h5>Scan QR Code untuk Pembayaran</h5>
                            <div class="p-3 border rounded d-inline-block">
                                <img src="{{ asset('storage/' . $tiket->qr_code_path) }}" alt="QR Code Pembayaran" class="img-fluid">
                            </div>
                            <p class="mt-2 text-muted">Atau lakukan pembayaran manual ke nomor tujuan.</p>
                        </div>
                    </div>

                    <hr>

                    <div class="text-center">
                        <h5>Setelah melakukan pembayaran, silakan upload bukti pembayaran Anda.</h5>
                        <a href="{{ route('pelanggan.tiket.show', $tiket->id_tiket) }}" class="btn btn-primary btn-lg">
                            <i class="fas fa-upload"></i> Upload Bukti Pembayaran
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection