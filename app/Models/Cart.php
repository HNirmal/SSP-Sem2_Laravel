<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    protected $connection = 'mysql';
    protected $table = 'carts';

    protected $fillable = [
        'user_id',
        'status',
    ];

    protected $casts = [
        'user_id' => 'string', // Ensure user_id is cast to a string
    ];

    public function items()
    {
        return $this->hasMany(CartItem::class, 'cart_id');
    }
}
