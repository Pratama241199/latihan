<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Barang</title>
</head>
<body>

    <h2>Tambah Barang</h2>

    <form action="{{ route('products.store') }}" method="POST">
        @csrf

        <label>Nama Barang</label><br>
        <input type="text" name="name_barang" required>
        <br><br>

        <label>Harga Barang</label><br>
        <input type="number" name="harga_barang" min="0" required>
        <br><br>

        <label>Stok Barang</label><br>
        <input type="number" name="stok_barang" min="0" required>
        <br><br>

        <label>Deskripsi Barang</label><br>
        <textarea name="deskripsi_barang"></textarea>
        <br><br>

        <button type="submit">Simpan Barang</button>

        <a href="{{ route('products.index') }}">Kembali</a>
    </form>

</body>
</html>