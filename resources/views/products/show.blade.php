@extends('layouts.app')

@section('content')
<link rel="stylesheet" href="{{ asset('css/products.css') }}">

<div class="container">

    {{-- BREADCRUMB --}}
    <div style="margin-bottom:20px;font-size:14px;color:#777">
        Home / Produk / <b>{{ $product->name }}</b>
    </div>

    <div class="detail-wrapper" style="display:flex;gap:40px;align-items:flex-start">

        {{-- GAMBAR --}}
        <div style="flex:1;background:#fff;padding:25px;border-radius:12px;box-shadow:0 10px 25px rgba(0,0,0,.08)">
            <img src="{{ $product->image ? asset('storage/'.$product->image) : 'https://via.placeholder.com/600' }}"
                 style="width:100%;border-radius:10px;object-fit:contain;">
        </div>

        {{-- INFO --}}
        <div style="flex:1.3;background:#fff;padding:30px;border-radius:12px;box-shadow:0 10px 25px rgba(0,0,0,.08)">

            <h1 style="font-size:26px;margin-bottom:10px">
                {{ $product->name }}
            </h1>

            <div style="font-size:28px;font-weight:bold;color:#2ecc71;margin-bottom:10px">
                Rp {{ number_format($product->price,0,',','.') }}
            </div>

            <div style="margin-bottom:15px;color:#555">
                Stok tersedia:
                <b style="color:#000">{{ $product->stock }}</b>
            </div>

            <hr style="margin:20px 0">

            {{-- DESKRIPSI --}}
            <h3 style="margin-bottom:10px">Deskripsi Produk</h3>
            <p style="line-height:1.8;color:#444">
                {{ $product->description }}
            </p>

            {{-- ACTION --}}
            <div style="margin-top:30px;display:flex;gap:15px">

                <form action="{{ route('cart.add',$product->id) }}" method="POST">
                    @csrf
                    <button class="btn green"
                            style="padding:14px 28px;font-size:16px">
                        + Masukkan Keranjang
                    </button>
                </form>

                <a href="{{ route('products.index') }}"
                   class="btn outline"
                   style="padding:14px 26px;font-size:16px">
                    Kembali
                </a>

            </div>

        </div>

    </div>

    {{-- TAB INFO --}}
    <div style="margin-top:40px;background:#fff;padding:30px;border-radius:12px;box-shadow:0 10px 25px rgba(0,0,0,.08)">
        <h3>Spesifikasi & Informasi Tambahan</h3>

        <table style="width:100%;margin-top:15px;border-collapse:collapse">
            <tr>
                <td style="padding:10px;border-bottom:1px solid #eee;width:200px">Kategori</td>
                <td style="padding:10px;border-bottom:1px solid #eee">
                    {{ $product->category->name ?? '-' }}
                </td>
            </tr>
            <tr>
                <td style="padding:10px;border-bottom:1px solid #eee">Stok</td>
                <td style="padding:10px;border-bottom:1px solid #eee">{{ $product->stock }}</td>
            </tr>
            <tr>
                <td style="padding:10px">Harga</td>
                <td style="padding:10px">Rp {{ number_format($product->price,0,',','.') }}</td>
            </tr>
        </table>
    </div>

</div>
@endsection
