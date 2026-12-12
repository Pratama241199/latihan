<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Transaksi</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-slate-100 min-h-screen">

<nav class="bg-white shadow px-8 py-4 flex justify-between items-center">
    <div class="flex items-center gap-8">
        <h2 class="text-xl font-bold text-blue-700">Toko Plastik</h2>

        <a href="{{ route('products.index') }}"
           class="text-gray-600 hover:text-blue-600">
            Produk
        </a>

        <a href="{{ route('transactions.index') }}"
           class="text-gray-600 hover:text-blue-600">
            Transaksi
        </a>

        <a href="{{ route('transactions.history') }}"
           class="text-blue-600 font-bold border-b-2 border-blue-600">
            Riwayat
        </a>
    </div>

    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button class="text-red-600 font-medium">
            Keluar
        </button>
    </form>
</nav>

<div class="max-w-6xl mx-auto mt-10 px-4">

    <div class="bg-white rounded-lg shadow p-5 mb-5">
        <h1 class="text-xl font-bold text-gray-800">
            🕘 Riwayat Transaksi Penjualan
        </h1>
    </div>

    <div class="bg-white rounded-lg shadow overflow-x-auto">

        <table class="w-full text-sm text-left">

            <thead class="bg-gray-100 text-gray-700">
                <tr>
                    <th class="px-5 py-4">Waktu Transaksi</th>
                    <th class="px-5 py-4">No Nota</th>
                    <th class="px-5 py-4">Daftar Item & QTY</th>
                    <th class="px-5 py-4">Total Pendapatan</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($transactions as $transaction)

                <tr class="border-t hover:bg-gray-50">

                    <td class="px-5 py-5 whitespace-nowrap">
                        {{ \Carbon\Carbon::parse($transaction->tanggal_transaksi)->format('d M Y - H:i') }}
                        WIB
                    </td>

                    <td class="px-5 py-5 text-blue-600 font-medium">
                        TRX-{{ str_pad($transaction->id, 6, '0', STR_PAD_LEFT) }}
                    </td>

                    <td class="px-5 py-5">
                        <span class="bg-yellow-100 px-3 py-2 rounded">
                            {{ $transaction->product->nama_barang ?? 'Produk tidak ditemukan' }}
                            × {{ $transaction->jumlah }}
                        </span>
                    </td>

                    <td class="px-5 py-5 font-medium whitespace-nowrap">
                        Rp {{ number_format($transaction->total_harga, 0, ',', '.') }}
                    </td>

                </tr>

                @empty

                <tr>
                    <td colspan="4" class="text-center py-10 text-gray-500">
                        Belum ada riwayat transaksi.
                    </td>
                </tr>

                @endforelse
            </tbody>

        </table>
    </div>
</div>

</body>
</html>