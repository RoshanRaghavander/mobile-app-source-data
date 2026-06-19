<?php

namespace Modules\Appointment\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Appointment\Database\factories\EncounterPrescriptionBillingDetailFactory;

class EncounterPrescriptionBillingDetail extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = ['encounter_id', 'exclusive_tax', 'exclusive_tax_amount', 'total_amount'];
    protected $casts = [
        'exclusive_tax_amount' => 'double',
        'total_amount' => 'double',
        'exclusive_tax' => 'array',
    ];

    protected static function newFactory(): EncounterPrescriptionBillingDetailFactory
    {
        //return EncounterPrescriptionBillingDetailFactory::new();
    }

    public function getExclusiveTaxAttribute($value)
    {
        if (is_null($value)) {
            return [];
        }
        
        $decoded = is_string($value) ? decodeIfJson($value) : (is_array($value) ? $value : []);
        
        if (!is_array($decoded) || empty($decoded)) {
            return [];
        }
        
        $cleaned = [];
        foreach ($decoded as $tax) {
            if (empty($tax) && !is_numeric($tax)) {
                continue;
            }
            
            $cleanedTax = cleanTaxData($tax);
            
            if (is_array($cleanedTax) && 
                isset($cleanedTax['type'], $cleanedTax['value'], $cleanedTax['title']) &&
                !empty($cleanedTax['type']) && !empty($cleanedTax['title'])) {
                $cleaned[] = $cleanedTax;
            }
        }
        
        return $cleaned;
    }

    public function encounter()
    {
        return $this->belongsTo(PatientEncounter::class, 'encounter_id', 'id');
    }

}
