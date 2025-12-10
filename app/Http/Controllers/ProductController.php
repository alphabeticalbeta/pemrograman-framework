<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product; // 1. Import Model

class ProductController extends Controller
{
    /**
     * Menampilkan Form Tambah Produk (GET)
     */
    public function create(Request $request)
    {
        // 1. Mulai Query Builder (belum dieksekusi)
        $query = Product::query();

        // 2. Logika Pencarian
        // Jika ada input bernama 'search' yang tidak kosong...
        if ($request->filled('search')) {
            // ...tambahkan filter WHERE title LIKE '%kata_kunci%'
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        // 3. Eksekusi dengan Pagination
        // Urutkan terbaru, lalu ambil 5 data per halaman
        // appends() berguna agar saat pindah halaman, kata kunci cari tidak hilang
        $products = $query->latest()->paginate(5)->withQueryString();

        // 4. Kirim ke View
        return view('products.create', ['products' => $products]);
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
        // 1. Validasi (Tetap sama)
        $validated = $request->validate([
            'title' => 'required|min:3',
            'description' => 'required',
            'image' => 'required|url',
            'button_class' => 'required',
        ]);

        // 2. Update Data (Tetap sama)
        $product = Product::findOrFail($id);
        $product->update($validated);

        // 3. LOGIKA REDIRECT BARU (KONDISIONAL)
        // Cek input hidden 'origin' yang kita kirim dari form
        if ($request->input('origin') == 'dashboard') {
            // Jika asalnya dari dashboard, kembalikan ke dashboard (create view)
            return redirect()->route('products.create')->with('success', 'Data berhasil diperbarui!');
        } else {
            // Default: kembalikan ke halaman detail produk
            return redirect()->route('product.detail', $id)->with('success', 'Data berhasil diperbarui!');
        }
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
