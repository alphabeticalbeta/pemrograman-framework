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
}
