@extends('layouts.app')

@section('content')
<div class="text-center mb-4">
    <h2>Sistem Informasi Laundry</h2>
    <p>Daftar layanan dan data pelanggan laundry</p>
</div>

<h4>Informasi Layanan Laundry</h4>

<div class="row">
    @foreach($layanans as $layanan)
    <div class="col-md-4 mb-3">
        <div class="card shadow-sm">
            <div class="card-body">
                <h5>{{ $layanan->nama_layanan }}</h5>
                <p>Harga: Rp {{ number_format($layanan->harga, 0, ',', '.') }}</p>
                <p>Estimasi: {{ $layanan->estimasi }}</p>
                <p>{{ $layanan->keterangan }}</p>
            </div>
        </div>
    </div>
    @endforeach
</div>

<hr>

<h4>Data Pelanggan</h4>

<table class="table table-bordered table-striped">
    <thead class="table-primary">
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>No HP</th>
            <th>Alamat</th>
            <th>Jenis Layanan</th>
            <th>Berat</th>
            <th>Total Harga</th>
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
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
