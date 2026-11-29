@extends('layouts.app')

@section('title', 'Katalog Produk')

@section('content')
<div class="container">

    {{-- ================= HERO BANNER ================= --}}
    <div class="hero-banner mb-4">
        <div class="hero-content">
            <span class="hero-badge"><i class="fas fa-bolt me-1"></i> Hardware & Komponen PC 2026</span>
            <h1>Bangun PC Impian Anda Dengan Komponen Terbaik</h1>
            <p>Prosesor, VGA, Motherboard, Monitor, dan aksesoris resmi bergaransi dengan harga transparan.</p>
            <div class="d-flex gap-2 flex-wrap">
                <a href="#katalog" class="btn-primary">
                    <i class="fas fa-compass"></i> Jelajahi Katalog
                </a>
                @auth
                    <a href="{{ route('products.create') }}" class="btn-secondary">
                        <i class="fas fa-plus"></i> Tambah Produk
                    </a>
                @endauth
            </div>
        </div>
        <div class="hero-stats">
            <div class="stat-item">
                <strong>{{ $products->total() }}</strong>
                <span>Produk Aktif</span>
            </div>
            <div class="stat-item">
                <strong>{{ $categories->count() }}</strong>
                <span>Kategori</span>
            </div>
            <div class="stat-item">
                <strong>100%</strong>
                <span>Garansi Resmi</span>
            </div>
        </div>
    </div>

    {{-- ================= FILTER & SORT BAR ================= --}}
    <div id="katalog" class="filter-bar justify-content-between">
        <div class="d-flex align-items-center gap-2 flex-wrap">
            <span class="filter-label"><i class="fas fa-filter me-1"></i> Kategori:</span>
            <a href="{{ route('products.index', request()->only(['q', 'sort'])) }}"
               class="filter-pill {{ !request('category') ? 'active' : '' }}">
                Semua
            </a>
            @foreach($categories as $cat)
                <a href="{{ route('products.index', array_merge(request()->only(['q', 'sort']), ['category' => $cat->id])) }}"
                   class="filter-pill {{ request('category') == $cat->id ? 'active' : '' }}">
                    {{ $cat->name }}
                    <span class="ms-1 opacity-75">({{ $cat->products_count }})</span>
                </a>
            @endforeach
        </div>

        <form method="GET" action="{{ route('products.index') }}" class="d-flex align-items-center gap-2">
            @if(request('category'))
                <input type="hidden" name="category" value="{{ request('category') }}">
            @endif
            @if(request('q'))
                <input type="hidden" name="q" value="{{ request('q') }}">
            @endif
            <select name="sort" onchange="this.form.submit()" class="form-control form-control-sm" style="width:auto;min-width:170px;">
                <option value="">Urutkan: Terbaru</option>
                <option value="price_asc" {{ request('sort') == 'price_asc' ? 'selected' : '' }}>Harga: Terendah</option>
                <option value="price_desc" {{ request('sort') == 'price_desc' ? 'selected' : '' }}>Harga: Tertinggi</option>
                <option value="name_asc" {{ request('sort') == 'name_asc' ? 'selected' : '' }}>Nama: A - Z</option>
            </select>
        </form>
    </div>

    @if(request('q'))
        <div class="d-flex align-items-center justify-content-between mb-3 px-2">
            <span class="text-muted" style="font-size:14px;">
                Menampilkan hasil untuk: <strong>"{{ request('q') }}"</strong> ({{ $products->total() }} produk)
            </span>
            <a href="{{ route('products.index', request()->only(['category', 'sort'])) }}" class="text-primary" style="font-size:13px;">
                <i class="fas fa-times me-1"></i> Reset Pencarian
            </a>
        </div>
    @endif

    {{-- ================= GRID PRODUK ================= --}}
    @if($products->count())
        <div class="product-grid">
            @foreach($products as $product)
                <article class="product-card">
                    <a href="{{ route('products.show', $product) }}" class="product-card-img">
                        @if($product->image_url)
                            <img src="{{ $product->image_url }}"
                                 alt="{{ $product->name }}"
                                 loading="lazy"
                                 onerror="this.style.display='none';this.nextElementSibling.style.display='flex';">
                            <div class="img-placeholder" style="display:none;">
                                <i class="fas fa-microchip"></i>
                            </div>
                        @else
                            <div class="img-placeholder">
                                <i class="fas fa-microchip"></i>
                            </div>
                        @endif

                        @if($product->category)
                            <span class="badge-category">{{ $product->category->name }}</span>
                        @endif

                        @if($product->stock <= 0)
                            <span class="badge-stock-low">Habis</span>
                        @elseif($product->stock <= 5)
                            <span class="badge-stock-low">Sisa {{ $product->stock }}</span>
                        @endif
                    </a>

                    <div class="product-card-body">
                        <a href="{{ route('products.show', $product) }}" class="product-card-name">
                            {{ $product->name }}
                        </a>

                        <p class="product-card-desc">
                            {{ Str::limit($product->description ?: 'Komponen komputer berkualitas tinggi dengan garansi resmi.', 85) }}
                        </p>

                        <div class="mt-auto pt-2">
                            <div class="product-card-price">
                                Rp {{ number_format($product->price, 0, ',', '.') }}
                            </div>
                            <div class="product-card-stock">
                                @if($product->stock > 5)
                                    <span class="dot"></span> Stok: {{ $product->stock }} unit
                                @elseif($product->stock > 0)
                                    <span class="dot low"></span> Stok terbatas ({{ $product->stock }})
                                @else
                                    <span class="dot empty"></span> Stok habis
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="product-card-actions">
                        <form action="{{ route('cart.add', $product) }}" method="POST" class="flex-grow-1">
                            @csrf
                            <button type="submit"
                                    class="btn-primary btn-block"
                                    style="padding:8px 12px;font-size:13px;"
                                    {{ $product->stock <= 0 ? 'disabled' : '' }}>
                                <i class="fas fa-cart-plus"></i>
                                {{ $product->stock > 0 ? 'Keranjang' : 'Habis' }}
                            </button>
                        </form>

                        @auth
                            <a href="{{ route('products.edit', $product) }}"
                               class="btn-warning"
                               style="padding:8px 10px;"
                               title="Edit Produk">
                                <i class="fas fa-pen"></i>
                            </a>

                            <form action="{{ route('products.destroy', $product) }}"
                                  method="POST"
                                  onsubmit="return confirm('Hapus produk {{ addslashes($product->name) }}?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-danger" style="padding:8px 10px;" title="Hapus Produk">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        @endauth
                    </div>
                </article>
            @endforeach
        </div>

        {{-- ================= PAGINATION ================= --}}
        <div class="mt-4 d-flex justify-content-center">
            {{ $products->links() }}
        </div>
    @else
        <div class="empty-state card">
            <div class="empty-state-icon"><i class="fas fa-box-open"></i></div>
            <h3>Produk Tidak Ditemukan</h3>
            <p>Belum ada produk yang sesuai dengan filter atau pencarian Anda saat ini.</p>
            <div class="d-flex gap-2 justify-content-center">
                <a href="{{ route('products.index') }}" class="btn-secondary">Lihat Semua Produk</a>
                <a href="{{ route('products.create') }}" class="btn-primary">
                    <i class="fas fa-plus"></i> Tambah Produk
                </a>
            </div>
        </div>
    @endif

</div>
@endsection
