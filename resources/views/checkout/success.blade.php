@extends('layouts.app')

@section('title', 'Pesanan Berhasil')

@section('content')
<div class="container">
    <div class="success-wrapper card mt-3">
        <div class="success-icon">
            <i class="fas fa-check"></i>
        </div>

        <h1 style="font-family:var(--font-head);font-size:26px;font-weight:800;margin-bottom:8px;">
            Pesanan Berhasil Dibuat!
        </h1>
        <p class="text-muted mb-4">
            Terima kasih telah berbelanja di <strong>TechStore</strong>. Stok produk telah diperbarui dan pesanan Anda sedang kami proses.
        </p>

        @isset($orderSummary)
            <div class="text-start p-3 rounded-3 mb-4" style="background:var(--surface2);border:1px solid var(--border);font-size:13.5px;">
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted">Kode Pesanan</span>
                    <strong class="text-primary">{{ $orderSummary['order_code'] }}</strong>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted">Penerima</span>
                    <strong>{{ $orderSummary['customer']['name'] }}</strong>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted">Metode Pembayaran</span>
                    <strong>{{ $orderSummary['payment_method'] }}</strong>
                </div>
                <div class="d-flex justify-content-between pt-2" style="border-top:1px solid var(--border);">
                    <span class="text-muted">Total Pembayaran</span>
                    <strong class="text-success">Rp {{ number_format($orderSummary['total'], 0, ',', '.') }}</strong>
                </div>
            </div>
        @endisset

        <a href="{{ route('home') }}" class="btn-primary btn-block">
            <i class="fas fa-shopping-bag"></i> Kembali Berbelanja
        </a>
    </div>
</div>
@endsection
