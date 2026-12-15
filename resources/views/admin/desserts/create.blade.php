<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tambah Dessert</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="background:#fff5f7">

<div class="container py-5">
    <div class="card p-4 shadow">
        <h2>Tambah Menu Dessert</h2>

        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('desserts.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="mb-3">
                <label>Gambar Dessert</label>
                <input type="file" name="gambar" class="form-control" accept="image/*" required>
            </div>

            <div class="mb-3">
                <label>Nama Dessert</label>
                <input type="text" name="nama_dessert" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Komposisi</label>
                <textarea name="komposisi" class="form-control" required></textarea>
            </div>

            <div class="mb-3">
                <label>Harga</label>
                <input type="number" name="harga" class="form-control" min="0" required>
            </div>

            <div class="mb-3">
                <label>Kategori</label>
                <select name="kategori" class="form-select" required>
                    <option value="">Pilih Kategori</option>
                    <option>Cake</option>
                    <option>Pudding</option>
                    <option>Ice Cream</option>
                    <option>Donut</option>
                    <option>Cookies</option>
                    <option>Other</option>
                </select>
            </div>

            <button class="btn btn-danger">Simpan Dessert</button>
            <a href="{{ route('desserts.index') }}" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</div>

</body>
</html>