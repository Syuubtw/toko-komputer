<!DOCTYPE html>
<html>
<head>
    <title>Toko Komputer</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-success mb-4">
    <div class="container">
        <a class="navbar-brand" href="/">TOKO KOMPUTER</a>
        <a class="btn btn-light" href="{{ route('products.index') }}">Kelola Produk</a>
    </div>
</nav>

<div class="container">
    <h3 class="mb-4 fw-bold">🔥 Komponen Komputer Pilihan</h3>

    <div class="row">
        @foreach ($products as $product)
        <div class="col-6 col-md-3 mb-4">
            <div class="card shadow-sm">
                <img src="{{ asset('storage/'.$product->image) }}" class="card-img-top" style="height:150px; object-fit:cover;">
                <div class="card-body">
                    <h6 class="card-title">{{ $product->name }}</h6>
                    <p class="fw-bold text-success">Rp {{ number_format($product->price,0,',','.') }}</p>
                    <a href="#" class="btn btn-success btn-sm w-100">Lihat Produk</a>
                </div>
            </div>
        </div>
        @endforeach
    </div>

</div>
</body>
</html>
