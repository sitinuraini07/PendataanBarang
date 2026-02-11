<!DOCTYPE html>
<html>
<head>
    <title>Laporan Barang Masuk</title>
    <style>
        table { width:100%; border-collapse: collapse; }
        th, td { border:1px solid #000; padding:6px; font-size:12px; }
        th { background:#eee; }
    </style>
</head>
<body>

<h3 align="center">Laporan Barang Masuk</h3>

<table>
    <thead>
        <tr>
            <th>No</th>
            <th>Nama Barang</th>
            <th>Supplier</th>
            <th>Jumlah</th>
            <th>Tanggal Masuk</th>
        </tr>
    </thead>
    <tbody>
        @foreach($data as $d)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $d->barang->NamaBarang ?? '-' }}</td>
            <td>{{ $d->supplier->NamaSupplier ?? '-' }}</td>
            <td>{{ $d->jumlah }}</td>
            <td>{{ $d->tanggal_masuk }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

</body>
</html>
