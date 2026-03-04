<!DOCTYPE html>
<html>
<head>
    <title>Laporan Daftar Kategori</title>
    <style>
        body { font-family: sans-serif; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #000; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        .header { text-align: center; margin-bottom: 20px; }
    </style>
</head>
<body>
    <div class="header">
        <h2>LAPORAN DAFTAR KATEGORI</h2>
        <p>Dicetak pada: {{ date('d-m-Y H:i') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Kode</th>
                <th>Nama Kategori</th>
                <th>Total Item</th>
            </tr>
        </thead>
        <tbody>
            @foreach($categories as $index => $cat)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $cat->kode }}</td>
                <td>{{ $cat->nama_kategori }}</td>
                <td>{{ $cat->items->count() }} Item</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>