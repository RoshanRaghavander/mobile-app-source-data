<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderItemCategory extends Model
{
    use HasFactory;

    protected $table = "order_item_categories";
    protected $fillable = [
        'order_id',
        'order_item_category_id',
    ];
    protected $casts = [
        'id'                     => 'integer',
        'order_id'               => 'integer',
        'order_item_category_id' => 'integer'
    ];

    public function order()
    {
        return $this->belongsTo(Order::class, 'order_id', 'id');
    }
    public function orderItemCategory()
    {
        return $this->belongsTo(ItemCategory::class, 'order_item_category_id', 'id');
    }
}