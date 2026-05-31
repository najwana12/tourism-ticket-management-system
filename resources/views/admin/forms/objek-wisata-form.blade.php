<div class="mb-3">
    <label for="nama" class="form-label">Nama Objek Wisata</label>
    <input type="text" class="form-control" id="nama" name="nama" value="{{ old('nama', $objekWisata->nama ?? '') }}" required>
    @error('nama')<div class="text-danger">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
    <label for="deskripsi" class="form-label">Deskripsi</label>
    <textarea class="form-control" id="deskripsi" name="deskripsi" rows="4" required>{{ old('deskripsi', $objekWisata->deskripsi ?? '') }}</textarea>
    @error('deskripsi')<div class="text-danger">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
    <label for="lokasi" class="form-label">Lokasi</label>
    <input type="text" class="form-control" id="lokasi" name="lokasi" value="{{ old('lokasi', $objekWisata->lokasi ?? '') }}" required>
    @error('lokasi')<div class="text-danger">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
    <label for="harga_tiket" class="form-label">Harga Tiket</label>
    <input type="number" class="form-control" id="harga_tiket" name="harga_tiket" value="{{ old('harga_tiket', $objekWisata->harga_tiket ?? '') }}" required min="0">
    @error('harga_tiket')<div class="text-danger">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
    <label for="kapasitas_harian" class="form-label">Kapasitas Harian (Stok)</label>
    <input type="number" class="form-control" id="kapasitas_harian" name="kapasitas_harian" value="{{ old('kapasitas_harian', $objekWisata->kapasitas_harian ?? '100') }}" required min="1">
    @error('kapasitas_harian')<div class="text-danger">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
    <label for="gambar" class="form-label">Gambar Objek Wisata</label>
    <input type="file" class="form-control" id="gambar" name="gambar" {{ isset($objekWisata) ? '' : 'required' }}>
    @if(isset($objekWisata) && $objekWisata->gambar)
        <small class="text-muted">Gambar saat ini: {{ $objekWisata->gambar }}</small><br>
        <img src="{{ asset('uploads/objek_wisata/' . $objekWisata->gambar) }}" width="100" class="img-thumbnail mt-2">
    @endif
    @error('gambar')<div class="text-danger">{{ $message }}</div>@enderror
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label for="jam_buka" class="form-label">Jam Buka</label>
        <input type="time" class="form-control" id="jam_buka" name="jam_buka" value="{{ old('jam_buka', $objekWisata->jam_buka ?? '') }}" required>
        @error('jam_buka')<div class="text-danger">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6 mb-3">
        <label for="jam_tutup" class="form-label">Jam Tutup</label>
        <input type="time" class="form-control" id="jam_tutup" name="jam_tutup" value="{{ old('jam_tutup', $objekWisata->jam_tutup ?? '') }}" required>
        @error('jam_tutup')<div class="text-danger">{{ $message }}</div>@enderror
    </div>
</div>