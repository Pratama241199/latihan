<!DOCTYPE html>
<html>
<head>
    <title>Data Produk</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://fonts.googleapis.com/icon?family=Material+Icons">
    <!-- CSS TAMPILAN ESTETIK -->
    <style>
        body {
            background: linear-gradient(
                135deg,
                #dbeafe,
                #f0f9ff,
                #cffafe
            );
            min-height: 100vh;
        }

        nav {
            background: rgba(255,255,255,0.9);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255,255,255,0.8);
            border-radius: 16px;
            box-shadow: 0 8px 25px rgba(30,64,175,0.08);
        }

        table {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 8px 25px rgba(30,64,175,0.08);
        }

        th {
            background: #1e40af;
            color: white;
            padding: 14px;
        }

        td {
            padding: 14px;
        }

        tbody tr:hover {
            background: #eff6ff;
            transition: 0.2s;
        }
    </style>
</head>
<body class="min-h-screen p-6 bg-gradient-to-br from-blue-100 via-slate-100 to-cyan-100">

    <!-- MENU NAVIGASI -->
    <nav class="flex justify-between items-center bg-white shadow p-4 mb-6 rounded">

        <h2 class="text-xl font-bold text-blue-700">
            Toko Plastik
        </h2>

        <div class="flex items-center gap-6">

    <!-- Tombol Item -->
    <a href="{{ route('products.index') }}"
       class="text-blue-600 font-semibold hover:text-blue-800">
        📦 Item
    </a>

    <!-- Tombol Transaksi -->
    <a href="{{ route('transactions.index') }}"
       class="text-blue-600 font-semibold hover:text-blue-800">
        🧾 Transaksi
    </a>

    <!-- Tombol Riwayat Transaksi -->
    <a href="{{ route('transactions.history') }}"
       class="text-blue-600 font-semibold hover:text-blue-800">
        🕘 Riwayat Transaksi
    </a>

    <!-- Tombol Logout -->
    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit"
            class="bg-red-500 text-white px-4 py-2 rounded">
            Logout
        </button>
    </form>

</div>
    </nav>
    @if(session('success'))
        <div class="bg-green-100 text-green-700 p-3 mb-4">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="bg-red-100 text-red-700 p-3 mb-4">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <h1 class="text-3xl font-bold mb-4">
    Data Produk
    <button onclick="toggle_modal()"
        class="bg-blue-500 text-white px-4 py-2 rounded ml-4 text-xs">
        Tambah Produk
    </button>
    
    <a href="{{ route('products.exportPdf') }}"
   class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded text-xs">
    Simpan Sebagai PDF
    </a>

</h1>

    <table class="table-auto w-full mt-5 border">
        <thead>
            <tr class="bg-gray-200">
                <th class="px-4 py-2">ID</th>
                <th class="px-4 py-2">Nama Barang</th>
                <th class="px-4 py-2">Harga Barang</th>
                <th class="px-4 py-2">Stok Barang</th>
                <th class="px-4 py-2">Deskripsi Barang</th>
                <th class="px-4 py-2">Aksi</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($products as $product)
                <tr>
                    <td class="border px-4 py-2">
                        {{ $product->id }}
                    </td>

                    <td class="border px-4 py-2">
                        {{ $product->name_barang }}
                    </td>

                    <td class="border px-4 py-2">
                        Rp {{ number_format($product->harga_barang, 0, ',', '.') }}
                    </td>

                    <td class="border px-4 py-2">
                        {{ $product->stok_barang }}
                    </td>

                    <td class="border px-4 py-2">
                        {{ $product->deskripsi_barang }}
                    </td>
                    <td class="border p-2 text-center">
                        <div class="flex items-center justify-center gap-4">
                            <a href="{{ route('products.edit', $product->id) }}"
   class="text-green-500 font-medium">
    Edit
</a>

<form action="{{ route('products.destroy', $product->id) }}"
      method="POST"
      style="display:inline;">
    @csrf
    @method('DELETE')

    <button type="submit"
        onclick="return confirm('Yakin ingin menghapus barang ini?')"
        class="text-red-500 font-medium">
        Hapus
    </button>
</form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="border px-4 py-2 text-center">
                        Belum ada data produk.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
    <div id="modal-tambah-item" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center">
        <div class="bg-white p-6 rounded-lg shadow-lg w-96">
            <h2 class="text-xl font-bold mb-4">Tambah Produk</h2>
            <form action="{{ route('products.store') }}" method="POST">
                @csrf
                <div class="mb-4">
                    <label for="name_barang" class="block text-gray-700 font-medium mb-2">Nama Barang:</label>
                    <input type="text" name="name_barang" id="name_barang" class="w-full border border-gray-300 rounded px-3 py-2" required>
                </div>
                <div class="mb-4">
                    <label for="harga_barang" class="block text-gray-700 font-medium mb-2">Harga Barang:</label>
                    <input type="number" name="harga_barang" id="harga_barang" class="w-full border border-gray-300 rounded px-3 py-2" required>
                </div>
                <div class="mb-4">
                    <label for="stok_barang" class="block text-gray-700 font-medium mb-2">Stok Barang:</label>
                    <input type="number" name="stok_barang" id="stok_barang" class="w-full border border-gray-300 rounded px-3 py-2" required>
                </div>
                <div class="mb-4">
                    <label for="deskripsi_barang" class="block text-gray-700 font-medium mb-2">Deskripsi Barang:</label>
                    <textarea name="deskripsi_barang" id="deskripsi_barang" class="w-full border border-gray-300 rounded px-3 py-2"></textarea>
                </div>
                <div class="flex justify-end gap-4">
                    <button type="button" onclick="toggle_modal()" class="bg-gray-500 text-white px-4 py-2 rounded">Batal</button>
                    <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded">Simpan</button>
                </div>
            </form>
        </div>

    </div>
    <script>
        function toggle_modal() {
            const modal = document.getElementById('modal-tambah-item');
            modal.classList.toggle('hidden');
            modal.classList.toggle('flex');
        }
    </script>
</body>
</html>