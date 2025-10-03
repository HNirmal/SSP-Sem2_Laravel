<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class ProductModel extends Model
{
    protected $connection = 'mongodb'; // Explicitly use MongoDB
    protected $collection = 'product_models';

    protected $fillable = [
        'product_id',
        'model_name',
        'price',
        'stock',
        'colors',
    ];

    public function product()
    {
        return $this->belongsTo(Products::class, 'product_id', '_id');
    }
}
