<?php
require_once __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Modules\Appointment\Models\Appointment;
use Modules\Commission\Models\CommissionEarning;
use Illuminate\Support\Facades\DB;

$total_amt_transactions = Appointment::where('status', 'checkout')
    ->whereHas('appointmenttransaction', function ($query) {
        $query->where('payment_status', 1);
    })
    ->get()
    ->sum(function ($item) {
        return $item->appointmenttransaction->total_amount ?? 0;
    });

$monthlyTotalsGraph = Appointment::leftJoin('appointment_transactions', function($join) {
        $join->on('appointments.id', '=', 'appointment_transactions.appointment_id')
             ->where('appointment_transactions.payment_status', '=', 1);
    })
    ->leftJoin('patient_encounters', 'appointments.id', '=', 'patient_encounters.appointment_id')
    ->leftJoin('billing_record', function($join) {
        $join->on('patient_encounters.id', '=', 'billing_record.encounter_id')
             ->where('billing_record.payment_status', '=', 1);
    })
    ->where('appointments.status', 'checkout')
    ->selectRaw('SUM(COALESCE(NULLIF(billing_record.final_total_amount, 0), appointment_transactions.total_amount, appointments.total_amount)) as total_amount')
    ->value('total_amount');

$pharma_admin_earning = CommissionEarning::where([
    'commissionable_type' => 'Modules\Appointment\Models\PatientEncounter',
    'user_type' => 'admin'
])->whereIn('commission_status', ['paid', 'unpaid'])
->sum('commission_amount');

$admin_earning_appointment = CommissionEarning::where([
    'commissionable_type' => 'Modules\Appointment\Models\Appointment',
    'user_type' => 'admin'
])->whereIn('commission_status', ['paid', 'unpaid'])
->sum('commission_amount');

echo "Total AMT Transactions (Card Logic): " . $total_amt_transactions . "\n";
echo "Total Amount Graph Logic: " . $monthlyTotalsGraph . "\n";
echo "Pharma Admin Earning: " . $pharma_admin_earning . "\n";
echo "Admin Earning Appointment: " . $admin_earning_appointment . "\n";
echo "Total (Card logic + Pharma): " . ($total_amt_transactions + $pharma_admin_earning) . "\n";
echo "Total (Graph logic + Pharma): " . ($monthlyTotalsGraph + $pharma_admin_earning) . "\n";
