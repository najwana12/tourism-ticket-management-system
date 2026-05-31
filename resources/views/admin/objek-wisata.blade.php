@extends('layouts.admin')
@section('title', '')
@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Kelola Objek Wisata</h1>
    <a href="{{ route('admin.objek-wisata.create') }}" class="btn btn-primary"><i class="fas fa-plus"></i> Tambah Objek Wisata</a>
</div>

<div class="table-responsive">
    <table class="table table-striped table-hover align-middle">
        <thead>
            <tr>
                <th>Gambar</th>
                <th>Nama</th>
                <th>Lokasi</th>
                <th>Harga Tiket</th>
                <th>Kapasitas Harian</th> {{-- <-- TAMBAHKAN HEADER INI --}}
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($objekWisata as $ow)
            <tr>
                <td><img src="{{ asset('uploads/objek_wisata/' . $ow->gambar) }}" width="80" class="img-thumbnail"></td>
                <td>{{ $ow->nama }}</td>
                <td>{{ $ow->lokasi }}</td>
                <td>Rp. {{ number_format($ow->harga_tiket, 0, ',', '.') }}</td>
                <td>{{ number_format($ow->kapasitas_harian, 0, ',', '.') }}</td> {{-- <-- TAMBAHKAN DATA INI --}}
                <td>
                    <a href="{{ route('admin.objek-wisata.edit', $ow->id_objek_wisata) }}" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i></a>
                    <form action="{{ route('admin.objek-wisata.destroy', $ow->id_objek_wisata) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus data ini?')"><i class="fas fa-trash"></i></button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="text-center">Belum ada data objek wisata.</td> {{-- Ganti colspan menjadi 6 --}}
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
{{ $objekWisata->links() }}
@endsection