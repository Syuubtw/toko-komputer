<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    private function cartTotal(array $cart): int
    {
        return (int) collect($cart)->sum(fn ($item) => $item['price'] * $item['qty']);
    }

    public function index()
    {
        $cart = session()->get('cart', []);
        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Keranjang belanja masih kosong.');
        }

        $total = $this->cartTotal($cart);
        $checkoutData = session()->get('checkout_data', []);

        return view('checkout.index', compact('cart', 'total', 'checkoutData'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'required|email|max:255',
            'phone'   => 'required|string|max:30',
            'address' => 'required|string|max:500',
        ]);

        session()->put('checkout_data', $validated);

        return redirect()->route('checkout.payment');
    }

    public function payment()
    {
        $cart = session()->get('cart', []);
        $checkoutData = session()->get('checkout_data');

        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Keranjang belanja masih kosong.');
        }

        if (!$checkoutData) {
            return redirect()->route('checkout.index')->with('error', 'Lengkapi data pengiriman terlebih dahulu.');
        }

        $total = $this->cartTotal($cart);

        return view('checkout.payment', compact('cart', 'total', 'checkoutData'));
    }

    public function complete(Request $request)
    {
        $request->validate([
            'payment_method' => 'required|in:BRI,BNI,COD',
        ]);

        $cart = session()->get('cart', []);
        $checkoutData = session()->get('checkout_data');

        if (empty($cart) || !$checkoutData) {
            return redirect()->route('checkout.index')->with('error', 'Sesi checkout tidak valid.');
        }

        try {
            DB::transaction(function () use ($cart) {
                foreach ($cart as $id => $item) {
                    $product = Product::lockForUpdate()->find($id);
                    if (!$product || $product->stock < $item['qty']) {
                        throw new \RuntimeException('Stok untuk "' . ($item['name'] ?? 'produk') . '" tidak mencukupi.');
                    }
                    $product->decrement('stock', $item['qty']);
                }
            });
        } catch (\RuntimeException $e) {
            return redirect()->route('cart.index')->with('error', $e->getMessage());
        }

        $orderSummary = [
            'order_code'     => 'TS-' . strtoupper(substr(uniqid(), -6)),
            'customer'       => $checkoutData,
            'payment_method' => $request->payment_method,
            'total'          => $this->cartTotal($cart),
            'items_count'    => collect($cart)->sum('qty'),
        ];

        session()->forget(['cart', 'checkout_data']);

        return view('checkout.success', compact('orderSummary'));
    }
}
