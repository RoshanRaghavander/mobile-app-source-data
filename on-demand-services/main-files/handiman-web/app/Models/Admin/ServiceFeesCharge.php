<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ServiceFeesCharge extends Model
{
    use HasFactory;
    protected $guarded =["id"];

    protected $casts = [
        'id'                    => 'integer',
        'category_id'           => 'integer',
        'admin_id'              => 'integer',
        'vendor_fixed_charge'   => 'double',
        'vendor_percent_charge' => 'double',
        'user_fixed_charge'     => 'double',
        'user_percent_charge'   => 'double',
    ];


    public function category() {
        return $this->belongsTo(ServiceCategory::class);

    }
}
