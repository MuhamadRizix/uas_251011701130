<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Data Dessert</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="background:#fff5f7">

<div class="container py-4">
    <h2>Data Menu Dessert</h2>

    <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">Dashboard</a>
    <a href="{{ route('desserts.create') }}" class="btn btn-danger">Tambah Dessert</a>
    <a href="{{ route('desserts.export') }}" class="btn btn-success">Export PDF</a>

    @if(session('success'))
        <div class="alert alert-success mt-3">
            {{ session('success') }}
        </div>
    @endif

    <div class="table-responsive mt-4">
        <table class="table table-bordered table-striped bg-white">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Gambar</th>
                    <th>Nama Dessert</th>
                    <th>Komposisi</th>
                    <th>Harga</th>
                    <th>Kategori</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @foreach($desserts as $dessert)
                    <tr>
                        <td>{{ $dessert->id }}</td>

                        <td>
                            <img src="{{ asset('storage/'.$dessert->gambar) }}"
                                 width="80">
                        </td>

                        <td>{{ $dessert->nama_dessert }}</td>
                        <td>{{ $dessert->komposisi }}</td>

                        <td>Rp{{ number_format($dessert->harga, 0, ',', '.') }}</td>

                        <td>{{ $dessert->kategori }}</td>

                        <td>
                            <a href="{{ route('desserts.edit', $dessert->id) }}"
                               class="btn btn-warning btn-sm">
                                Edit
                            </a>

                            <form action="{{ route('desserts.destroy', $dessert->id) }}"
                                  method="POST"
                                  class="d-inline"
                                  onsubmit="return confirm('Yakin ingin menghapus dessert ini?')">
                                @csrf
                                @method('DELETE')

                                <button class="btn btn-danger btn-sm">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

</body>
</html>