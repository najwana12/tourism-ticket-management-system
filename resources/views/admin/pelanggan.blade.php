@extends('layouts.admin')
@section('title', 'Data Pelanggan')
@section('content')
<div class="table-responsive">
    <table class="table table-striped align-middle">
        <thead>
            <tr>
                <th>Nama</th>
                <th>Email</th>
                <th>No. Telepon</th>
                <th>Alamat</th>
            </tr>
        </thead>
        <tbody>
            @forelse($pelanggan as $p)
            <tr>
                <td>{{ $p->nama }}</td>
                <td>{{ $p->email }}</td>
                <td>{{ $p->no_telepon }}</td>
                <td>{{ $p->alamat }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="4" class="text-center">Belum ada pelanggan.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
{{ $pelanggan->links() }}
@endsection