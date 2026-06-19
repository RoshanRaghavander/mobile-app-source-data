<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PickupdeleveryCharge extends Model
{
    use HasFactory;

    protected $guarded = ["id"];


    protected $casts = [
        'id'                      => 'integer',
        'admin_id'                => 'integer',
        'pickup_fixed_charge'     => 'double',
        'pickup_percent_charge'   => 'double',
        'delivery_fixed_charge'   => 'double',
        'delivery_percent_charge' => 'double',

    ];

}
