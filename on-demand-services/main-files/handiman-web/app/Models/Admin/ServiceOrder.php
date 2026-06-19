<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ServiceOrder extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    protected $casts = [
        'id'               => 'integer',
        'user_id'          => 'integer',
        'order_id'         => 'string',
        'name'             => 'string',
        'phone'            => 'string',
        'type_address'     => 'string',
        'delivery_address' => 'string',
        'schedule_date'    => 'string',
        'schedule_time'    => 'string',
        'total'            => 'string',
        'subtotal'         => 'string',
        'coupon_code'      => 'string',
        'coupon_discount'  => 'string',
        'main_balance'     => 'string',
        'payment_type'     => 'string',
        'status'           => 'integer',

    ];

}
