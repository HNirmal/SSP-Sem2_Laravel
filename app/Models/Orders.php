<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class Orders extends Model
{
    protected $connection = 'mongodb';
    protected $collection = 'orders';

    protected $fillable = [
        'order_id',
        'user_id',
        'user_name',
        'products', // array of products with quantity, price, etc.
        'total_price',
        'status',
        'shipping_info',
        'payment_method',
        'notes',
    ];
}
