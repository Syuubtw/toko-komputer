@extends('layouts.app')

@section('content')

<div class="container">
    <h3 class="mb-4 fw-bold">🔥 Komponen Komputer Pilihan</h3>

    <div class="row">
        @forelse ($products as $product)
        <div class="col-6 col-md-3 mb-4">
            <div class="card shadow-sm">
                @if($product->image)
                <img src="{{ asset('storage/'.$product->image) }}" class="card-img-top" style="height:150px; object-fit:cover;">
                @else
                <img src="https://via.placeholder.com/150" class="card-img-top">
                @endif
                <div class="card-body">
                    <h6 class="card-title">{{ $product->name }}</h6>
                    <p class="fw-bold text-success">Rp {{ number_format($product->price,0,',','.') }}</p>
                </div>
            </div>
        </div>
        @empty
            <p class="text-muted">Belum ada produk ditambahkan.</p>
        @endforelse
    </div>

</div>

@endsection
