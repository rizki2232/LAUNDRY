@extends('layouts.app')

@section('content')
<h3>Data Layanan Laundry</h3>

<a href="/layanan/create" class="btn btn-primary mb-3">Tambah Layanan</a>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<table class="table table-bordered table-striped">
    <thead class="table-primary">
        <tr>
            <th>No</th>
            <th>Nama Layanan</th>
            <th>Harga</th>
            <th>Estimasi</th>
            <th>Keterangan</th>
            <th>Aksi</th>
        </tr>
    </thead>

    <tbody>
        @foreach($layanans as $layanan)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $layanan->nama_layanan }}</td>
            <td>Rp {{ number_format($layanan->harga, 0, ',', '.') }}</td>
            <td>{{ $layanan->estimasi }}</td>
            <td>{{ $layanan->keterangan }}</td>
            <td>
                <a href="/layanan/{{ $layanan->id }}/edit" class="btn btn-warning btn-sm">Edit</a>

                <form action="/layanan/{{ $layanan->id }}" method="POST" class="d-inline">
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
