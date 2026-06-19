<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StateByCategory extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    protected $fillable=[
    'category_id',
    'state_id',
    ];

}
