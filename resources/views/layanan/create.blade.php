@extends('layouts.app')

@section('content')
<h3>Tambah Layanan Laundry</h3>

<form action="/layanan" method="POST">
    @csrf

    <div class="mb-3">
        <label>Nama Layanan</label>
        <input type="text" name="nama_layanan" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Harga</label>
        <input type="number" name="harga" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Estimasi</label>
        <input type="text" name="estimasi" class="form-control" placeholder="Contoh: 2 Hari" required>
    </div>

    <div class="mb-3">
        <label>Keterangan</label>
        <textarea name="keterangan" class="form-control"></textarea>
    </div>

    <button class="btn btn-primary">Simpan</button>
    <a href="/layanan" class="btn btn-secondary">Kembali</a>
</form>
@endsection
