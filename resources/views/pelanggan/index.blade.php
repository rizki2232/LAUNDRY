@extends('layouts.app')

@section('content')
<h3>Data Pelanggan Laundry</h3>

<a href="/pelanggan/create" class="btn btn-primary mb-3">Tambah Pelanggan</a>
<a href="/pelanggan-cetak-pdf" class="btn btn-danger mb-3">Cetak PDF</a>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<table class="table table-bordered table-striped">
    <thead class="table-success">
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>No HP</th>
            <th>Alamat</th>
            <th>Jenis Layanan</th>
            <th>Berat</th>
            <th>Total Harga</th>
            <th>Aksi</th>
        </tr>
    </thead>

    <tbody>
        @foreach($pelanggans as $pelanggan)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $pelanggan->nama }}</td>
            <td>{{ $pelanggan->no_hp }}</td>
            <td>{{ $pelanggan->alamat }}</td>
            <td>{{ $pelanggan->jenis_layanan }}</td>
            <td>{{ $pelanggan->berat }} Kg</td>
            <td>Rp {{ number_format($pelanggan->total_harga, 0, ',', '.') }}</td>
            <td>
                <a href="/pelanggan/{{ $pelanggan->id }}/edit" class="btn btn-warning btn-sm">Edit</a>

                <form action="/pelanggan/{{ $pelanggan->id }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button onclick="return confirm('Yakin hapus data?')" class="btn btn-danger btn-sm">
                        Hapus
                    </button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
