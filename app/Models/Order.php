<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model as Eloquent;
use Illuminate\Support\Carbon;

class Order extends Eloquent
{
    protected $connection = 'mongodb';
    protected $collection = 'orders';
    protected $primaryKey = '_id';

    protected $fillable = [
        'order_id',
        'product_id',
        'user_id',
        'status',
        'total_price',
        'created_at',
        'updated_at',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'total_price' => 'float',
    ];

    protected $appends = [
        'created_at_formatted',
        'total_price_formatted',
    ];

    public $timestamps = true;

    public function getCreatedAtFormattedAttribute(): string
    {
        $dt = $this->created_at;

        if (!$dt) {
            return '-';
        }

        try {
            $dt = $dt instanceof \DateTimeInterface ? Carbon::parse($dt) : Carbon::parse((string) $dt);
        } catch (\Throwable $e) {
            return (string) $dt;
        }

        return $dt->timezone(config('app.timezone', 'UTC'))->format('M d, Y');
    }

    public function getTotalPriceFormattedAttribute(): string
    {
        $amount = (float) ($this->total_price ?? 0);
        return 'LKR ' . number_format($amount, 2);
    }
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', '_id');
    }
}
