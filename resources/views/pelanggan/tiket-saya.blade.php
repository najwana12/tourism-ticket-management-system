@extends('layouts.app')
@section('title', 'Tiket Saya')
@section('content')
<div class="container">
    <h1 class="mb-4"></h1>
    
    <div class="table-responsive">
        <table class="table table-bordered table-hover">
            <thead class="table-dark">
                <tr>
                    <th>ID Tiket</th>
                    <th>Objek Wisata</th>
                    <th>Tanggal Kunjungan</th>
                    <th>Jumlah</th>
                    <th>Total Harga</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($tikets as $tiket)
                <tr>
                    <td>{{ $tiket->id_tiket }}</td>
                    <td>{{ $tiket->objekWisata->nama }}</td>
                    <td>{{ \Carbon\Carbon::parse($tiket->tanggal_kunjungan)->locale('id')->translatedFormat('d F Y') }}</td>
                    <td>{{ $tiket->jumlah_tiket }}</td>
                    <td>Rp. {{ number_format($tiket->total_harga, 0, ',', '.') }}</td>
                    <td>
                        @if($tiket->status == 'pending')
                            <span class="badge bg-warning text-dark">Pending</span>
                        @elseif($tiket->status == 'dibayar')
                            <span class="badge bg-success">Dibayar</span>
                        @else
                            <span class="badge bg-danger">Dibatalkan</span>
                        @endif
                    </td>
                    <td>
                        <!-- Tombol Detail (selalu ada) -->
                        <a href="{{ route('pelanggan.tiket.show', $tiket->id_tiket) }}" class="btn btn-sm btn-info">Detail</a>
                        
                        <!-- AWAL TAMBAHAN: Tombol Batalkan (hanya untuk status 'pending') -->
                        @if($tiket->status == 'pending')
                            <form action="{{ route('pelanggan.tiket.cancel', $tiket->id_tiket) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin membatalkan tiket ini?');">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-warning ms-1">Batalkan</button>
                            </form>
                        @endif
                        <!-- AKHIR TAMBAHAN -->

                        <!-- Tombol Cetak (hanya untuk status 'dibayar') -->
                        @if($tiket->status == 'dibayar')
                            <a href="{{ route('pelanggan.tiket.cetak', $tiket->id_tiket) }}" class="btn btn-sm btn-success ms-1" target="_blank">
                                <i class="fas fa-print"></i> Cetak
                            </a>
                        @endif

                        <!-- AWAL TAMBAHAN: Tombol Hapus (hanya untuk status 'dibayar' atau 'dibatalkan') -->
                        @if($tiket->status == 'dibayar' || $tiket->status == 'dibatalkan')
                            <form action="{{ route('pelanggan.tiket.destroy', $tiket->id_tiket) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini secara permanen?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger ms-1">Hapus</button>
                            </form>
                        @endif
                        <!-- AKHIR TAMBAHAN -->
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center">Anda belum memiliki tiket.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection