@extends('layouts.admin')
@section('title', '')
@section('content')
<h1>Detail Tiket #{{ $tiket->id_tiket }}</h1>
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-body">
                <h5>Informasi Tiket</h5>
                <table class="table table-borderless">
                    <tr><td>Pelanggan</td><td>: {{ $tiket->pelanggan->nama }} ({{ $tiket->pelanggan->email }})</td></tr>
                    <tr><td>Objek Wisata</td><td>: {{ $tiket->objekWisata->nama }}</td></tr>
                    <tr><td>Tanggal Kunjungan</td><td>: {{ \Carbon\Carbon::parse($tiket->tanggal_kunjungan)->locale('id')->translatedFormat('d F Y') }}</td></tr>
                    <tr><td>Jumlah Tiket</td><td>: {{ $tiket->jumlah_tiket }}</td></tr>
                    <tr><td>Total Harga</td><td>: <strong>Rp. {{ number_format($tiket->total_harga, 0, ',', '.') }}</strong></td></tr>
                    <tr><td>Status</td><td>: 
                        @if($tiket->status == 'pending')
                            <span class="badge bg-warning">Pending</span>
                        @elseif($tiket->status == 'dibayar')
                            <span class="badge bg-success">Dibayar</span>
                        @else
                            <span class="badge bg-danger">Dibatalkan</span>
                        @endif
                    </td></tr>
                </table>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        @if($tiket->status == 'pending' && $tiket->bukti_pembayaran)
            <div class="card">
                <div class="card-header">Bukti Pembayaran</div>
                <div class="card-body text-center">
                    <img src="{{ asset('uploads/bukti_pembayaran/' . $tiket->bukti_pembayaran) }}" class="img-fluid" alt="Bukti Pembayaran">
                    <hr>
                    <form method="POST" action="{{ route('admin.tiket.konfirmasi', $tiket->id_tiket) }}">
                        @csrf
                        <button type="submit" class="btn btn-success w-100 mb-2" onclick="return confirm('Konfirmasi pembayaran ini?')"><i class="fas fa-check"></i> Konfirmasi</button>
                    </form>
                    <button type="button" class="btn btn-danger w-100" data-bs-toggle="modal" data-bs-target="#tolakModal"><i class="fas fa-times"></i> Tolak</button>
                </div>
            </div>
        @endif
    </div>
</div>

<!-- Modal Tolak -->
<div class="modal fade" id="tolakModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" action="{{ route('admin.tiket.tolak', $tiket->id_tiket) }}">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Tolak Pembayaran</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="alasan_penolakan" class="form-label">Alasan Penolakan</label>
                        <textarea class="form-control" id="alasan_penolakan" name="alasan_penolakan" required></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger">Tolak</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection