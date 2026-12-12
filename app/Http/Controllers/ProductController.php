<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class ProductController extends Controller
{
    // Menampilkan semua data barang
    public function index()
    {
        $products = Product::all();

        return view('products.index', compact('products'));
    }

    // Menampilkan halaman tambah barang
    public function create()
    {
        return view('products.create');
    }

    // Menyimpan data barang
    public function store(Request $request)
    {
        $data = $request->validate([
            'name_barang' => 'required|string|max:255',
            'harga_barang' => 'required|integer|min:0',
            'stok_barang' => 'required|integer|min:0',
            'deskripsi_barang' => 'nullable|string',
        ]);

        Product::create($data);

        return redirect()->route('products.index')
            ->with('success', 'Barang berhasil ditambahkan.');
    }

    // Menampilkan halaman edit barang
    public function edit(Product $product)
    {
        return view('products.edit', compact('product'));
    }

    // Memperbarui data barang
    public function update(Request $request, Product $product)
    {
        $data = $request->validate([
            'name_barang' => 'required|string|max:255',
            'harga_barang' => 'required|integer|min:0',
            'stok_barang' => 'required|integer|min:0',
            'deskripsi_barang' => 'nullable|string',
        ]);

        $product->update($data);

        return redirect()->route('products.index')
            ->with('success', 'Barang berhasil diperbarui.');
    }

    // Menghapus data barang
    public function destroy(Product $product)
    {
        $product->delete();

        return redirect()->route('products.index')
            ->with('success', 'Barang berhasil dihapus.');
    }
    
    // Export data barang ke PDF
    public function exportPdf()
{
    $products = Product::all();

    $pdf = Pdf::loadView('products.pdf', compact('products'));

    return $pdf->download('laporan-data-barang-toko-plastik.pdf');
}
}