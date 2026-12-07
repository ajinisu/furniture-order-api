<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'customer_name',
        'product_name',
        'quantity',
        'order_date',
        'has_arrival_date',
        'arrival_date',
        'shipping_date',
        'status',
        'target_month',
        'created_by',
    ];

    protected $casts = [
        'has_arrival_date' => 'boolean',
        'quantity' => 'integer',
        'status' => 'integer',
    ];
}