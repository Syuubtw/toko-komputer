@extends('layouts.app')

@section('title', 'Tambah Produk')

@section('content')
<div class="container" style="max-width:720px;">

    <nav class="breadcrumb-nav">
        <a href="{{ route('home') }}"><i class="fas fa-home me-1"></i>Beranda</a>
        <span class="sep">/</span>
        <span>Tambah Produk</span>
    </nav>

    <div class="page-header">
        <div>
            <h1>Tambah Produk Baru</h1>
            <p>Lengkapi informasi komponen komputer yang akan dijual</p>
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

        <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="form-group">
                <label class="form-label" for="name">Nama Produk <span class="text-danger">*</span></label>
                <input type="text" id="name" name="name" class="form-control"
                       value="{{ old('name') }}" placeholder="Contoh: AMD Ryzen 5 5600" required>
            </div>

            <div class="row">
                <div class="col-md-6 form-group">
                    <label class="form-label" for="category_id">Kategori <span class="text-danger">*</span></label>
                    <select id="category_id" name="category_id" class="form-control" required>
                        <option value="">-- Pilih Kategori --</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-3 form-group">
                    <label class="form-label" for="price">Harga (Rp) <span class="text-danger">*</span></label>
                    <input type="number" id="price" name="price" class="form-control"
                           value="{{ old('price') }}" min="0" placeholder="1500000" required>
                </div>

                <div class="col-md-3 form-group">
                    <label class="form-label" for="stock">Stok <span class="text-danger">*</span></label>
                    <input type="number" id="stock" name="stock" class="form-control"
                           value="{{ old('stock', 1) }}" min="0" required>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label" for="description">Deskripsi & Spesifikasi</label>
                <textarea id="description" name="description" class="form-control" rows="4"
                          placeholder="Tuliskan detail spesifikasi, garansi, dan keunggulan produk...">{{ old('description') }}</textarea>
            </div>

            <div class="form-group">
                <label class="form-label" for="image">Gambar Produk</label>
                <input type="file" id="image" name="image" class="form-control" accept="image/*" data-preview="imgPreview">
                <small class="text-muted d-block mt-1">Format: JPG, PNG, WEBP. Maksimal 2MB.</small>
                <img id="imgPreview" src="#" alt="Preview" class="mt-3 rounded-3 border d-none" style="max-height:180px;object-fit:cover;">
            </div>

            <div class="d-flex gap-2 pt-2">
                <button type="submit" class="btn-primary flex-grow-1 justify-content-center">
                    <i class="fas fa-save"></i> Simpan Produk
                </button>
                <a href="{{ route('products.index') }}" class="btn-secondary">Batal</a>
            </div>
        </form>
    </div>

</div>
@endsection
