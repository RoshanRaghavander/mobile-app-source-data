<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Coupon extends Model
{
    use HasFactory;

    protected $guarded = ["id"];


    protected $appends = [
        'editData',
    ];


    protected $casts = [
        'id'              => 'integer',
        'admin_id'        => 'integer',
        'code'            => 'string',
        'coupon_count'    => 'integer',
        'coupon_used'     => 'integer',
        'valid_date'      => 'string',
        'amount'          => 'double',
        'expiration_type' => 'integer',
        'status'          => 'integer',
    ];

    public function getEditDataAttribute() {
        $data = [
            'id'              => $this->id,
            'code'            => $this->code,
            'coupon_count'    => $this->coupon_count,
            'amount'          => $this->amount,
            'valid_date'      => $this->valid_date,
            'expiration_type' => $this->expiration_type,
        ];
        return json_encode($data);
    }

}
