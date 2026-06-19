<?php

namespace Modules\Appointment\Models;

use App\Models\BaseModel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class EncounterTestCase extends BaseModel
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'encounter_test_cases';

    protected $fillable = [
        'encounter_id',
        'type',
        'test_case_id',
        'package_id',
        'lab_id',
        'labortarist_id',
        'price',
        'discount',
        'tax',

        'payment_status',
        'test_case_status',
        'lab_report',
        'remarks'
    ];

    protected $appends = ['lab_report_url'];

    public function getLabReportUrlAttribute()
    {
        return $this->getFirstMediaUrl('lab_report');
    }

    public function encounter()
    {
        return $this->belongsTo(PatientEncounter::class, 'encounter_id');
    }

    public function lab()
    {
        return $this->belongsTo(\Modules\Lab\Models\Lab::class, 'lab_id');
    }
    
    public function testCase()
    {
        return $this->belongsTo(\Modules\CatlogManagement\Models\CatlogManagement::class, 'test_case_id');
    }

    public function package()
    {
        return $this->belongsTo(\Modules\PackageManagement\Models\PackageManagement::class, 'package_id');
    }

    public function user()
    {
        return $this->belongsTo(\App\Models\User::class, 'labortarist_id');
    }

    public function labortarist()
    {
        return $this->belongsTo(\App\Models\User::class, 'labortarist_id');
    }

    public function commission_earnings()
    {
        return $this->morphMany(\Modules\Commission\Models\CommissionEarning::class, 'commissionable');
    }
}
