@extends('layouts.app')

@section('content')
<link rel="stylesheet" href="{{ asset('css/products.css') }}">

<div class="container">

    <div class="text-center py-5">
        <h1 class="text-success">✅ Checkout Berhasil!</h1>
        <p class="lead">Terima kasih telah berbelanja di Toko Komputer.</p>
        <p>Pesanan Anda sedang diproses. Kami akan mengirim konfirmasi melalui email.</p>
        <a href="{{ route('home') }}" class="btn green">Kembali Berbelanja</a>
    </div>

</div>
@endsection
