<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard Dessert Delight</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="background:#fff5f7">

<nav class="navbar navbar-dark bg-dark p-3">
    <div class="container">
        <span class="navbar-brand">🍰 Dessert Delight Admin</span>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button class="btn btn-danger">Logout</button>
        </form>
    </div>
</nav>

<div class="container py-5">
    <h2>Dashboard Admin</h2>
    <p>Selamat datang, {{ auth()->user()->name }}!</p>

    <div class="row g-3 mt-3">
        <div class="col-md-4">
            <div class="card bg-danger text-white p-4">
                <h5>Total Dessert</h5>
                <h2>{{ $totalDessert }}</h2>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card bg-dark text-white p-4">
                <h5>Total Kategori</h5>
                <h2>{{ $totalKategori }}</h2>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card bg-warning p-4">
                <h5>Total Harga Menu</h5>
                <h2>Rp{{ number_format($totalHarga, 0, ',', '.') }}</h2>
            </div>
        </div>
    </div>

    <div class="mt-4">
        <a href="{{ route('desserts.index') }}" class="btn btn-dark">
            Kelola Menu Dessert
        </a>
    </div>
</div>

</body>
</html>