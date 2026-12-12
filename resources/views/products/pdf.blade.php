<!DOCTYPE html>
<html>
<head>
    <title>Laporan Data Barang</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
        }

        h2 {
            text-align: center;
            color: #222;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 25px;
        }

        th, td {
            border: 1px solid #999;
            padding: 9px;
            text-align: left;
        }

        th {
            background-color: #e5e7eb;
            text-align: center;
        }

        .tanggal {
            text-align: center;
            font-size: 11px;
        }
    </style>
</head>
<body>

    <h2>LAPORAN DATA BARANG TOKO PLASTIK</h2>

    <p class="tanggal">
        Dicetak secara otomatis oleh sistem
    </p>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Barang</th>
                <th>Harga</th>
                <th>Stok</th>
                <th>Deskripsi</th>
            </tr>
        </thead>

        <tbody>
            @foreach($products as $key => $product)
            <tr>
                <td>{{ $key + 1 }}</td>
                <td>{{ $product->name_barang }}</td>
                <td>Rp {{ number_format($product->harga_barang, 0, ',', '.') }}</td>
                <td>{{ $product->stok_barang }}</td>
                <td>{{ $product->deskripsi_barang }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

</body>
</html>