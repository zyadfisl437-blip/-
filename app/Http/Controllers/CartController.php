<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Services\Cart;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index(Cart $cart)
    {
        return view('store.cart', [
            'cart' => $cart,
            'items' => $cart->detailedItems(),
            'subtotal' => $cart->subtotal(),
        ]);
    }

    public function add(Request $request, Cart $cart)
    {
        $data = $request->validate([
            'product_id' => ['required', 'integer'],
            'quantity' => ['nullable', 'integer', 'min:1'],
        ]);

        $product = Product::query()
            ->where('id', $data['product_id'])
            ->where('is_active', true)
            ->firstOrFail();

        $cart->add($product->id, (int) ($data['quantity'] ?? 1));

        return back()->with('success', 'تمت إضافة المنتج إلى السلة.');
    }

    public function update(Request $request, Cart $cart)
    {
        $data = $request->validate([
            'items' => ['required', 'array'],
            'items.*' => ['nullable', 'integer', 'min:0'],
        ]);

        foreach ($data['items'] as $productId => $qty) {
            $cart->set((int) $productId, (int) $qty);
        }

        return back()->with('success', 'تم تحديث السلة.');
    }

    public function remove(Request $request, Cart $cart)
    {
        $data = $request->validate([
            'product_id' => ['required', 'integer'],
        ]);

        $cart->remove((int) $data['product_id']);

        return back()->with('success', 'تم حذف المنتج من السلة.');
    }
}

