@extends('layouts.app')

@section('content')
<link rel="stylesheet" href="{{ asset('css/products.css') }}">

<div class="container">

    {{-- ================= HEADER ================= --}}
    <div class="page-header">
        <div>
            <h1>Pilih Metode Pembayaran</h1>
            <p>Pilih cara pembayaran yang Anda inginkan</p>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Metode Pembayaran</h5>
                    <form action="{{ route('checkout.complete') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="payment_method" id="bri" value="BRI" required>
                                <label class="form-check-label" for="bri">
                                    Transfer Bank BRI - 1234567890 (a.n Toko Komputer)
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="payment_method" id="bni" value="BNI">
                                <label class="form-check-label" for="bni">
                                    Transfer Bank BNI - 0987654321 (a.n Toko Komputer)
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="payment_method" id="cod" value="COD">
                                <label class="form-check-label" for="cod">
                                    Cash on Delivery (COD) - Bayar saat barang diterima
                                </label>
                            </div>
                        </div>
                        <button type="submit" class="btn green">Selesai Checkout</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Ringkasan Pesanan</h5>
                    @foreach($cart as $item)
                        <div class="d-flex justify-content-between">
                            <span>{{ $item['name'] }} ({{ $item['qty'] }})</span>
                            <span>Rp {{ number_format($item['price'] * $item['qty'], 0, ',', '.') }}</span>
                        </div>
                    @endforeach
                    <hr>
                    <div class="d-flex justify-content-between fw-bold">
                        <span>Total</span>
                        <span>Rp {{ number_format($total, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>

            <div class="card mt-3">
                <div class="card-body">
                    <h6>Data Pengiriman</h6>
                    <p><strong>{{ $checkoutData['name'] }}</strong></p>
                    <p>{{ $checkoutData['email'] }}</p>
                    <p>{{ $checkoutData['phone'] }}</p>
                    <p>{{ $checkoutData['address'] }}</p>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection
