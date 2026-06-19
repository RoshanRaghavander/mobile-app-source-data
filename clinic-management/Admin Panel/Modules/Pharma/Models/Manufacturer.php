<?php

namespace Modules\Pharma\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Pharma\Database\factories\ManufacturerFactory;
use App\Models\User;

class Manufacturer extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = ['name', 'pharma_id'];
    
    protected static function newFactory(): ManufacturerFactory
    {
    }

    public function pharmaUser()
    {
        return $this->belongsTo(User::class, 'pharma_id')->with('clinic');
    }
}
