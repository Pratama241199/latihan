<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Produk</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-8">

    <div class="max-w-xl mx-auto bg-white p-6 rounded-lg shadow">
        <h2 class="text-2xl font-bold mb-6">
            Edit Data Produk
        </h2>

        <form action="{{ route('products.update', $product->id) }}"
              method="POST">

            @csrf
            @method('PUT')

            <div class="mb-4">
                <label>Nama Barang</label>
                <input type="text"
                       name="name_barang"
                       value="{{ old('name_barang', $product->name_barang) }}"
                       class="w-full border p-2 rounded"
                       required>
            </div>

            <div class="mb-4">
                <label>Harga Barang</label>
                <input type="number"
                       name="harga_barang"
                       value="{{ old('harga_barang', $product->harga_barang) }}"
                       class="w-full border p-2 rounded"
                       required>
            </div>

            <div class="mb-4">
                <label>Stok Barang</label>
                <input type="number"
                       name="stok_barang"
                       value="{{ old('stok_barang', $product->stok_barang) }}"
                       class="w-full border p-2 rounded"
                       required>
            </div>

            <div class="mb-4">
                <label>Deskripsi Barang</label>
                <textarea name="deskripsi_barang"
                          class="w-full border p-2 rounded">{{ old('deskripsi_barang', $product->deskripsi_barang) }}</textarea>
            </div>

            <button type="submit"
                    class="bg-blue-500 text-white px-4 py-2 rounded">
                Simpan Perubahan
            </button>

            <a href="{{ route('products.index') }}"
               class="bg-gray-500 text-white px-4 py-2 rounded">
                Kembali
            </a>

        </form>
    </div>

</body>
</html>