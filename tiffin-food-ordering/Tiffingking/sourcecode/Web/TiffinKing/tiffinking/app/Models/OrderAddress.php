<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderAddress extends Model
{
    use HasFactory;

    protected $table = "order_addresses";
    protected $fillable = [
        'order_id',
        'user_id',
        'name',
        'address',
        'area',
        'country_code',
        'phone',
    ];

    protected $casts = [
        'id'           => 'integer',
        'order_id'     => 'integer',
        'user_id'      => 'integer',
        'name'         => 'string',
        'address'      => 'string',
        'area'         => 'string',
        'country_code' => 'string',
        'phone'        => 'string',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class, 'order_id', 'id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id')->withTrashed();
    }
}