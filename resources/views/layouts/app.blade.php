<!DOCTYPE html>
<html>
<head>
    <title>Sistem Informasi Laundry</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">
        <a class="navbar-brand" href="#">Laundry App</a>

        <div>
            <a href="/umum" class="btn btn-light btn-sm">Halaman Umum</a>

            @auth
                <a href="/dashboard" class="btn btn-light btn-sm">Dashboard</a>
                <a href="/layanan" class="btn btn-light btn-sm">Layanan</a>
                <a href="/pelanggan" class="btn btn-light btn-sm">Pelanggan</a>
                <a href="/logout" class="btn btn-danger btn-sm">Logout</a>
            @else
                <a href="/login" class="btn btn-light btn-sm">Login Admin</a>
            @endauth
        </div>
    </div>
</nav>

<div class="container mt-4">
    @yield('content')
</div>

</body>
</html>
