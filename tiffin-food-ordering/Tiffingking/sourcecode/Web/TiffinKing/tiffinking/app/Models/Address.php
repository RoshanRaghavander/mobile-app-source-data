<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Address extends Model
{
    use HasFactory;

    protected $table = "addresses";
    protected $fillable    = ['name', 'user_id', 'address', 'area_id', 'country_code', 'phone'];
    protected $casts = [
        'id'           => 'integer',
        'user_id'      => 'integer',
        'name'         => 'string',
        'area_id'      => 'integer',
        'address'      => 'string',
        'country_code' => 'string',
        'phone'        => 'string',
    ];

    public function user()
    {
        return $this->belongsTo(User::class)->withTrashed();
    }
}