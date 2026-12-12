<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Product;
use App\Models\Transaction;

class TransactionController extends Controller
{
    // Menampilkan halaman transaksi
    public function index()
    {
        $products = Product::all();

        $transactions = Transaction::with('product')
            ->latest()
            ->get();

        return view('transactions.index', compact(
            'products',
            'transactions'
        ));
    }

    // Menyimpan transaksi
    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'jumlah' => 'required|integer|min:1',
        ]);

        DB::transaction(function () use ($request) {

            $product = Product::where(
                'id',
                $request->product_id
            )->lockForUpdate()->firstOrFail();

            if ($product->stok_barang < $request->jumlah) {
                throw new \Exception(
                    'Stok barang tidak mencukupi.'
                );
            }

            $harga = $product->harga_barang;
            $total = $harga * $request->jumlah;

            Transaction::create([
                'product_id' => $product->id,
                'jumlah' => $request->jumlah,
                'harga_satuan' => $harga,
                'total_harga' => $total,
                'tanggal_transaksi' => now(),
            ]);

            $product->decrement(
                'stok_barang',
                $request->jumlah
            );
        });

        return redirect()
            ->route('transactions.index')
            ->with('success', 'Transaksi berhasil disimpan!');
    }
    // Menampilkan riwayat transaksi
    public function history()
    {
        $transactions = Transaction::with('product')
            ->orderBy('tanggal_transaksi', 'desc')
            ->get();

    return view('transactions.history', compact('transactions'));
}
    // Menghapus transaksi
    public function destroy($id)
    {
        DB::transaction(function () use ($id) {

            $transaction = Transaction::findOrFail($id);

            $transaction->product->increment(
                'stok_barang',
                $transaction->jumlah
            );

            $transaction->delete();
        });

        return redirect()
            ->route('transactions.index')
            ->with('success', 'Transaksi berhasil dihapus!');
    }
}