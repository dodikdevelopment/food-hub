<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'customer_name',
        'restaurant_id',
        'table_no',
        'total_amount',
        'status',
        'payment_status',
    ];

    public function restaurant()
    {
        return $this->belongsTo(Restaurant::class);
    }

    public function details()
    {
        return $this->hasMany(OrderDetail::class);
    }
}
