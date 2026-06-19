<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MyAddress extends Model
{
    use HasFactory;

    protected $guarded = ["id"];



    public function scopeAuth($query) {
        $query->where("user_id",auth()->user()->id);
    }

    protected $casts = [
        'id'           => 'integer',
        'user_id'      => 'integer',
        'address'      => 'string',
        'landmark'     => 'string',
        'address_type' => 'string',
        'mobile'       => 'string',
        'google_map'   => 'string',
    ];

}
