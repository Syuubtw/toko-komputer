@extends('layouts.app')

@section('title', $product->name)

@section('content')
<div class="container">

    <nav class="breadcrumb-nav">
        <a href="{{ route('home') }}"><i class="fas fa-home me-1"></i>Beranda</a>
        <span class="sep">/</span>
        @if($product->category)
            <a href="{{ route('products.index', ['category' => $product->category->id]) }}">{{ $product->category->name }}</a>
            <span class="sep">/</span>
        @endif
        <span>{{ $product->name }}</span>
    </nav>

    <div class="product-detail-wrapper">
        {{-- GAMBAR --}}
        <div class="product-detail-img">
            @if($product->image_url)
                <img src="{{ $product->image_url }}"
                     alt="{{ $product->name }}"
                     onerror="this.style.display='none';this.nextElementSibling.style.display='flex';">
                <div class="img-placeholder lg" style="display:none;">
                    <i class="fas fa-microchip"></i>
                </div>
            @else
                <div class="img-placeholder lg">
                    <i class="fas fa-microchip"></i>
                </div>
            @endif
        </div>

        {{-- INFO --}}
        <div class="product-detail-info">
            <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-2">
                @if($product->category)
                    <span class="badge badge-blue">{{ $product->category->name }}</span>
                @endif

                @if($product->stock > 5)
                    <span class="badge badge-green"><i class="fas fa-check-circle me-1"></i> Stok Tersedia ({{ $product->stock }})</span>
                @elseif($product->stock > 0)
                    <span class="badge badge-yellow"><i class="fas fa-exclamation-triangle me-1"></i> Sisa {{ $product->stock }} Unit</span>
                @else
                    <span class="badge badge-red"><i class="fas fa-times-circle me-1"></i> Stok Habis</span>
                @endif
            </div>

            <h1 style="font-family:var(--font-head);font-size:28px;font-weight:800;margin:8px 0;">
                {{ $product->name }}
            </h1>

            <div class="product-detail-price">
                Rp {{ number_format($product->price, 0, ',', '.') }}
            </div>

            <hr style="border-color:var(--border);margin:20px 0;">

            <h6 style="font-weight:700;font-size:14px;text-transform:uppercase;letter-spacing:.4px;color:var(--text-muted);margin-bottom:10px;">
                Deskripsi Produk
            </h6>
            <p style="line-height:1.75;color:var(--text);white-space:pre-line;margin-bottom:24px;">
                {{ $product->description ?: 'Belum ada deskripsi untuk produk ini.' }}
            </p>

            {{-- ADD TO CART --}}
            <form action="{{ route('cart.add', $product) }}" method="POST" class="d-flex gap-3 flex-wrap align-items-center mb-4">
                @csrf
                <div class="qty-control">
                    <button type="button" onclick="stepQty(this, -1)">−</button>
                    <input type="number" name="qty" value="1" min="1" max="{{ max(1, $product->stock) }}">
                    <button type="button" onclick="stepQty(this, 1)">+</button>
                </div>

                <button type="submit" class="btn-primary flex-grow-1 justify-content-center" {{ $product->stock <= 0 ? 'disabled' : '' }}>
                    <i class="fas fa-cart-plus"></i>
                    {{ $product->stock > 0 ? 'Masukkan Keranjang' : 'Stok Habis' }}
                </button>
            </form>

            {{-- MANAGE ACTIONS --}}
            <div class="d-flex gap-2 flex-wrap pt-3" style="border-top:1px solid var(--border);">
                @auth
                    <a href="{{ route('products.edit', $product) }}" class="btn-warning">
                        <i class="fas fa-pen"></i> Edit Produk
                    </a>
                @endauth
                <a href="{{ route('products.index') }}" class="btn-secondary">
                    <i class="fas fa-arrow-left"></i> Kembali ke Katalog
                </a>
            </div>

            {{-- SPECS --}}
            <div class="mt-4 pt-3" style="border-top:1px solid var(--border);">
                <h6 style="font-weight:700;font-size:14px;margin-bottom:10px;">Spesifikasi Singkat</h6>
                <table class="spec-table">
                    <tr>
                        <td>Kategori</td>
                        <td>{{ $product->category->name ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td>Stok</td>
                        <td>{{ $product->stock }} unit</td>
                    </tr>
                    <tr>
                        <td>Harga Satuan</td>
                        <td class="fw-bold text-primary">Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>

    {{-- RELATED PRODUCTS --}}
    @if($relatedProducts->count())
        <div class="mt-5">
            <h3 style="font-family:var(--font-head);font-size:20px;font-weight:800;margin-bottom:18px;">
                Produk Serupa di {{ $product->category->name ?? 'Kategori Ini' }}
            </h3>
            <div class="product-grid">
                @foreach($relatedProducts as $rel)
                    <a href="{{ route('products.show', $rel) }}" class="product-card">
                        <div class="product-card-img">
                            @if($rel->image_url)
                                <img src="{{ $rel->image_url }}" alt="{{ $rel->name }}" loading="lazy"
                                     onerror="this.style.display='none';this.nextElementSibling.style.display='flex';">
                                <div class="img-placeholder" style="display:none;"><i class="fas fa-microchip"></i></div>
                            @else
                                <div class="img-placeholder"><i class="fas fa-microchip"></i></div>
                            @endif
                        </div>
                        <div class="product-card-body">
                            <div class="product-card-name">{{ $rel->name }}</div>
                            <div class="product-card-price mt-auto">Rp {{ number_format($rel->price, 0, ',', '.') }}</div>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    @endif

</div>
@endsection
