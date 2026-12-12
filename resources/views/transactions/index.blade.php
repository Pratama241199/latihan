<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transaksi Toko Plastik</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 p-6">

<div class="max-w-2xl mx-auto">

    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-blue-700">
            Transaksi Toko Plastik
        </h1>

        <a href="{{ route('products.index') }}"
           class="bg-gray-600 text-white px-4 py-2 rounded">
            Kembali ke Produk
        </a>
    </div>

    @if(session('success'))
        <div class="bg-green-100 text-green-700 p-3 mb-4 rounded">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="bg-red-100 text-red-700 p-3 mb-4 rounded">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <div class="bg-white p-6 rounded-lg shadow mb-8">

        <h2 class="text-xl font-bold mb-4">
            Input Transaksi
        </h2>

        <form action="{{ route('transactions.store') }}" method="POST">
            @csrf

            <div class="mb-4">
                <label class="block mb-2 font-medium">
                    Pilih Barang
                </label>

                <select name="product_id"
                        class="w-full border rounded p-3"
                        required>

                    <option value="">-- Pilih Barang --</option>

                    @foreach($products as $product)
                        <option value="{{ $product->id }}">
                            {{ $product->name_barang }}
                            - Rp {{ number_format($product->harga_barang, 0, ',', '.') }}
                            (Stok: {{ $product->stok_barang }})
                        </option>
                    @endforeach

                </select>
            </div>

            <div class="mb-4">
                <label class="block mb-2 font-medium">
                    Jumlah Barang
                </label>

                <input type="number"
                       name="jumlah"
                       min="1"
                       class="w-full border rounded p-3"
                       placeholder="Masukkan jumlah barang"
                       required>
            </div>

            <button type="submit"
                    class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-3 rounded w-full">
                Simpan Transaksi
            </button>

        </form>
    </div>

    <div class="bg-white p-6 rounded-lg shadow">

        <h2 class="text-xl font-bold mb-4">
            Riwayat Transaksi
        </h2>

        <div class="overflow-x-auto">

            <table class="w-full border-collapse border">

                <thead>
                    <tr class="bg-gray-200">
                        <th class="border p-3">No</th>
                        <th class="border p-3">Nama Barang</th>
                        <th class="border p-3">Jumlah</th>
                        <th class="border p-3">Harga Satuan</th>
                        <th class="border p-3">Total Harga</th>
                        <th class="border p-3">Tanggal</th>
                        <th class="border p-3">Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($transactions as $transaction)

                        <tr class="text-center">

                            <td class="border p-3">
                                {{ $loop->iteration }}
                            </td>

                            <td class="border p-3">
                                {{ $transaction->product->name_barang ?? 'Produk dihapus' }}
                            </td>

                            <td class="border p-3">
                                {{ $transaction->jumlah }}
                            </td>

                            <td class="border p-3">
                                Rp {{ number_format($transaction->harga_satuan, 0, ',', '.') }}
                            </td>

                            <td class="border p-3">
                                Rp {{ number_format($transaction->total_harga, 0, ',', '.') }}
                            </td>

                            <td class="border p-3">
                                {{ $transaction->created_at->format('d-m-Y H:i') }}
                            </td>

                            <td class="border p-3">

                                <form action="{{ route('transactions.destroy', $transaction->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Yakin ingin menghapus transaksi ini?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="bg-red-500 text-white px-3 py-1 rounded">
                                        Hapus
                                    </button>

                                </form>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="7" class="border p-4 text-center">
                                Belum ada transaksi.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

</body>
</html>