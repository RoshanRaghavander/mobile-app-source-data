<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DeliveryDays extends Model
{
    use HasFactory;

    protected $table = "delivery_days";
    protected $fillable = ['number_of_days', 'status'];
    protected $casts = [
        'id'             => 'integer',
        'number_of_days' => 'integer',
        'status'         => 'integer',
    ];
}
