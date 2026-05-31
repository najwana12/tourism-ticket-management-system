@extends('layouts.admin')
@section('title', 'Manajemen Tiket')
@section('content')
<div class="table-responsive">
    <table class="table table-striped table-hover align-middle">
        <thead>
            <tr>
                <th>ID</th>
                <th>Pelanggan</th>
                <th>Objek Wisata</th>
                <th>Tgl. Kunjungan</th>
                <th>Total</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($tikets as $tiket)
            <tr>
                <td>{{ $tiket->id_tiket }}</td>
                <td>{{ $tiket->pelanggan->nama ?? 'Pelanggan Dihapus' }}</td>
                <td>{{ $tiket->objekWisata->nama }}</td>
                <td>{{ \Carbon\Carbon::parse($tiket->tanggal_kunjungan)->locale('id')->translatedFormat('d M Y') }}</td>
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
                    <a href="{{ route('admin.tiket.show', $tiket->id_tiket) }}" class="btn btn-sm btn-info">Detail</a>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="text-center">Belum ada transaksi tiket.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
{{ $tikets->links() }}
@endsection