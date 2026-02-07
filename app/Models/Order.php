<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'table_id',
        'user_id',
        'status',
        'total',
        'payment_type',
        'closed_at',
    ];
    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function table(){
        return $this->belongsTo(Table::class);
    }
}
