@extends('layouts.app')

@section('content')
<h3>Edit Layanan Laundry</h3>

<form action="/layanan/{{ $layanan->id }}" method="POST">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label>Nama Layanan</label>
        <input type="text" name="nama_layanan" class="form-control" value="{{ $layanan->nama_layanan }}" required>
    </div>

    <div class="mb-3">
        <label>Harga</label>
        <input type="number" name="harga" class="form-control" value="{{ $layanan->harga }}" required>
    </div>

    <div class="mb-3">
        <label>Estimasi</label>
        <input type="text" name="estimasi" class="form-control" value="{{ $layanan->estimasi }}" required>
    </div>

    <div class="mb-3">
        <label>Keterangan</label>
        <textarea name="keterangan" class="form-control">{{ $layanan->keterangan }}</textarea>
    </div>

    <button class="btn btn-primary">Update</button>
    <a href="/layanan" class="btn btn-secondary">Kembali</a>
</form>
@endsection
