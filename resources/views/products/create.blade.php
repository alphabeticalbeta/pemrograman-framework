@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Tambah Produk Baru</h5>
                </div>
                <div class="card-body">

                    {{-- FORM DIMULAI --}}
                    <form action="{{ route('products.store') }}" method="POST">
                        @csrf {{-- WAJIB ADA: Token Keamanan --}}

                        {{-- Input Judul --}}
                        <div class="mb-3">
                            <label class="form-label">Judul Produk</label>
                            <input type="text" name="title" class="form-control" required>
                        </div>

                        {{-- Input Deskripsi --}}
                        <div class="mb-3">
                            <label class="form-label">Deskripsi</label>
                            <textarea name="description" class="form-control" rows="3" required></textarea>
                        </div>

                        {{-- Input URL Gambar --}}
                        <div class="mb-3">
                            <label class="form-label">URL Gambar</label>
                            <input type="url" name="image" class="form-control" placeholder="https://..." required>
                            <div class="form-text">Masukkan link gambar yang valid dari internet.</div>
                        </div>

                        {{-- Pilihan Warna Tombol --}}
                        <div class="mb-3">
                            <label class="form-label">Warna Tombol</label>
                            <select name="button_class" class="form-select">
                                <option value="btn-primary">Biru (Primary)</option>
                                <option value="btn-success">Hijau (Success)</option>
                                <option value="btn-danger">Merah (Danger)</option>
                                <option value="btn-warning">Kuning (Warning)</option>
                            </select>
                        </div>

                        <button type="submit" class="btn btn-primary">Simpan Produk</button>
                        <a href="{{ url('/') }}" class="btn btn-secondary">Batal</a>
                    </form>
                    {{-- FORM SELESAI --}}

                </div>
            </div>
        </div>
    </div>
</div>
@endsection
