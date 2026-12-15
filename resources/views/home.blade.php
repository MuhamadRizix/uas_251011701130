<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dessert Delight</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body { background: #fff5f7; color: #542d3b; }
        .navbar { background: #f8b8cc; }
        .hero {
            background: linear-gradient(135deg, #ffe0e9, #f9c4d4);
            padding: 80px 20px;
            text-align: center;
        }
        .hero h1 { font-size: 45px; font-weight: bold; }
        .dessert-card {
            border: none;
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 4px 15px #ead5dc;
        }
        .dessert-card img {
            height: 220px;
            object-fit: cover;
        }
        .price { color: #c44e78; font-weight: bold; }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg">
    <div class="container">
        <a class="navbar-brand fw-bold" href="/">🍰 Dessert Delight</a>

        <div>
            <a class="btn btn-outline-dark me-2" href="#menu">Menu</a>
            <a class="btn btn-dark" href="{{ route('login') }}">Login Admin</a>
        </div>
    </div>
</nav>

<section class="hero">
    <h1>Sweet Moments, Delicious Desserts</h1>
    <p class="lead">Temukan dessert favoritmu dengan rasa yang istimewa.</p>
    <a href="#menu" class="btn btn-dark mt-3">Lihat Menu</a>
</section>

<section class="container py-5" id="menu">
    <h2 class="text-center fw-bold mb-4">Menu Dessert Kami</h2>

    <div class="row g-4">
        @forelse($desserts as $dessert)
            <div class="col-md-4">
                <div class="card dessert-card h-100">
                    <img src="{{ asset('storage/'.$dessert->gambar) }}"
                         class="card-img-top"
                         alt="{{ $dessert->nama_dessert }}">

                    <div class="card-body">
                        <span class="badge bg-danger-subtle text-danger">
                            {{ $dessert->kategori }}
                        </span>

                        <h5 class="mt-2">{{ $dessert->nama_dessert }}</h5>

                        <p>{{ $dessert->komposisi }}</p>

                        <p class="price">
                            Rp{{ number_format($dessert->harga, 0, ',', '.') }}
                        </p>

                        <a href="{{ route('dessert.show', $dessert->id) }}"
                           class="btn btn-outline-dark">
                            Detail Dessert
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center">
                <p>Belum ada menu dessert.</p>
            </div>
        @endforelse
    </div>
</section>

<footer class="text-center p-4" style="background:#f8b8cc">
    <p class="mb-1">© 2026 Dessert Delight</p>
    <p class="mb-0">Muhamad Rizix | 251011701130</p>
</footer>

</body>
</html>