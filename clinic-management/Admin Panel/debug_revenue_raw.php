<?php
require_once __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Modules\Commission\Models\CommissionEarning;
use Illuminate\Support\Facades\DB;

$commissionEarningsRaw = CommissionEarning::selectRaw('
    CASE 
        WHEN commissionable_type = "Modules\\Appointment\\Models\\Appointment" AND user_type = "admin" THEN "admin_earning"
        WHEN commissionable_type = "Modules\\Appointment\\Models\\Appointment" AND user_type = "doctor" THEN "doctor_earning"
        WHEN commissionable_type = "Modules\\Appointment\\Models\\Appointment" AND user_type = "vendor" THEN "clinic_earning"
        WHEN commissionable_type = "Modules\\Appointment\\Models\\PatientEncounter" AND user_type = "admin" THEN "pharma_admin_earning"
        ELSE "other"
    END as earning_type,
    SUM(commission_amount) as total_amount
')
->whereIn('commission_status', ['paid', 'unpaid'])
->groupBy('earning_type')
->pluck('total_amount', 'earning_type');

echo "Raw SQL Result:\n";
print_r($commissionEarningsRaw->toArray());

$commissionEarningsRaw4 = CommissionEarning::selectRaw('
    CASE 
        WHEN commissionable_type = "Modules\\\\Appointment\\\\Models\\\\Appointment" AND user_type = "admin" THEN "admin_earning"
        WHEN commissionable_type = "Modules\\\\Appointment\\\\Models\\\\PatientEncounter" AND user_type = "admin" THEN "pharma_admin_earning"
        ELSE "other"
    END as earning_type,
    SUM(commission_amount) as total_amount
')
->whereIn('commission_status', ['paid', 'unpaid'])
->groupBy('earning_type')
->pluck('total_amount', 'earning_type');

echo "\nRaw SQL with 4 backslashes Result:\n";
print_r($commissionEarningsRaw4->toArray());
