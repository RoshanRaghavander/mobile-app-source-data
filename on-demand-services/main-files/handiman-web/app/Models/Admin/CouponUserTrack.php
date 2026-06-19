<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CouponUserTrack extends Model
{
    use HasFactory;

    protected $guarded = ["id"];


    protected $casts = [
        'id'               => 'integer',
        'coupon_id'          => 'integer',
        'user_id'          => 'integer',
    ];

}
