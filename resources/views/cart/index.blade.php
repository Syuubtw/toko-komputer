@extends('layouts.app')

@section('title', 'Keranjang Belanja')

@section('content')
<div class="container">

    <nav class="breadcrumb-nav">
        <a href="{{ route('home') }}"><i class="fas fa-home me-1"></i>Beranda</a>
        <span class="sep">/</span>
        <span>Keranjang Belanja</span>
    </nav>

    <div class="page-header">
        <div>
            <h1>Keranjang Belanja</h1>
            <p>Periksa kembali komponen yang akan Anda pesan</p>
        </div>
        <div class="d-flex gap-2">
            @if(count($cart) > 0)
                <form action="{{ route('cart.clear') }}" method="POST" onsubmit="return confirm('Kosongkan semua isi keranjang?')">
                    @csrf
                    <button type="submit" class="btn-danger">
                        <i class="fas fa-trash-alt"></i> Kosongkan
                    </button>
                </form>
            @endif
            <a href="{{ route('home') }}" class="btn-secondary">
                <i class="fas fa-arrow-left"></i> Lanjut Belanja
            </a>
        </div>
    </div>

    @if(count($cart) === 0)
        <div class="empty-state card">
            <div class="empty-state-icon"><i class="fas fa-shopping-cart"></i></div>
            <h3>Keranjang Masih Kosong</h3>
            <p>Yuk temukan prosesor, VGA, atau monitor terbaik untuk rakitan PC Anda!</p>
            <a href="{{ route('home') }}" class="btn-primary">
                <i class="fas fa-compass"></i> Mulai Belanja
            </a>
        </div>
    @else
        <div class="cart-layout">
            {{-- ITEMS --}}
            <div>
                @foreach($cart as $id => $item)
                    <div class="cart-item">
                        <a href="{{ route('products.show', $id) }}" class="cart-item-img">
                            @if(!empty($item['image']))
                                @php
                                    $cartImg = file_exists(public_path('images/' . $item['image']))
                                        ? asset('images/' . $item['image'])
                                        : asset('storage/' . $item['image']);
                                @endphp
                                <img src="{{ $cartImg }}" alt="{{ $item['name'] }}"
                                     onerror="this.style.display='none';this.nextElementSibling.style.display='flex';">
                                <div class="img-placeholder sm" style="display:none;"><i class="fas fa-microchip"></i></div>
                            @else
                                <div class="img-placeholder sm"><i class="fas fa-microchip"></i></div>
                            @endif
                        </a>

                        <div class="cart-item-info">
                            <a href="{{ route('products.show', $id) }}" class="cart-item-name d-block">
                                {{ $item['name'] }}
                            </a>
                            <div class="cart-item-price">
                                Rp {{ number_format($item['price'], 0, ',', '.') }} / unit
                            </div>
                        </div>

                        <form action="{{ route('cart.update', $id) }}" method="POST" class="d-flex align-items-center gap-2">
                            @csrf
                            <div class="qty-control">
                                <button type="button" onclick="stepQty(this, -1, true)">−</button>
                                <input type="number" name="qty" value="{{ $item['qty'] }}" min="1"
                                       max="{{ $item['stock'] ?? 99 }}" onchange="this.form.submit()">
                                <button type="button" onclick="stepQty(this, 1, true)">+</button>
                            </div>
                        </form>

                        <div class="cart-item-total">
                            Rp {{ number_format($item['price'] * $item['qty'], 0, ',', '.') }}
                        </div>

                        <form action="{{ route('cart.remove', $id) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn-danger" style="padding:8px 10px;" title="Hapus item">
                                <i class="fas fa-times"></i>
                            </button>
                        </form>
                    </div>
                @endforeach
            </div>

            {{-- SUMMARY --}}
            <aside class="summary-box">
                <h4>Ringkasan Belanja</h4>

                <div class="summary-row">
                    <span>Total Barang</span>
                    <span>{{ collect($cart)->sum('qty') }} unit</span>
                </div>
                <div class="summary-row">
                    <span>Ongkos Kirim</span>
                    <span class="text-success fw-semibold">Gratis</span>
                </div>

                <div class="summary-row total">
                    <span>Total Bayar</span>
                    <span>Rp {{ number_format($total, 0, ',', '.') }}</span>
                </div>

                <a href="{{ route('checkout.index') }}" class="btn-primary btn-block mt-3">
                    Lanjut ke Checkout <i class="fas fa-arrow-right"></i>
                </a>
            </aside>
        </div>
    @endif

</div>
@endsection
