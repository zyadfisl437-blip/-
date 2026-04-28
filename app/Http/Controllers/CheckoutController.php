<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Services\Cart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    public function index(Cart $cart)
    {
        $items = $cart->detailedItems();
        if ($items->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'السلة فارغة.');
        }

        return view('store.checkout', [
            'cart' => $cart,
            'items' => $items,
            'subtotal' => $cart->subtotal(),
            'shipping' => '0.00',
            'total' => $cart->subtotal(),
        ]);
    }

    public function place(Request $request, Cart $cart)
    {
        $items = $cart->detailedItems();
        if ($items->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'السلة فارغة.');
        }

        $data = $request->validate([
            'full_name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:50'],
            'city' => ['required', 'string', 'max:120'],
            'address' => ['required', 'string', 'max:500'],
            'notes' => ['nullable', 'string', 'max:2000'],
            'payment_method' => ['required', 'in:cod'],
        ]);

        $subtotal = $cart->subtotal();
        $shipping = '0.00';
        $total = bcadd($subtotal, $shipping, 2);

        /** @var Order $order */
        $order = DB::transaction(function () use ($request, $items, $subtotal, $shipping, $total, $data) {
            $order = Order::query()->create([
                'user_id' => $request->user()->id,
                'number' => 'ORD-'.Str::upper(Str::random(10)),
                'status' => 'pending',
                'subtotal' => $subtotal,
                'shipping' => $shipping,
                'total' => $total,
                'payment_method' => $data['payment_method'],
                'payment_status' => 'unpaid',
                'shipping_address' => [
                    'full_name' => $data['full_name'],
                    'phone' => $data['phone'],
                    'city' => $data['city'],
                    'address' => $data['address'],
                ],
                'notes' => $data['notes'] ?? null,
            ]);

            foreach ($items as $row) {
                $product = $row['product'];
                $qty = $row['quantity'];

                OrderItem::query()->create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'unit_price' => (string) $product->price,
                    'quantity' => $qty,
                    'line_total' => $row['line_total'],
                ]);
            }

            return $order;
        });

        $cart->clear();

        return redirect()->route('orders.thanks', $order)->with('success', 'تم إنشاء الطلب بنجاح.');
    }

    public function thanks(Order $order)
    {
        return view('store.thanks', ['order' => $order]);
    }
}

