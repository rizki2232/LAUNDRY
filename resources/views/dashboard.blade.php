@extends('layouts.app')

@section('content')
<div class="card">
    <div class="card-body">
        <h3>Dashboard Admin</h3>
        <p>Selamat datang di Sistem Informasi Laundry.</p>

        <a href="/layanan" class="btn btn-primary">Kelola Layanan</a>
        <a href="/pelanggan" class="btn btn-success">Kelola Pelanggan</a>
    </div>
</div>
@endsection
