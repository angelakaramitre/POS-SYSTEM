<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Table;
use App\Models\Product;
use App\Models\Order;

class TableController extends Controller
{
    public function index()
    {
        $tables = Table::where('active', true)
            ->with(['orders' => function ($q) {
            $q->where('status', 'open');
    }])
    ->get();

        return view('tables.index', compact('tables'));
    }

    public function show(Table $table)
    {
        $products = Product::where('active',  true)->get();

        $order = Order::firstOrCreate(
            [
                'table_id' => $table->id,
                'status' => 'open'
            ],
            [
                'user_id' =>  1
            ]
        );

        $orderItems = $order->items()->with('product', 'order')->get();

        $total = $orderItems->sum(function ($item){
            return $item->price*$item->quantity;
        });

        return view('tables.show', compact('table', 'products', 'order', 'orderItems', 'total'));
    }
}
