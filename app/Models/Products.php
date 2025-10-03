<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class Products extends Model
{
    protected $connection = 'mongodb'; // Explicitly use MongoDB
    protected $collection = 'products';

    protected $fillable = [
        'product_name',
        'brand_name',
        'product_category',
        'description',
        'specification',
        'new_stock',
        'discount',
        'image',
        'price',
    ];

    protected $attributes = [
        'discount' => 0,
    ];

    // NO relationships to MySQL models!

    public function models()
    {
        return $this->hasMany(ProductModel::class, 'product_id', '_id');
    }
}
