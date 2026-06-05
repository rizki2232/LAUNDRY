@extends('layouts.app')

@section('content')
<h3>Edit Data Pelanggan</h3>

<form action="/pelanggan/{{ $pelanggan->id }}" method="POST">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label>Nama Pelanggan</label>
        <input type="text" name="nama" class="form-control" value="{{ $pelanggan->nama }}" required>
    </div>

    <div class="mb-3">
        <label>No HP</label>
        <input type="text" name="no_hp" class="form-control" value="{{ $pelanggan->no_hp }}" required>
    </div>

    <div class="mb-3">
        <label>Alamat</label>
        <textarea name="alamat" class="form-control" required>{{ $pelanggan->alamat }}</textarea>
    </div>

    <div class="mb-3">
        <label>Jenis Layanan</label>
        <input type="text" name="jenis_layanan" class="form-control" value="{{ $pelanggan->jenis_layanan }}" required>
    </div>

    <div class="mb-3">
        <label>Berat / Kg</label>
        <input type="number" name="berat" class="form-control" value="{{ $pelanggan->berat }}" required>
    </div>

    <div class="mb-3">
        <label>Total Harga</label>
        <input type="number" name="total_harga" class="form-control" value="{{ $pelanggan->total_harga }}" required>
    </div>

    <button class="btn btn-primary">Update</button>
    <a href="/pelanggan" class="btn btn-secondary">Kembali</a>
</form>
@endsection
