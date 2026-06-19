<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ServiceReview extends Model
{
    use HasFactory;

    protected $guarded=["id"];

    public function user(){
        return $this->belongsTo(User::class);
    }

    protected $casts = [
        'id'         => 'integer',
        'user_id'    => 'integer',
        'service_id' => 'integer',
        'review'     => 'string',
        'date'       => 'string',
        'status'     => 'integer',

    ];
}
