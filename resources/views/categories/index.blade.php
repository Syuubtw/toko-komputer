@extends('layouts.app')

@section('title', 'Manajemen Kategori')

@section('content')
<div class="container">

    <nav class="breadcrumb-nav">
        <a href="{{ route('home') }}"><i class="fas fa-home me-1"></i>Beranda</a>
        <span class="sep">/</span>
        <span>Kategori</span>
    </nav>

    <div class="page-header">
        <div>
            <h1>Kategori Produk</h1>
            <p>Kelola kelompok komponen komputer untuk memudahkan pencarian</p>
        </div>
        <a href="{{ route('categories.create') }}" class="btn-primary">
            <i class="fas fa-plus"></i> Tambah Kategori
        </a>
    </div>

    @if($categories->count())
        <div class="category-grid">
            @foreach($categories as $category)
                <div class="category-card">
                    <div>
                        <a href="{{ route('products.index', ['category' => $category->id]) }}" class="category-card-name d-block">
                            {{ $category->name }}
                        </a>
                        <div class="category-card-count">
                            <i class="fas fa-box me-1"></i> {{ $category->products_count }} produk
                        </div>
                    </div>

                    <div class="category-actions">
                        <a href="{{ route('categories.edit', $category) }}" class="btn-warning" style="padding:7px 10px;" title="Edit">
                            <i class="fas fa-pen"></i>
                        </a>
                        <form action="{{ route('categories.destroy', $category) }}" method="POST"
                              onsubmit="return confirm('Hapus kategori {{ addslashes($category->name) }}? Semua produk dalam kategori ini juga akan terhapus.')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-danger" style="padding:7px 10px;" title="Hapus">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="empty-state card">
            <div class="empty-state-icon"><i class="fas fa-tags"></i></div>
            <h3>Belum Ada Kategori</h3>
            <p>Tambahkan kategori pertama Anda untuk mulai mengelompokkan produk.</p>
            <a href="{{ route('categories.create') }}" class="btn-primary">
                <i class="fas fa-plus"></i> Tambah Kategori
            </a>
        </div>
    @endif

</div>
@endsection
