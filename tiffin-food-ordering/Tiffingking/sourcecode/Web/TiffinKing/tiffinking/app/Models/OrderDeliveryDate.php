<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderDeliveryDate extends Model
{
    use HasFactory;
    protected $table = "order_delivery_dates";
    protected $fillable = [
        'order_id',
        'date',
        'created_at',
        'updated_at'
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}