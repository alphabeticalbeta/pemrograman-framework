@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row">
        {{-- Kolom Kiri: Gambar --}}
        <div class="col-md-6 mb-4">
            <img src="{{ $product->image }}" alt="{{ $product->title }}" class="img-fluid rounded shadow-sm w-100">
        </div>

        {{-- Kolom Kanan: Informasi --}}
        <div class="col-md-6">
            <h1 class="fw-bold">{{ $product->title }}</h1>
            <p class="text-muted mb-4">Diposting pada: {{ $product->created_at->format('d M Y') }}</p>

            <h4 class="mb-3">Deskripsi Produk</h4>
            <p class="lead text-secondary">
                {{ $product->description }}
            </p>

            <hr class="my-4">

                <div class="d-flex gap-2">
                <button class="btn {{ $product->button_class }} btn-lg" type="button">Beli Sekarang</button>
                <a href="{{ url('/') }}" class="btn btn-outline-secondary btn-lg">Kembali</a>

                {{-- Spacer agar tombol admin agak minggir (Opsional) --}}
                <div class="ms-auto"></div>

                {{-- TOMBOL EDIT --}}
                <a href="{{ route('products.edit', ['id' => $product->id, 'origin' => 'detail']) }}" class="btn btn-warning btn-lg">Edit</a>

                {{-- TOMBOL HAPUS (Harus pakai Form untuk keamanan) --}}
                <form action="{{ route('products.destroy', $product->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus produk ini?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-lg">Hapus</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
