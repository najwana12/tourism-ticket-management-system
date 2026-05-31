@extends('layouts.app')
@section('title', 'Pesan Tiket')
@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h4>Pesan Tiket: {{ $objekWisata->nama }}</h4>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('pelanggan.pesan-tiket.store') }}">
                        @csrf
                        <input type="hidden" name="id_objek_wisata" value="{{ $objekWisata->id_objek_wisata }}">
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="tanggal_kunjungan" class="form-label">Tanggal Kunjungan</label>
                                    <input type="date" class="form-control @error('tanggal_kunjungan') is-invalid @enderror" id="tanggal_kunjungan" name="tanggal_kunjungan" value="{{ old('tanggal_kunjungan') }}" required>
                                    @error('tanggal_kunjungan') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="jumlah_tiket" class="form-label">Jumlah Tiket</label>
                                    <input type="number" class="form-control @error('jumlah_tiket') is-invalid @enderror" id="jumlah_tiket" name="jumlah_tiket" value="{{ old('jumlah_tiket', 1) }}" min="1" required>
                                    @error('jumlah_tiket') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                            </div>
                        </div>

                        <!-- INI ADALAH TAMBAHAN BARU -->
                        <div class="mb-3">
                            <label for="payment_method_id" class="form-label">Pilih Metode Pembayaran</label>
                            <select class="form-select @error('payment_method_id') is-invalid @enderror" id="payment_method_id" name="payment_method_id" required>
                                <option value="" disabled selected>-- Pilih Metode --</option>
                                @foreach($paymentMethods as $method)
                                    <option value="{{ $method->id }}">{{ $method->name }}</option>
                                @endforeach
                            </select>
                            @error('payment_method_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        
                        <div class="mb-3">
                            <label for="total_harga" class="form-label">Total Harga</label>
                            <input type="text" class="form-control" id="total_harga" name="total_harga" value="Rp. 0" readonly>
                        </div>
                        
                        <button type="submit" class="btn btn-primary w-100">Pesan Sekarang</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
const hargaTiket = {{ $objekWisata->harga_tiket }};
const jumlahTiketInput = document.getElementById('jumlah_tiket');
const totalHargaInput = document.getElementById('total_harga');

function updateTotalHarga() {
    const jumlah = parseInt(jumlahTiketInput.value) || 0;
    const total = jumlah * hargaTiket;
    totalHargaInput.value = 'Rp. ' + total.toLocaleString('id-ID');
}

jumlahTiketInput.addEventListener('input', updateTotalHarga);
updateTotalHarga();
</script>
@endsection