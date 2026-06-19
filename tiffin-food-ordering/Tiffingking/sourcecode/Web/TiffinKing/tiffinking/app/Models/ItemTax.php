<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Model;

class ItemTax extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = "item_taxes";
    protected $fillable    = ['item_id', 'tax_id'];
    protected $casts = [
        'id'      => 'integer',
        'item_id' => 'integer',
        'tax_id'  => 'integer',
    ];

    public function tax(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Tax::class);
    }
}