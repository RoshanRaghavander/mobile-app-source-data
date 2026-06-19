<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DeliveryArea extends Model
{
    use HasFactory;

    protected $table = "delivery_areas";
    protected $fillable = ['name', 'delivery_charge', 'status'];
    protected $casts = [
        'id'              => 'integer',
        'name'            => 'string',
        'delivery_charge' => 'decimal:6',
        'status'           => 'integer'
    ];
}