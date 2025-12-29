<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Table extends Model
{
    protected $fillable = [
        'restaurant_id',
        'name',
        'floor',
        'status',
        'guests',
        'guest_name',
    ];

    public function restaurant()
    {
        return $this->belongsTo(Restaurant::class);
    }
}
