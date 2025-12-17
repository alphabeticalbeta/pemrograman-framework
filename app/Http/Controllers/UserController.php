<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    // 1. Tampilkan Daftar User & Form Tambah (Satu Halaman)
    public function index()
    {
        $users = User::latest()->get();
        return view('users.index', ['users' => $users]);
    }

    // 2. Tampilkan Form Tambah User
    public function create()
    {
        return view('users.create');
    }

    // 3. Simpan User Baru
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users,email', // Email wajib unik
            'password' => 'required|min:6',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password), // Enkripsi Password
        ]);

        return back()->with('success', 'User berhasil ditambahkan!');
    }

    // 3. Tampilkan Form Edit
    public function edit($id)
    {
        $user = User::findOrFail($id);
        return view('users.edit', ['user' => $user]);
    }

    // 4. Update User
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required',
            // Cek unik email, KECUALI untuk id user ini sendiri
            'email' => 'required|email|unique:users,email,'.$id,
        ]);

        $user = User::findOrFail($id);

        // Siapkan data yang mau diupdate
        $data = [
            'name' => $request->name,
            'email' => $request->email,
        ];

        // Cek apakah user mengisi password baru?
        if ($request->filled('password')) {
            // Jika diisi, update passwordnya
            $data['password'] = Hash::make($request->password);
        }
        // Jika kosong, password lama tidak berubah

        $user->update($data);

        return redirect()->route('users.index')->with('success', 'Data user diperbarui!');
    }

    // 5. Hapus User
    public function destroy($id)
    {
        // Proteksi: Jangan hapus diri sendiri
        if ($id == Auth::id()) {
            return back()->withErrors(['error' => 'Anda tidak bisa menghapus akun yang sedang login!']);
        }

        $user = User::findOrFail($id);
        $user->delete();

        return back()->with('success', 'User berhasil dihapus!');
    }
}
