<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $dessert->nama_dessert }} - Dessert Delight</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="background:#fff5f7">

<nav class="navbar p-3" style="background:#f8b8cc">
    <div class="container">
        <a href="/" class="navbar-brand fw-bold">🍰 Dessert Delight</a>
    </div>
</nav>

<div class="container py-5">
    <div class="card p-4 shadow">
        <div class="row">
            <div class="col-md-6">
                <img src="{{ asset('storage/'.$dessert->gambar) }}"
                     class="img-fluid rounded"
                     alt="{{ $dessert->nama_dessert }}">
            </div>

            <div class="col-md-6">
                <h1>{{ $dessert->nama_dessert }}</h1>

                <span class="badge bg-danger">
                    {{ $dessert->kategori }}
                </span>

                <h3 class="text-danger mt-3">
                    Rp{{ number_format($dessert->harga, 0, ',', '.') }}
                </h3>

                <h5>Komposisi</h5>
                <p>{{ $dessert->komposisi }}</p>

                <a href="/" class="btn btn-dark">Kembali ke Menu</a>
            </div>
        </div>
    </div>
</div>

</body>
</html>