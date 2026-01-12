@extends('layouts.app')

@section('content')
<link rel="stylesheet" href="{{ asset('css/products.css') }}">

<div class="container">

    {{-- ================= HEADER ================= --}}
    <div class="page-header">
        <div>
            <h1>Keranjang Belanja</h1>
            <p>Produk yang Anda pilih untuk dibeli</p>
        </div>

        <div class="header-action">
            <a href="{{ route('home') }}" class="btn-add">
                ← Lanjut Belanja
            </a>
        </div>
    </div>

    {{-- ================= CART ITEMS ================= --}}
    @if(count($cart) == 0)
        <div class="text-center py-5">
            <h3 class="text-muted">Keranjang masih kosong</h3>
            <p class="text-muted">Tambahkan produk ke keranjang untuk melanjutkan</p>
            <a href="{{ route('home') }}" class="btn-add">Mulai Belanja</a>
        </div>
    @else
        <div class="product-grid">
            @foreach($cart as $id => $item)
                <div class="product-card">

                    {{-- GAMBAR --}}
                    <div class="product-image">
                        @if($item['image'])
                            <img src="{{ asset('storage/'.$item['image']) }}"
                                 alt="{{ $item['name'] }}">
                        @else
                            <img src="{{ asset('images/no-image.png') }}"
                                 alt="No Image">
                        @endif
                    </div>

                    {{-- BODY --}}
                    <div class="product-body">
                        <h3>{{ $item['name'] }}</h3>
                        <h4>Rp {{ number_format($item['price'],0,',','.') }}</h4>
                        <p>Jumlah: {{ $item['qty'] }}</p>
                        <p>Total: Rp {{ number_format($item['price'] * $item['qty'],0,',','.') }}</p>
                    </div>

                    {{-- ACTION --}}
                    <div class="product-action">
                        <form action="{{ route('cart.update', $id) }}" method="POST" class="d-inline">
                            @csrf
                            <input type="number" name="qty" value="{{ $item['qty'] }}" min="1" onchange="this.form.submit()" style="width: 60px; padding: 4px;">
                        </form>

                        <form action="{{ route('cart.remove', $id) }}" method="POST" class="d-inline">
                            @csrf
                            <button class="btn outline red">Hapus</button>
                        </form>
                    </div>

                </div>
            @endforeach
        </div>

        {{-- TOTAL --}}
        <div class="mt-4 p-4 bg-white rounded-3 shadow-sm">
            <h4>Total Pembayaran: Rp {{ number_format(array_sum(array_map(function($item) { return $item['price'] * $item['qty']; }, $cart)),0,',','.') }}</h4>
            <a href="{{ route('checkout.index') }}" class="btn green mt-3">Check out</a>
        </div>
    @endif

</div>
@endsection
