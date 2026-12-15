<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Dessert</title>

    <style>
        body { font-family: sans-serif; font-size: 12px; }
        h2 { text-align: center; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid black; padding: 8px; }
        th { background: #f8b8cc; }
    </style>
</head>
<body>

<h2>LAPORAN DATA MENU DESSERT</h2>
<p>Dessert Delight</p>
<p>NIM: 251011701130</p>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Nama Dessert</th>
            <th>Komposisi</th>
            <th>Harga</th>
            <th>Kategori</th>
        </tr>
    </thead>

    <tbody>
        @foreach($desserts as $dessert)
            <tr>
                <td>{{ $dessert->id }}</td>
                <td>{{ $dessert->nama_dessert }}</td>
                <td>{{ $dessert->komposisi }}</td>
                <td>Rp{{ number_format($dessert->harga, 0, ',', '.') }}</td>
                <td>{{ $dessert->kategori }}</td>
            </tr>
        @endforeach
    </tbody>
</table>

</body>
</html>