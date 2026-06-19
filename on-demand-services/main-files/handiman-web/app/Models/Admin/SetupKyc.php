<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SetupKyc extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    protected $casts = [
        'id'    => "integer",
        'fields'    => "object",
        'slug'    => "string",
        'user_type'    => "string",
        'status' => "integer"
    ];

    public function scopeUserKyc($query) {
        return $query->where("user_type","USER")->active();
    }

    public function scopeVendorKyc($query) {
        return $query->where("user_type","VENDOR")->active();
    }

    public function scopeActive($query) {
        $query->where("status",true);
    }
}
