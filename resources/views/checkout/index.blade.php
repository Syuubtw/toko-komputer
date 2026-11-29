@extends('layouts.app')

@section('title', 'Checkout - Data Pengiriman')

@section('content')
<div class="container">

    {{-- STEP BAR --}}
    <div class="step-bar">
        <div class="step done">
            <span class="step-num"><i class="fas fa-check"></i></span>
            <span>Keranjang</span>
        </div>
        <div class="step-line done"></div>
        <div class="step active">
            <span class="step-num">2</span>
            <span>Pengiriman</span>
        </div>
        <div class="step-line"></div>
        <div class="step">
            <span class="step-num">3</span>
            <span>Pembayaran</span>
        </div>
    </div>

    <div class="page-header">
        <div>
            <h1>Data Pengiriman</h1>
            <p>Lengkapi alamat penerima untuk pengiriman pesanan Anda</p>
        </div>
        <a href="{{ route('cart.index') }}" class="btn-secondary">
            <i class="fas fa-arrow-left"></i> Kembali ke Keranjang
        </a>
    </div>

    @if($errors->any())
        <div class="error-box">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="checkout-layout">
        <div class="form-card">
            <h5 class="fw-bold mb-4" style="font-family:var(--font-head);">Informasi Penerima</h5>
            <form action="{{ route('checkout.store') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label class="form-label" for="name">Nama Lengkap <span class="text-danger">*</span></label>
                    <input type="text" id="name" name="name" class="form-control"
                           value="{{ old('name', $checkoutData['name'] ?? '') }}" placeholder="Contoh: Budi Santoso" required>
                </div>

                <div class="row">
                    <div class="col-md-6 form-group">
                        <label class="form-label" for="email">Email <span class="text-danger">*</span></label>
                        <input type="email" id="email" name="email" class="form-control"
                               value="{{ old('email', $checkoutData['email'] ?? '') }}" placeholder="nama@email.com" required>
                    </div>
                    <div class="col-md-6 form-group">
                        <label class="form-label" for="phone">Nomor WhatsApp / Telepon <span class="text-danger">*</span></label>
                        <input type="text" id="phone" name="phone" class="form-control"
                               value="{{ old('phone', $checkoutData['phone'] ?? '') }}" placeholder="0812xxxxxxxx" required>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label" for="address">Alamat Lengkap Pengiriman <span class="text-danger">*</span></label>
                    <textarea id="address" name="address" class="form-control" rows="3"
                              placeholder="Nama jalan, nomor rumah, RT/RW, kecamatan, kota, kode pos" required>{{ old('address', $checkoutData['address'] ?? '') }}</textarea>
                </div>

                <button type="submit" class="btn-primary btn-block mt-2">
                    Lanjut ke Pembayaran <i class="fas fa-arrow-right"></i>
                </button>
            </form>
        </div>

        <aside class="summary-box">
            <h4>Ringkasan Pesanan</h4>
            @foreach($cart as $item)
                <div class="summary-row">
                    <span>{{ $item['name'] }} <small class="text-muted">×{{ $item['qty'] }}</small></span>
                    <span class="fw-semibold text-dark">Rp {{ number_format($item['price'] * $item['qty'], 0, ',', '.') }}</span>
                </div>
            @endforeach
            <div class="summary-row total">
                <span>Total Bayar</span>
                <span>Rp {{ number_format($total, 0, ',', '.') }}</span>
            </div>
        </aside>
    </div>

</div>
@endsection
