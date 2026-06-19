<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    use HasFactory;

    protected $table = "order_items";
    protected $fillable = [
        'order_id',
        'item_id',
        'item_category_id',
        'quantity',
        'discount',
        'price',
        'item_variations',
        'item_variation_total',
        'total_price',
        'instruction',
        'creator_type',
        'creator_id',
        'editor_type',
        'editor_id',
        'created_at',
        'updated_at'
    ];
    protected $casts = [
        'id'                   => 'integer',
        'order_id'             => 'integer',
        'item_id'              => 'integer',
        'item_category_id'     => 'integer',
        'quantity'             => 'integer',
        'discount'             => 'decimal:6',
        'price'                => 'decimal:6',
        'item_variations'      => 'string',
        'item_variation_total' => 'decimal:6',
        'total_price'          => 'decimal:6',
        'instruction'          => 'string',
        'creator_type'         => 'string',
        'creator_id'           => 'integer',
        'editor_type'          => 'string',
        'editor_id'            => 'integer',
        'created_at'           => 'datetime',
        'updated_at'           => 'datetime'
    ];

    public function order()
    {
        return $this->belongsTo(Order::class, 'order_id', 'id');
    }
    public function orderItem()
    {
        return $this->belongsTo(Item::class, 'item_id', 'id')->withTrashed();
    }
}