@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow">
                <div class="card-header bg-warning text-dark">
                    <h5 class="mb-0">Edit Produk: {{ $product->title }}</h5>
                </div>
                <div class="card-body">

                    {{-- Perhatikan Action URL mengarah ke 'update' dengan ID produk --}}
                    <form action="{{ route('products.update', $product->id) }}" method="POST">
                        @csrf
                        @method('PUT') {{-- WAJIB: Mengubah POST menjadi PUT --}}
                        {{-- Mengambil nilai 'origin' dari URL dan menyembunyikannya di form --}}
                        <input type="hidden" name="origin" value="{{ request('origin') }}">

                        <div class="mb-3">
                            <label class="form-label">Judul Produk</label>
                            {{-- value="..." berfungsi mengisi kotak input dengan data lama --}}
                            <input type="text" name="title" class="form-control" value="{{ $product->title }}" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Deskripsi</label>
                            <textarea name="description" class="form-control" rows="3" required>{{ $product->description }}</textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">URL Gambar</label>
                            <input type="url" name="image" class="form-control" value="{{ $product->image }}" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Warna Tombol</label>
                            <select name="button_class" class="form-select">
                                {{-- Logika Ternary: Jika data lama adalah 'primary', tambahkan atribut 'selected' --}}
                                <option value="btn-primary" {{ $product->button_class == 'btn-primary' ? 'selected' : '' }}>Biru</option>
                                <option value="btn-success" {{ $product->button_class == 'btn-success' ? 'selected' : '' }}>Hijau</option>
                                <option value="btn-danger"  {{ $product->button_class == 'btn-danger' ? 'selected' : '' }}>Merah</option>
                                <option value="btn-warning" {{ $product->button_class == 'btn-warning' ? 'selected' : '' }}>Kuning</option>
                            </select>
                        </div>

                        <button type="submit" class="btn btn-warning">Update Produk</button>
                        <a href="{{ route('product.detail', $product->id) }}" class="btn btn-secondary">Batal</a>
                    </form>

                </div>
            </div>
        </div>
    </div>
</div>
@endsection
