@extends('layouts.app')

@section('title', 'Pembayaran')

@section('content')
<div class="container">

    {{-- STEP BAR --}}
    <div class="step-bar">
        <div class="step done">
            <span class="step-num"><i class="fas fa-check"></i></span>
            <span>Keranjang</span>
        </div>
        <div class="step-line done"></div>
        <div class="step done">
            <span class="step-num"><i class="fas fa-check"></i></span>
            <span>Pengiriman</span>
        </div>
        <div class="step-line done"></div>
        <div class="step active">
            <span class="step-num">3</span>
            <span>Pembayaran</span>
        </div>
    </div>

    <div class="page-header">
        <div>
            <h1>Pilih Metode Pembayaran</h1>
            <p>Selesaikan pesanan Anda dengan metode yang paling nyaman</p>
        </div>
        <a href="{{ route('checkout.index') }}" class="btn-secondary">
            <i class="fas fa-arrow-left"></i> Ubah Alamat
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
            <h5 class="fw-bold mb-3" style="font-family:var(--font-head);">Metode Pembayaran</h5>

            <form action="{{ route('checkout.complete') }}" method="POST">
                @csrf

                <label class="payment-option selected" onclick="selectPayment(this)">
                    <input type="radio" name="payment_method" value="BRI" checked required>
                    <div class="payment-icon" style="background:#eff6ff;color:#1d4ed8;">
                        <i class="fas fa-university"></i>
                    </div>
                    <div class="payment-label">
                        <h6>Transfer Bank BRI</h6>
                        <p>No. Rek: <strong>1234-5678-9012-345</strong> (a.n. TechStore Indonesia)</p>
                    </div>
                </label>

                <label class="payment-option" onclick="selectPayment(this)">
                    <input type="radio" name="payment_method" value="BNI">
                    <div class="payment-icon" style="background:#fff7ed;color:#c2410c;">
                        <i class="fas fa-landmark"></i>
                    </div>
                    <div class="payment-label">
                        <h6>Transfer Bank BNI</h6>
                        <p>No. Rek: <strong>0987-6543-210</strong> (a.n. TechStore Indonesia)</p>
                    </div>
                </label>

                <label class="payment-option" onclick="selectPayment(this)">
                    <input type="radio" name="payment_method" value="COD">
                    <div class="payment-icon" style="background:#f0fdf4;color:#15803d;">
                        <i class="fas fa-hand-holding-usd"></i>
                    </div>
                    <div class="payment-label">
                        <h6>Cash on Delivery (COD)</h6>
                        <p>Bayar langsung di tempat saat barang tiba di alamat Anda</p>
                    </div>
                </label>

                <button type="submit" class="btn-success btn-block mt-4" style="padding:14px;">
                    <i class="fas fa-lock"></i> Konfirmasi & Selesaikan Pesanan
                </button>
            </form>
        </div>

        <aside>
            <div class="summary-box mb-3">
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
            </div>

            <div class="card p-4">
                <h6 class="fw-bold mb-2"><i class="fas fa-map-marker-alt text-primary me-1"></i> Alamat Pengiriman</h6>
                <p class="mb-1 fw-semibold">{{ $checkoutData['name'] }}</p>
                <p class="mb-1 text-muted" style="font-size:13px;">{{ $checkoutData['email'] }} · {{ $checkoutData['phone'] }}</p>
                <p class="mb-0 text-muted" style="font-size:13px;">{{ $checkoutData['address'] }}</p>
            </div>
        </aside>
    </div>

</div>
@endsection
