<!DOCTYPE html>
<html>
<head>
    <title>Data Pelanggan Laundry</title>
    <style>
        body {
            font-family: Arial, sans-serif;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 12px;
        }

        table, th, td {
            border: 1px solid black;
        }

        th, td {
            padding: 6px;
            text-align: left;
        }

        h2 {
            text-align: center;
        }
    </style>
</head>
<body>

<h2>Laporan Data Pelanggan Laundry</h2>

<table>
    <thead>
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>No HP</th>
            <th>Alamat</th>
            <th>Layanan</th>
            <th>Berat</th>
            <th>Total</th>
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

</body>
</html>
