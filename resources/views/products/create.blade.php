@extends('layouts.app')

@section('content')

<div class="container">
    <h3 class="mb-4">Tambah Produk Baru</h3>

    <a href="{{ route('products.index') }}" class="btn btn-secondary mb-3">Kembali</a>

    <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="mb-3">
            <label>Nama Produk</label>
            <input type="text" class="form-control" name="name" required>
        </div>

        <div class="mb-3">
            <label>Harga</label>
            <input type="number" class="form-control" name="price" required>
        </div>

        <div class="mb-3">
            <label>Stok</label>
            <input type="number" class="form-control" name="stock" required>
        </div>

        <div class="mb-3">
            <label>Kategori</label>
            <select class="form-control" name="category_id" required>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Deskripsi</label>
            <textarea name="description" class="form-control"></textarea>
        </div>

        <div class="mb-3">
            <label>Gambar Produk</label>
            <input type="file" class="form-control" name="image">
        </div>

        <button class="btn btn-success w-100">SIMPAN</button>

    </form>
</div>

@endsection
