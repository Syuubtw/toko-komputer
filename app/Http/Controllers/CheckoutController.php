<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class CheckoutController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);
        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Keranjang kosong');
        }

        $total = array_sum(array_map(function($item) {
            return $item['price'] * $item['qty'];
        }, $cart));

        return view('checkout.index', compact('cart', 'total'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'phone' => 'required',
            'address' => 'required',
        ]);

        // Simpan data checkout ke session
        session()->put('checkout_data', $request->only(['name', 'email', 'phone', 'address']));

        return redirect()->route('checkout.payment');
    }

    public function payment()
    {
        $cart = session()->get('cart', []);
        $checkoutData = session()->get('checkout_data');

        if (!$checkoutData) {
            return redirect()->route('checkout.index');
        }

        $total = array_sum(array_map(function($item) {
            return $item['price'] * $item['qty'];
        }, $cart));

        return view('checkout.payment', compact('cart', 'total', 'checkoutData'));
    }

    public function complete(Request $request)
    {
        $cart = session()->get('cart', []);
        $checkoutData = session()->get('checkout_data');

        if (!$checkoutData) {
            return redirect()->route('checkout.index');
        }

        // Kurangi stok produk
        foreach ($cart as $id => $item) {
            $product = Product::find($id);
            if ($product) {
                $product->decrement('stock', $item['qty']);
            }
        }

        // Kosongkan cart
        session()->forget('cart');
        session()->forget('checkout_data');

        return view('checkout.success');
    }
}
