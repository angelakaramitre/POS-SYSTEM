<?php 
namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class OrderCheckoutController extends Controller
{
    public function store(Request $request, Order $order)
    {
        if ($order->status !== 'open') {
            abort(403);
        }

        // пресметка на вкупно
        $total = $order->items->sum(function ($item) {
            return $item->price * $item->quantity;
        });

        $order->update([
            'status' => 'closed',
            'total' => $total,
            'payment_type' => $request->payment_type,
            'closed_at' => now(),
        ]);

        return redirect()->route('tables.index');
    }
}

