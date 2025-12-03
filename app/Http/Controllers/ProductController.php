<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product; // 1. Import Model

class ProductController extends Controller
{
    /**
     * Menampilkan Form Tambah Produk (GET)
     */
    public function create()
    {
        return view('products.create');
    }

    /**
     * Memproses Penyimpanan Data (POST)
     */
    public function store(Request $request)
    {
        // 2. Validasi Input
        $validated = $request->validate([
            'title' => 'required|min:3',
            'description' => 'required',
            'image' => 'required|url', // Kita pakai URL dulu biar simpel
            'button_class' => 'required',
        ]);

        // 3. Simpan ke Database
        Product::create($validated);

        // 4. Redirect kembali ke halaman depan
        return redirect('/')->with('success', 'Produk berhasil ditambahkan!');
    }

    /**
     * Menampilkan Form Edit (GET)
     */
    public function edit($id)
    {
        // Cari produk yang mau diedit
        $product = Product::findOrFail($id);

        // Tampilkan view edit dan kirim datanya
        return view('products.edit', ['product' => $product]);
    }

    /**
     * Memproses Update Data (PUT)
     */
    public function update(Request $request, $id)
    {
        // 1. Validasi (Sama seperti store)
        $validated = $request->validate([
            'title' => 'required|min:3',
            'description' => 'required',
            'image' => 'required|url',
            'button_class' => 'required',
        ]);

        // 2. Cari produk dan Update
        $product = Product::findOrFail($id);
        $product->update($validated); // <-- Bedanya di sini, pakai update()

        // 3. Redirect ke halaman detail produk tersebut
        return redirect()->route('product.detail', $id)->with('success', 'Data berhasil diperbarui!');
    }

    /**
     * Menghapus Data (DELETE)
     */
    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        $product->delete();

        return redirect('/')->with('success', 'Produk berhasil dihapus!');
    }

}
