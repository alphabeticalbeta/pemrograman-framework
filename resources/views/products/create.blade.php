@extends('layouts.app')

@section('content')
<div class="container py-5">
    <h2 class="mb-4">Manajemen Produk</h2>

    <div class="row">

        {{-- BAGIAN KIRI: FORMULIR TAMBAH DATA --}}
        <div class="col-md-4 mb-4">
            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Tambah Produk Baru</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('products.store') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label">Judul Produk</label>
                            <input type="text" name="title" class="form-control" placeholder="Contoh: Mobil Bekas" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Deskripsi</label>
                            <textarea name="description" class="form-control" rows="3" required></textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">URL Gambar</label>
                            <input type="url" name="image" class="form-control" placeholder="https://..." required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Warna Tombol</label>
                            <select name="button_class" class="form-select">
                                <option value="btn-primary">Biru (Primary)</option>
                                <option value="btn-success">Hijau (Success)</option>
                                <option value="btn-danger">Merah (Danger)</option>
                                <option value="btn-warning">Kuning (Warning)</option>
                            </select>
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary">Simpan Produk</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        {{-- BAGIAN KANAN: TABEL DAFTAR DATA --}}
        <div class="col-md-8">
            <div class="card shadow">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Daftar Produk</h5>
                </div>

                <div class="card-body">
                    {{-- 1. FORM PENCARIAN --}}
                    <form action="{{ route('products.create') }}" method="GET" class="mb-3">
                        <div class="input-group">
                            <input type="text" name="search" class="form-control" placeholder="Cari judul produk..." value="{{ request('search') }}">
                            <button class="btn btn-outline-secondary" type="submit">Cari</button>
                        </div>
                    </form>

                    <div class="table-responsive">
                        <table class="table table-bordered table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th width="5%">No</th>
                                    <th width="20%">Gambar</th>
                                    <th>Judul Produk</th>
                                    <th width="25%">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($products as $key => $product)
                                    <tr>
                                        {{-- Rumus Nomor Urut Pagination: (Halaman Saat Ini - 1) * Jumlah Per Halaman + Index Loop + 1 --}}
                                        <td>{{ ($products->currentPage() - 1) * $products->perPage() + $loop->iteration }}</td>

                                        <td>
                                            <img src="{{ $product->image }}" alt="Img" class="img-thumbnail" style="height: 50px;">
                                        </td>
                                        <td>
                                            <strong>{{ $product->title }}</strong>
                                            <p class="text-muted small mb-0">{{ Str::limit($product->description, 50) }}</p>
                                        </td>
                                        <td>
                                            <div class="d-flex gap-1">
                                                {{-- Tombol Edit (Tetap Sama) --}}
                                                <a href="{{ route('products.edit', ['id' => $product->id, 'origin' => 'dashboard']) }}" class="btn btn-sm btn-warning">Edit</a>

                                                {{-- Tombol Hapus (Tetap Sama) --}}
                                                <form action="{{ route('products.destroy', $product->id) }}" method="POST" onsubmit="return confirm('Yakin hapus?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center text-muted">Data tidak ditemukan.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    {{-- 2. NAVIGASI PAGINATION --}}
                    <div class="mt-3">
                        {{ $products->links() }}
                    </div>

                </div>
            </div>
        </div>

    </div>
</div>
@endsection
