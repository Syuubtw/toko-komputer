<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);
        $total = collect($cart)->sum(fn ($item) => $item['price'] * $item['qty']);

        return view('cart.index', compact('cart', 'total'));
    }

    public function add(Request $request, Product $product)
    {
        if ($product->stock <= 0) {
            return back()->with('error', 'Stok produk "' . $product->name . '" sedang habis.');
        }

        $cart = session()->get('cart', []);
        $currentQty = $cart[$product->id]['qty'] ?? 0;
        $addQty = max(1, (int) $request->input('qty', 1));

        if ($currentQty + $addQty > $product->stock) {
            return back()->with('error', 'Jumlah melebihi stok tersedia (' . $product->stock . ' unit).');
        }

        if (isset($cart[$product->id])) {
            $cart[$product->id]['qty'] += $addQty;
        } else {
            $cart[$product->id] = [
                'name'  => $product->name,
                'price' => $product->price,
                'image' => $product->image,
                'stock' => $product->stock,
                'qty'   => $addQty,
            ];
        }

        session()->put('cart', $cart);

        return back()->with('success', '"' . $product->name . '" ditambahkan ke keranjang!');
    }

    public function update(Request $request, Product $product)
    {
        $qty = max(1, (int) $request->input('qty', 1));

        if ($qty > $product->stock) {
            return back()->with('error', 'Stok maksimal untuk "' . $product->name . '" adalah ' . $product->stock . ' unit.');
        }

        $cart = session()->get('cart', []);

        if (isset($cart[$product->id])) {
            $cart[$product->id]['qty'] = $qty;
            $cart[$product->id]['stock'] = $product->stock;
            session()->put('cart', $cart);
        }

        return back()->with('success', 'Jumlah keranjang diperbarui.');
    }

    public function remove(Product $product)
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$product->id])) {
            unset($cart[$product->id]);
            session()->put('cart', $cart);
        }

        return back()->with('success', 'Produk dihapus dari keranjang.');
    }

    public function clear()
    {
        session()->forget('cart');
        return back()->with('success', 'Keranjang berhasil dikosongkan.');
    }
}
