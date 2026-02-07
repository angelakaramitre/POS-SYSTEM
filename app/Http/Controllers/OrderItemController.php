<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\OrderItem;
use Illuminate\Http\Request;

class OrderItemController extends Controller
{
    public function store(Request $request, Order $order)
    {
        // Проверка дали order постои и дали е open
        if ($order->status !== 'open') {
            abort(403, 'Нарачката е затворена или не постои');
        }

        $product = Product::findOrFail($request->product_id);

        $orderItem = OrderItem::where('order_id', $order->id)
            ->where('product_id', $product->id)
            ->first();

        if ($orderItem) {
            $orderItem->quantity += 1;
            $orderItem->save();
        } else {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $product->id,
                'quantity' => 1,
                'price' => $product->price
            ]);
        }

        return back();
    }

    public function increase(OrderItem $item)
    {
        $item->load('order'); // 👈 КЛУЧНО

        if ($item->order->status !== 'open') {
            abort(403, 'Нарачката е затворена');
        }

        $item->quantity++;
        $item->save();

        return back();
    }

    public function decrease(OrderItem $item)
    {
        $item->load('order'); // 👈 КЛУЧНО

        if ($item->order->status !== 'open') {
            abort(403, 'Нарачката е затворена');
        }

        if ($item->quantity > 1) {
            $item->quantity--;
            $item->save();
        } else {
            $item->delete();
        }

        return back();
    }

    public function updateQuantity(Request $request, OrderItem $item)
    {
        $item->load('order'); // 👈 КЛУЧНО

        if ($item->order->status !== 'open') {
            abort(403, 'Нарачката е затворена');
        }

        $request->validate([
            'quantity' => 'required|integer|min:0'
        ]);

        if ($request->quantity == 0) {
            $item->delete();
        } else {
            $item->quantity = $request->quantity;
            $item->save();
        }

        return back();
    }
}
