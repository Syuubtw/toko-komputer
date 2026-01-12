@extends('layouts.app')

@section('content')
<link rel="stylesheet" href="{{ asset('css/products.css') }}">

<div class="container">

    {{-- ================= HEADER ================= --}}
    <div class="page-header">
        <div>
            <h1>Semua Produk</h1>
            <p>Temukan komponen komputer terbaik pilihan Anda</p>
        </div>

        <div class="header-action">
            <form method="GET">
                <select name="category" onchange="this.form.submit()">
                    <option value="">Semua Kategori</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}"
                            {{ request('category') == $cat->id ? 'selected' : '' }}>
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </select>
            </form>

            <a href="{{ route('products.create') }}" class="btn-add">
                + Tambah Produk
            </a>
        </div>
    </div>

    {{-- ================= GRID PRODUK ================= --}}
    <div class="product-grid">
        @forelse($products as $product)

            <div class="product-card">

                {{-- GAMBAR --}}
                <div class="product-image">
                    @if($product->image)
                        <img src="{{ asset('storage/'.$product->image) }}"
                             alt="{{ $product->name }}">
                    @else
                        <img src="{{ asset('images/no-image.png') }}"
                             alt="No Image">
                    @endif
                </div>

                {{-- BODY --}}
                <div class="product-body">
                    <h3>{{ $product->name }}</h3>
                    <h4>Rp {{ number_format($product->price,0,',','.') }}</h4>
                    <p>{{ Str::limit($product->description, 80) }}</p>
                </div>

                {{-- ACTION --}}
                <div class="product-action">

                    <a href="{{ route('products.show', $product->id) }}"
                    class="btn outline blue">
                        Detail
                    </a>

                    <a href="{{ route('products.edit',$product->id) }}"
                    class="btn outline yellow">
                        Edit
                    </a>

                    <form action="{{ route('products.destroy',$product->id) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button class="btn outline red">
                            Hapus
                        </button>
                    </form>

                    <form action="{{ route('cart.add', $product->id) }}" method="POST">
                        @csrf
                        <button class="btn green">Masukkan Keranjang</button>
                    </form>


                </div>


            </div>

        @empty
            <p style="text-align:center;color:#777;">
                Produk belum tersedia
            </p>
        @endforelse
    </div>

</div>
@endsection
