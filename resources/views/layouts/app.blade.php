<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Toko Komputer</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            background: #f5f7fa;
        }

        /* CARD */
        .card-premium {
            border-radius: 22px;
            border: none;
            transition: .35s ease;
            overflow: hidden;
            background: #fff;
        }

        .card-premium:hover {
            transform: translateY(-10px);
            box-shadow: 0 30px 60px rgba(0,0,0,.18);
        }

        /* IMAGE */
        .card-premium img {
            height: 190px;
            object-fit: cover;
            transition: .4s;
        }

        .card-premium:hover img {
            transform: scale(1.1);
        }

        /* BADGE */
        .badge-stock {
            position: absolute;
            top: 14px;
            left: 14px;
            background: #03ac0e;
            color: white;
            padding: 6px 14px;
            border-radius: 50px;
            font-size: 12px;
            font-weight: 600;
        }

        /* PRICE */
        .price {
            color: #03ac0e;
            font-weight: 700;
            font-size: 15px;
        }

        /* CART BUTTON */
        .btn-cart {
            background: linear-gradient(135deg, #03ac0e, #02950c);
            color: white;
            border-radius: 50px;
            padding: 6px 14px;
            font-size: 13px;
            transition: .25s;
        }

        .btn-cart:hover {
            background: linear-gradient(135deg, #02950c, #017a08);
            transform: scale(1.05);
        }

        /* DESC */
        .line-clamp {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        </style>

</head>
<body>

<nav class="navbar navbar-tokped py-3 mb-4">
    <div class="container d-flex justify-content-between align-items-center">
        <span class="text-white fw-bold fs-5">TOKO KOMPUTER</span>

        <div class="d-flex gap-2">
            <a href="{{ route('cart.index') }}" class="btn btn-light rounded-pill fw-semibold position-relative">
                🛒 Lihat Keranjang
                @php
                    $cartCount = collect(session('cart', []))->sum('qty');
                @endphp
                @if($cartCount > 0)
                    <span class="badge bg-danger position-absolute top-0 start-100 translate-middle badge rounded-pill">
                        {{ $cartCount }}
                    </span>
                @endif
            </a>
        </div>
    </div>
</nav>

<div class="container mb-5">
    @yield('content')
</div>

</body>
</html>
