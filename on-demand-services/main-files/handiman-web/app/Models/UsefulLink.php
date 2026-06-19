<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UsefulLink extends Model
{
    use HasFactory;

    protected $casts = [
        'id'            => 'integer',
        'title'         => 'object',
        'details'       => 'object',
        'last_edit_by ' => 'integer',
        'status '       => 'integer',
    ];


    protected $guarded =["id"];
}
