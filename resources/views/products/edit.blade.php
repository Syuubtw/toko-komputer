@extends('layouts.app')

@section('title', 'Edit ' . $product->name)

@section('content')
<div class="container" style="max-width:720px;">

    <nav class="breadcrumb-nav">
        <a href="{{ route('home') }}"><i class="fas fa-home me-1"></i>Beranda</a>
        <span class="sep">/</span>
        <a href="{{ route('products.show', $product) }}">{{ $product->name }}</a>
        <span class="sep">/</span>
        <span>Edit</span>
    </nav>

    <div class="page-header">
        <div>
            <h1>Edit Produk</h1>
            <p>Perbarui data untuk <strong>{{ $product->name }}</strong></p>
        </div>
        <a href="{{ route('products.index') }}" class="btn-secondary">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>

    <div class="form-card">
        @if($errors->any())
            <div class="error-box">
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('products.update', $product) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label class="form-label" for="name">Nama Produk <span class="text-danger">*</span></label>
                <input type="text" id="name" name="name" class="form-control"
                       value="{{ old('name', $product->name) }}" required>
            </div>

            <div class="row">
                <div class="col-md-6 form-group">
                    <label class="form-label" for="category_id">Kategori <span class="text-danger">*</span></label>
                    <select id="category_id" name="category_id" class="form-control" required>
                        @foreach($categories as $c)
                            <option value="{{ $c->id }}" {{ old('category_id', $product->category_id) == $c->id ? 'selected' : '' }}>
                                {{ $c->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-3 form-group">
                    <label class="form-label" for="price">Harga (Rp) <span class="text-danger">*</span></label>
                    <input type="number" id="price" name="price" class="form-control"
                           value="{{ old('price', $product->price) }}" min="0" required>
                </div>

                <div class="col-md-3 form-group">
                    <label class="form-label" for="stock">Stok <span class="text-danger">*</span></label>
                    <input type="number" id="stock" name="stock" class="form-control"
                           value="{{ old('stock', $product->stock) }}" min="0" required>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label" for="description">Deskripsi & Spesifikasi</label>
                <textarea id="description" name="description" class="form-control" rows="4">{{ old('description', $product->description) }}</textarea>
            </div>

            <div class="form-group">
                <label class="form-label">Gambar Saat Ini</label>
                @if($product->image)
                    <div class="mb-2">
                        <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}"
                             class="rounded-3 border" style="max-height:150px;object-fit:cover;">
                    </div>
                @else
                    <p class="text-muted" style="font-size:13px;">Belum ada gambar.</p>
                @endif

                <label class="form-label mt-2" for="image">Ganti Gambar (Opsional)</label>
                <input type="file" id="image" name="image" class="form-control" accept="image/*" data-preview="imgPreview">
                <img id="imgPreview" src="#" alt="Preview Baru" class="mt-3 rounded-3 border d-none" style="max-height:180px;object-fit:cover;">
            </div>

            <div class="d-flex gap-2 pt-2">
                <button type="submit" class="btn-primary flex-grow-1 justify-content-center">
                    <i class="fas fa-check"></i> Simpan Perubahan
                </button>
                <a href="{{ route('products.index') }}" class="btn-secondary">Batal</a>
            </div>
        </form>
    </div>

</div>
@endsection
