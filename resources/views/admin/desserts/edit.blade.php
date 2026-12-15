<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Dessert</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="background:#fff5f7">

<div class="container py-5">
    <div class="card p-4 shadow">
        <h2>Edit Dessert</h2>

        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('desserts.update', $dessert->id) }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf
            @method('PUT')

            <div class="mb-3">
                <label>Gambar Saat Ini</label><br>
                <img src="{{ asset('storage/'.$dessert->gambar) }}"
                     width="150" class="mb-2">
                <input type="file" name="gambar" class="form-control" accept="image/*">
            </div>

            <div class="mb-3">
                <label>Nama Dessert</label>
                <input type="text" name="nama_dessert"
                       value="{{ $dessert->nama_dessert }}"
                       class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Komposisi</label>
                <textarea name="komposisi"
                          class="form-control" required>{{ $dessert->komposisi }}</textarea>
            </div>

            <div class="mb-3">
                <label>Harga</label>
                <input type="number" name="harga"
                       value="{{ $dessert->harga }}"
                       class="form-control" min="0" required>
            </div>

            <div class="mb-3">
                <label>Kategori</label>
                <select name="kategori" class="form-select" required>
                    @foreach(['Cake','Pudding','Ice Cream','Donut','Cookies','Other'] as $kategori)
                        <option value="{{ $kategori }}"
                            {{ $dessert->kategori == $kategori ? 'selected' : '' }}>
                            {{ $kategori }}
                        </option>
                    @endforeach
                </select>
            </div>

            <button class="btn btn-danger">Update Dessert</button>
            <a href="{{ route('desserts.index') }}" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</div>

</body>
</html>