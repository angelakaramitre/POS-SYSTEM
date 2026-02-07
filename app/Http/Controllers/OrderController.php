<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Product;

class OrderController extends Controller
{
    public function add(Request $request)
    {
        $order = Order::findOrFail($request->order_id);
        $product = Product::findOrFail($request->product_id);

        $item = $order->items()->where('product_id', $product->id)->first();

        if ($item) {
            $item->increment('quantity');
        } else {
            $order->items()->create([
                'product_id' => $product->id,
                'quantity' => 1,
                'price' => $product->price
            ]);
        }

        $order->total = $order->items->sum(fn($i) => $i->quantity * $i->price);
        $order->save();

        return back();
    }

    public function reopen(Order $order)
{
    // ✅ TEMP ADMIN: user_id = 1
    if ($order->user_id !== 1) {
        abort(403, 'Само администратор може да ја отвори нарачката');
    }

    // ✅ Само ако е затворена
    if ($order->status !== 'closed') {
        abort(403, 'Нарачката не е затворена');
    }

    $order->status = 'open';
    $order->closed_at = null;
    $order->save();

    return redirect()
        ->route('tables.show', $order->table_id)
        ->with('success', 'Нарачката е повторно отворена');
}


}
