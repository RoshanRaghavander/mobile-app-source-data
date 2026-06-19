<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Faq extends Model
{
    use HasFactory;

    protected $table = "faqs";
    protected $fillable = ['question', 'answer', 'status', 'sort'];
    protected $casts = [
        'id'       => 'integer',
        'question' => 'string',
        'answer'   => 'string',
        'status'   => 'integer',
        'sort'     => 'integer'
    ];
}