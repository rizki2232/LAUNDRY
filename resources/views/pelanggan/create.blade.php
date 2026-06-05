@extends('layouts.app')

@section('content')
<h3>Tambah Data Pelanggan</h3>

<form action="/pelanggan" method="POST">
    @csrf

    <div class="mb-3">
        <label>Nama Pelanggan</label>
        <input type="text" name="nama" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>No HP</label>
        <input type="text" name="no_hp" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Alamat</label>
        <textarea name="alamat" class="form-control" required></textarea>
    </div>

    <div class="mb-3">
        <label>Jenis Layanan</label>
        <input type="text" name="jenis_layanan" class="form-control" placeholder="Contoh: Cuci Kering" required>
    </div>

    <div class="mb-3">
        <label>Berat / Kg</label>
        <input type="number" name="berat" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Total Harga</label>
        <input type="number" name="total_harga" class="form-control" required>
    </div>

    <button class="btn btn-primary">Simpan</button>
    <a href="/pelanggan" class="btn btn-secondary">Kembali</a>
</form>
@endsection
