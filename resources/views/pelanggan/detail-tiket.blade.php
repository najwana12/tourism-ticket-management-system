@extends('layouts.app')
@section('title', '')
@section('content')
<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">Detail Pemesanan Tiket</h4>
                </div>
                <div class="card-body">
                    
                    <!-- Menampilkan Notifikasi -->
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <!-- Informasi Umum Tiket -->
                    <div class="mb-4">
                        <h5>Informasi Objek Wisata</h5>
                        <table class="table table-borderless">
                            <tr><td style="width:30%">Objek Wisata</td><td><strong>{{ $tiket->objekWisata->nama }}</strong></td></tr>
                            <tr><td>Tanggal Kunjungan</td><td>{{ \Carbon\Carbon::parse($tiket->tanggal_kunjungan)->locale('id')->translatedFormat('d F Y') }}</td></tr>
                            <tr><td>Jumlah Tiket</td><td>{{ $tiket->jumlah_tiket }} Tiket</td></tr>
                            <tr><td>Total Harga</td><td><strong>Rp. {{ number_format($tiket->total_harga, 0, ',', '.') }}</strong></td></tr>
                            <tr>
                                <td>Status</td>
                                <td>
                                    @if($tiket->status == 'pending')
                                        <span class="badge bg-warning text-dark">Menunggu Pembayaran</span>
                                    @elseif($tiket->status == 'dibayar')
                                        <span class="badge bg-success">Lunas</span>
                                    @else
                                        <span class="badge bg-danger">Dibatalkan</span>
                                    @endif
                                </td>
                            </tr>
                        </table>
                    </div>

                    <!-- Bagian Pembayaran (Hanya muncul jika status pending) -->
                    @if($tiket->status == 'pending')
                        <div class="alert alert-info">
                            <h5>Instruksi Pembayaran</h5>
                            <p>Silakan lakukan pembayaran ke nomor Virtual Account di bawah ini:</p>
                            <table class="table table-sm">
                                <tr><td style="width:30%">Nomor Invoice</td><td><strong>{{ $tiket->invoice_number }}</strong></td></tr>
                                <tr><td>Metode Pembayaran</td><td>{{ $tiket->paymentMethod->name }}</td></tr>
                                <tr><td>Nomor VA</td><td><strong>880508999999</strong></td></tr>
                                <tr><td>Total Pembayaran</td><td><strong>Rp. {{ number_format($tiket->total_harga, 0, ',', '.') }}</strong></td></tr>
                            </table>
                            <hr>
                            <p class="mb-0">Setelah melakukan pembayaran, silakan unggah bukti transfer pada form di bawah ini.</p>
                        </div>

                        <!-- Form Upload Bukti Pembayaran -->
                        <h5>Upload Bukti Pembayaran</h5>
                        <form action="{{ route('pelanggan.upload-bukti', $tiket->id_tiket) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="mb-3">
                                <label for="bukti_pembayaran" class="form-label">Pilih File Bukti</label>
                                <input class="form-control" type="file" id="bukti_pembayaran" name="bukti_pembayaran" required>
                            </div>
                            <button type="submit" class="btn btn-primary">Upload Bukti</button>
                        </form>
                    @endif

                    <!-- Bagian Selesai (Hanya muncul jika status lunas) -->
                    @if($tiket->status == 'dibayar')
                        <div class="alert alert-success">
                            <h5>Pembayaran Berhasil!</h5>
                            <p>Pembayaran Anda telah dikonfirmasi. Anda dapat mencetak e-tiket Anda.</p>
                            <a href="{{ route('pelanggan.tiket.cetak', $tiket->id_tiket) }}" class="btn btn-success" target="_blank">
                                <i class="fas fa-print"></i> Cetak E-Tiket
                            </a>
                        </div>
                    @endif

                    <!-- Bagian Dibatalkan (Hanya muncul jika status dibatalkan) -->
                    @if($tiket->status == 'dibatalkan')
                        <div class="alert alert-danger">
                            <h5>Pesanan Dibatalkan</h5>
                            @if($tiket->alasan_penolakan)
                                <p>Alasan: {{ $tiket->alasan_penolakan }}</p>
                            @endif
                        </div>
                    @endif

                </div>
            </div>
        </div>
    </div>
</div>
@endsection