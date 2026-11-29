<!DOCTYPE html>
<html lang="id" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'TechStore') | Toko Komputer</title>
    <meta name="description" content="Toko komputer terlengkap dengan produk pilihan berkualitas terbaik.">

    {{-- Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Plus+Jakarta+Sans:wght@500;700;800&display=swap" rel="stylesheet">

    {{-- Icons --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    {{-- Bootstrap 5.3 --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- Custom CSS --}}
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">

    @stack('styles')
</head>
<body>

{{-- ===================== TOPBAR ===================== --}}
<div class="topbar">
    <div class="container">
        <span><i class="fas fa-shipping-fast me-1"></i> Gratis ongkir untuk wilayah Jogja & sekitarnya</span>
        <span><i class="fas fa-headset me-1"></i> CS Online: 08:00 – 21:00</span>
    </div>
</div>

{{-- ===================== NAVBAR ===================== --}}
<nav class="navbar-main sticky-top">
    <div class="container">
        <a href="{{ route('home') }}" class="brand">
            <div class="brand-icon"><i class="fas fa-microchip"></i></div>
            <div>
                <span class="brand-name">TechStore</span>
                <span class="brand-tagline">Toko Komputer</span>
            </div>
        </a>

        <div class="nav-links">
            <a href="{{ route('home') }}" class="{{ request()->routeIs('home') || request()->routeIs('products.index') ? 'active' : '' }}">
                <i class="fas fa-th-large me-1"></i> Produk
            </a>
            @auth
                <a href="{{ route('categories.index') }}" class="{{ request()->routeIs('categories.*') ? 'active' : '' }}">
                    <i class="fas fa-tags me-1"></i> Kategori
                </a>
            @endauth
        </div>

        <div class="nav-actions">
            {{-- Search --}}
            <div class="search-bar">
                <form method="GET" action="{{ route('products.index') }}">
                    <i class="fas fa-search search-icon"></i>
                    <input type="text" name="q" placeholder="Cari produk..." value="{{ request('q') }}" autocomplete="off">
                </form>
            </div>

            {{-- Cart --}}
            @php $cartCount = collect(session('cart', []))->sum('qty'); @endphp
            <a href="{{ route('cart.index') }}" class="cart-btn">
                <i class="fas fa-shopping-cart"></i>
                @if($cartCount > 0)
                    <span class="cart-badge">{{ $cartCount }}</span>
                @endif
            </a>

            @auth
                <a href="{{ route('products.create') }}" class="btn-primary-sm">
                    <i class="fas fa-plus me-1"></i> Tambah Produk
                </a>
                <form action="{{ route('logout') }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="btn-secondary" style="padding:7px 12px;font-size:13px;" title="Logout Admin">
                        <i class="fas fa-sign-out-alt"></i>
                    </button>
                </form>
            @else
                <a href="{{ route('login') }}" class="btn-secondary" style="padding:7px 14px;font-size:13px;">
                    <i class="fas fa-lock me-1"></i> Admin
                </a>
            @endauth
        </div>

        {{-- Mobile toggle --}}
        <button class="nav-mobile-toggle" id="mobileToggle">
            <i class="fas fa-bars"></i>
        </button>
    </div>
</nav>

{{-- ===================== FLASH MESSAGES ===================== --}}
@if(session('success'))
<div class="toast-container position-fixed bottom-0 end-0 p-3" style="z-index:9999">
    <div class="toast-custom toast-success show" id="flashToast">
        <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
        <button onclick="this.parentElement.remove()" class="toast-close"><i class="fas fa-times"></i></button>
    </div>
</div>
@endif

@if(session('error'))
<div class="toast-container position-fixed bottom-0 end-0 p-3" style="z-index:9999">
    <div class="toast-custom toast-error show" id="flashToast">
        <i class="fas fa-exclamation-circle me-2"></i> {{ session('error') }}
        <button onclick="this.parentElement.remove()" class="toast-close"><i class="fas fa-times"></i></button>
    </div>
</div>
@endif

{{-- ===================== CONTENT ===================== --}}
<main class="main-content">
    @yield('content')
</main>

{{-- ===================== FOOTER ===================== --}}
<footer class="footer">
    <div class="container">
        <div class="footer-grid">
            <div class="footer-brand">
                <div class="footer-logo">
                    <div class="brand-icon sm"><i class="fas fa-microchip"></i></div>
                    <span>TechStore</span>
                </div>
                <p>Platform belanja komputer & komponen PC terlengkap dengan harga terbaik dan garansi resmi.</p>
                <div class="footer-social">
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-whatsapp"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                </div>
            </div>
            <div class="footer-links">
                <h6>Produk</h6>
                <ul>
                    <li><a href="{{ route('products.index') }}?category=">Semua Produk</a></li>
                    <li><a href="{{ route('products.create') }}">Tambah Produk</a></li>
                    <li><a href="{{ route('categories.index') }}">Kategori</a></li>
                </ul>
            </div>
            <div class="footer-links">
                <h6>Layanan</h6>
                <ul>
                    <li><a href="#">Kebijakan Privasi</a></li>
                    <li><a href="#">Syarat & Ketentuan</a></li>
                    <li><a href="#">Hubungi Kami</a></li>
                </ul>
            </div>
            <div class="footer-contact">
                <h6>Kontak</h6>
                <p><i class="fas fa-map-marker-alt me-2"></i> Jl. Komputer No.1, Yogyakarta</p>
                <p><i class="fas fa-phone me-2"></i> 0812-3456-7890</p>
                <p><i class="fas fa-envelope me-2"></i> cs@techstore.id</p>
            </div>
        </div>
        <div class="footer-bottom">
            <p>© {{ date('Y') }} TechStore — Toko Komputer. Dibuat dengan <i class="fas fa-heart text-danger"></i> menggunakan Laravel 10.</p>
        </div>
    </div>
</footer>

{{-- Bootstrap JS --}}
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('js/app.js') }}"></script>

@stack('scripts')
</body>
</html>
