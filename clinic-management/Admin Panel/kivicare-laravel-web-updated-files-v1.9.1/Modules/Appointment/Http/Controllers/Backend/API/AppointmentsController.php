<?php

namespace Modules\Appointment\Http\Controllers\Backend\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\Appointment\Models\Appointment;
use Modules\Appointment\Transformers\AppointmentResource;
use Laravel\Socialite\Facades\Socialite;
use Modules\Appointment\Transformers\AppointmentDetailResource;
use Auth;
use Carbon\Carbon;
use Modules\Appointment\Trait\AppointmentTrait;
use Modules\Clinic\Models\ClinicsCategory;
use Modules\Clinic\Models\Receptionist;
use Modules\Clinic\Models\SystemService;
use Notification;
use Modules\Commission\Models\CommissionEarning;
use Modules\Appointment\Models\EncounterPrescription;
use Modules\Appointment\Models\EncounterPrescriptionBillingDetail;
use Modules\Bed\Models\BedAllocation;
use DB;
use Modules\Clinic\Models\Clinics;
class AppointmentsController extends Controller
{
    use AppointmentTrait;

    public function appointmentList(Request $request){

        $perPage = $request->input('per_page', 10);

        $user_id = $request->has('user_id') ? $request->user_id : auth()->id();

        $appointment = Appointment::CheckMultivendor()->with('appointmenttransaction','cliniccenter','clinicservice','user','doctor','otherPatient');


        if(auth()->user() !== null ){

            if(auth()->user()->hasRole('vendor')){

                $vendor_id=$request->has('vendor_id') ? $request->vendor_id : Auth::id();

               $appointment->whereHas('cliniccenter', function ($query) use ($vendor_id) {
                    $query->where('vendor_id', $vendor_id);
                });

            }elseif(auth()->user()->hasRole('doctor')){

                $doctor_id=$request->has('doctor_id') ? $request->doctor_id : Auth::id();

                $appointment->where('doctor_id',$doctor_id);


            }elseif(auth()->user()->hasRole('user')){

                $user_id=$request->has('user_id') ? $request->user_id : Auth::id();

                $appointment->where('user_id',$user_id);

            }elseif(auth()->user()->hasRole('receptionist')){

                $user_id = Auth::id();

                $receptionist=Receptionist::where('receptionist_id', $user_id)->first();

                $clinic_id = $receptionist->clinic_id;
                if($request->has('user_id')){
                    $appointment->where('clinic_id',$clinic_id)->where('user_id',$request->user_id);
                }else{
                    $appointment->where('clinic_id',$clinic_id);
                }


            }

          }

         if($request->has('vendor_id') && ($request->vendor_id !='')){

            $vendor_id=$request->vendor_id ;

            $appointment->whereHas('cliniccenter', function ($query) use ($vendor_id) {
                 $query->where('vendor_id', $vendor_id);
             });

          }

          if($request->has('doctor_id') && ($request->doctor_id !='')){

              $appointment->where('doctor_id',$request->doctor_id);
          }

          if($request->has('clinic_id') && ($request->clinic_id !='')){

            $appointment->where('clinic_id',$request->clinic_id);
          }

          if($request->has('service_id') && ($request->service_id !='')){

            $appointment->where('service_id',$request->service_id);
          }

        if($request->has('user_id') && ($request->user_id !='')){

            $appointment->where('user_id',$request->user_id);
         }


        if($request->has('upcoming_appointment')) {
            $appointment->whereIn('status', ['pending', 'confirmed'])->where('start_date_time', '>', now());
          }

        if($request->has('category_id')) {
            $category = ClinicsCategory::where('id', $request->category_id)->first();
            if ($category) {
                $services = SystemService::where('category_id', $category->id)->pluck('id')->toArray();
                $appointment->whereIn('service_id', $services);
            }
        }

        if ($request->has('consultation_type')) {
            if ($request->consultation_type == 'online') {
                $appointment->whereHas('clinicservice', function ($q) {
                    $q->where('type', 'online');
                });
            } elseif ($request->consultation_type == 'inclinic') {
                $appointment->whereHas('clinicservice', function ($q) {
                    $q->where('type', 'in_clinic');
                });
            }
        }
        if ($request->has('payment_status') && $request->payment_status != '') {
            switch ($request->payment_status) {
                case 'paid':
                    $appointment->whereHas('appointmenttransaction', function ($q) {
                        $q->where('payment_status', 1)->where('advance_payment_status', '=', 0); ;
                    })->where('status', '!=', 'cancelled');
                    break;

                case 'pending':
                        $appointment->whereHas('appointmenttransaction', function ($q) {
                        $q->where('payment_status', 0)->where('advance_payment_status', '=', 0);
                        });
                    break;

                case 'advance_paid':
                    $appointment->where('advance_paid_amount', '>', 0)
                                ->where('status', '!=', 'cancelled');
                    break;

                case 'advance_refunded':
                    $appointment->where('status', 'cancelled')
                                ->where('advance_paid_amount', '>', 0);
                    break;

                case 'payment_refunded':
                    $appointment->where('status', 'cancelled')
                                ->whereHas('appointmenttransaction', function ($q) {
                                    $q->where('payment_status', 1)->where('advance_payment_status', '=', 0);
                                })
                                ;
                    break;
            }
        }

        if($request->has('first_date') && $request->has('last_date') && !empty($request->first_date) && !empty($request->last_date)) {

            $firstDate = null;
            $lastDate = null;
            $dateFormats = ['d-m-Y', 'Y-m-d', 'd/m/Y', 'Y/m/d', 'm-d-Y', 'm/d/Y'];

            // Try different date formats
            foreach ($dateFormats as $format) {
                try {
                    $firstDate = \Carbon\Carbon::createFromFormat($format, $request->first_date);
                    $lastDate = \Carbon\Carbon::createFromFormat($format, $request->last_date);

                    // Validate that parsing was successful
                    if ($firstDate && $lastDate) {
                        $firstDate = $firstDate->startOfDay();
                        $lastDate = $lastDate->endOfDay();
                        break;
                    }
                } catch (\Exception $e) {
                    continue;
                }
            }

            // If structured formats failed, try Carbon's generic parse
            if (!$firstDate || !$lastDate) {
                try {
                    $firstDate = \Carbon\Carbon::parse($request->first_date)->startOfDay();
                    $lastDate = \Carbon\Carbon::parse($request->last_date)->endOfDay();
                } catch (\Exception $e) {
                    \Log::warning('Date filter parse failed', [
                        'first_date' => $request->first_date,
                        'last_date' => $request->last_date,
                        'error' => $e->getMessage()
                    ]);
                }
            }

            // Apply the date filter if dates were successfully parsed
            if ($firstDate && $lastDate) {
                $appointment->whereBetween('start_date_time', [$firstDate, $lastDate]);
            }
        }

         if($request->has('status') && $request->status !=null) {
            $appointment->where('status',$request->status);
         }
         if ($request->has('search')) {
            $searchTerm = trim($request->input('search'));
            $appointment->where(function ($query) use ($searchTerm) {
                $query->whereHas('cliniccenter', function ($q) use ($searchTerm) {
                          $q->where('name', 'like', "%{$searchTerm}%");
                      })
                      ->orWhereHas('doctor', function ($q) use ($searchTerm) {
                          $q->where('first_name', 'like', "%{$searchTerm}%")
                          ->orWhere('last_name', 'like', "%{$searchTerm}%")
                          ->orWhere('email', 'like', "%{$searchTerm}%");
                      })
                      ->orWhereHas('user', function ($q) use ($searchTerm) {
                          $q->where('first_name', 'like', "%{$searchTerm}%")
                          ->orWhere('last_name', 'like', "%{$searchTerm}%")
                          ->orWhere('email', 'like', "%{$searchTerm}%")
                          ->orWhere('profile_image', 'like', "%{$searchTerm}%");
                      })
                      ->orWhereHas('clinicservice', function ($q) use ($searchTerm) {
                          $q->where('name', 'like', "%{$searchTerm}%");
                      });
            });
        }

        $appointments = $appointment->orderBy('updated_at', 'desc')->paginate($perPage);
        $appointmentsCollection = AppointmentResource::collection($appointments);

        return response()->json([
            'status' => true,
            'data' => $appointmentsCollection,
            'message' => __('appointment.lbl_appointment_list'),
        ], 200);
    }



    public function appointmentDetails(Request $request)
    {
        $appointmentId = $request->appointment_id;  
        $appointment = Appointment::with([
            'appointmenttransaction',
            'clinicservice',
            'serviceRating',
            'patientEncounter',
            'patientEncounter.billingrecord',
            'patientEncounter.billingrecord.billingItem',
            'patientEncounter.bedAllocations',
            'patientEncounter.bedAllocations.bedMaster',
            'patientEncounter.bedAllocations.bedMaster.bedType',
            'patientEncounter.bedAllocations.bedType',
            'cliniccenter',
            'bodyChart',
            'user',
            'doctor',
            'otherPatient'
        ])->where('id',$appointmentId)->first();
        
        if(!$appointment){
            return response()->json([
                'status' => false,
                'data' => null,
                'message' => __('appointment.appointment_not_found'),
            ], 404);
        }
        
        try {
            $appointmentDetail = new AppointmentDetailResource($appointment);
            
            // Get the resource as array - use toArray with request
            $appointmentDetailArray = $appointmentDetail->toArray($request);
        } catch (\Exception $e) {
            \Log::error('Error in AppointmentDetailResource: ' . $e->getMessage(), [
                'appointment_id' => $appointmentId,
                'trace' => $e->getTraceAsString()
            ]);
            
            return response()->json([
                'status' => false,
                'data' => null,
                'message' => 'Error loading appointment details: ' . $e->getMessage(),
            ], 500);
        }
        
        // Recalculate tax and total amount including bed charges
        try {
            $billing_record = optional($appointment->patientEncounter)->billingrecord;
            $billingItems = $billing_record ? (optional($billing_record)->billingItem ?? collect()) : collect();
            
            // Process tax calculation if billing record exists (even if billing items are empty)
            if ($billing_record && is_array($appointmentDetailArray)) {
                // Get bed charges
                $bed_charges = $billing_record->bed_charges ?? 0;
                
                // Calculate service amounts using BillingCalculationService (matching frontend logic)
                $totalServiceAmount = 0;
                $totalServiceDiscount = 0;
                
                if ($billingItems->isNotEmpty()) {
                    foreach ($billingItems as $item) {
                        $itemCalc = \Modules\Appointment\Services\BillingCalculationService::calculateItemAmounts($item);
                        $amountWithInclusiveTax = $itemCalc['amount_with_inclusive_tax'];
                        $discountAmount = $itemCalc['discount_amount'];
                        
                        $totalServiceAmount += $amountWithInclusiveTax;
                        $totalServiceDiscount += $discountAmount;
                    }
                    $serviceAmountAfterItemDiscount = $totalServiceAmount - $totalServiceDiscount;
                } else {
                    // If no billing items, use service amount from appointment
                    $serviceAmountAfterItemDiscount = $appointment->service_amount ?? 0;
                }
                $overallDiscountAmount = 0;
                
                $hasEncounterDiscount = ($billing_record->final_discount ?? null) == 1;
                
                if ($hasEncounterDiscount) {
                    $discountType = $billing_record->final_discount_type ?? 'percentage';
                    $discountValue = $billing_record->final_discount_value ?? 0;
                    $overallDiscountAmount = $discountType === 'percentage'
                        ? ($serviceAmountAfterItemDiscount * $discountValue) / 100
                        : $discountValue;
                } elseif (optional($appointment->appointmenttransaction)->discount_value > 0) {
                    $discountType = optional($appointment->appointmenttransaction)->discount_type ?? 'percentage';
                    $discountValue = optional($appointment->appointmenttransaction)->discount_value;
                    $overallDiscountAmount = $discountType === 'percentage'
                        ? ($serviceAmountAfterItemDiscount * $discountValue) / 100
                        : $discountValue;
                }

                // Subtotal/service amount should be based on the SAME service amount used for discount/tax calculations.
                // (When billing items are empty, $totalServiceAmount stays 0, so never use it for subtotal.)
                $service_total = $serviceAmountAfterItemDiscount;

                // Guardrails: discount can't be negative or exceed the service amount.
                $overallDiscountAmount = max(0, min($overallDiscountAmount, $serviceAmountAfterItemDiscount));
                
                $taxBase = $serviceAmountAfterItemDiscount;
                if ($hasEncounterDiscount) {
                    $taxBase = $serviceAmountAfterItemDiscount - $overallDiscountAmount;
                } elseif ($billingItems->isEmpty() && $overallDiscountAmount > 0) {
                    $taxBase = $serviceAmountAfterItemDiscount - $overallDiscountAmount;
                }
                
                // Get tax data from billing record (matching frontend)
                // tax_data is stored as JSON string, so decode it if needed
                $taxData = $billing_record->tax_data ?? null;
                if (is_string($taxData) && !empty($taxData)) {
                    $decoded = json_decode($taxData, true);
                    if (json_last_error() === JSON_ERROR_NONE && is_array($decoded) && !empty($decoded)) {
                        $taxData = $decoded;
                    } else {
                        $taxData = null;
                    }
                }
                
                // Fallback: If tax_data is empty/null in billing record, try to get from service
                if (empty($taxData) && $billing_record->service_id) {
                    $service = \Modules\Clinic\Models\ClinicsService::find($billing_record->service_id);
                    if ($service && !empty($service->tax_data)) {
                        $serviceTaxData = $service->tax_data;
                        if (is_string($serviceTaxData)) {
                            $decoded = json_decode($serviceTaxData, true);
                            if (json_last_error() === JSON_ERROR_NONE && is_array($decoded) && !empty($decoded)) {
                                $taxData = $decoded;
                            }
                        } elseif (is_array($serviceTaxData)) {
                            $taxData = $serviceTaxData;
                        }
                    }
                }

                // Build tax breakdown in the SAME shape as before check-in:
                // [{ title, type, value, amount, tax_scope }]
                $tax_data = $this->buildExclusiveTaxBreakdown($taxBase, $taxData);
                $total_tax = is_array($tax_data) ? array_sum(array_column($tax_data, 'amount')) : 0;
                
                // Subtotal should include all calculations EXCEPT exclusive tax:
                // Service Amount (after discounts, already includes inclusive tax) WITHOUT Bed Charges
                $subtotal = $taxBase;
                
                // Total Payable Amount: (Service Amount - Discount) + Tax (WITHOUT bed charges)
                $totalPayableAmount = $taxBase + $total_tax;
                
                // Final Total: Total Payable Amount + Bed Charges (matching web calculation)
                $totalAmount = $totalPayableAmount + $bed_charges;
                
                // Update the response data - matching frontend display
                $appointmentDetailArray['subtotal'] = round($subtotal, 2); // Service amount + bed charges (includes inclusive tax, excludes exclusive tax)
                $appointmentDetailArray['service_amount'] = round($service_total, 2);
                $appointmentDetailArray['service_discount'] = round($totalServiceDiscount, 2);
                $appointmentDetailArray['encounter_discount'] = round($overallDiscountAmount, 2);
                // Update billing_final_discount_amount to match web calculation
                $appointmentDetailArray['billing_final_discount_amount'] = round($overallDiscountAmount, 2);
                // Ensure tax_data is always an array (even if empty)
                $appointmentDetailArray['tax_data'] = is_array($tax_data) ? $tax_data : [];
                $appointmentDetailArray['total_tax'] = round($total_tax, 2);
                $appointmentDetailArray['total_amount'] = round($totalAmount, 2);
                $appointmentDetailArray['final_total_amount'] = round($totalAmount, 2);
                
                // Ensure bed_details is an array (not an object)
                // Add total bed charges as a separate field
                if (isset($appointmentDetailArray['bed_details']) && is_array($appointmentDetailArray['bed_details'])) {
                    // Remove any non-numeric keys to ensure it stays as an array
                    $appointmentDetailArray['bed_details'] = array_values($appointmentDetailArray['bed_details']);
                    
                    // Add total bed charges as a separate field if bed charges exist
                    if ($bed_charges > 0) {
                        $appointmentDetailArray['bed_charges_total'] = (double) $bed_charges;
                    }
                }
            }
        } catch (\Exception $e) {
            \Log::error('Error recalculating tax and total: ' . $e->getMessage(), [
                'appointment_id' => $appointmentId,
                'trace' => $e->getTraceAsString()
            ]);
            // Continue with original data if recalculation fails
        }
        
        if($request->has('notification_id')){
            $notification = \App\Models\Notification::where('id', $request->notification_id)->first();
            if($notification){
                $notification->read_at = Carbon::now();
                $notification->save();
            }
        }

        return response()->json([
            'status' => true,
            'data' => $appointmentDetailArray,
            'message' => __('appointment.lbl_appointment_detail'),
        ], 200);
    }

    public function rescheduleBooking(Request $request){

        $appointment_id = $request->appointment_id;
        $appointment = Appointment::with('user','doctor','clinicservice')->findOrFail($appointment_id);
        $clinic_data = Clinics::where('id', $appointment->clinic_id)->first();
        $receptionist = Receptionist::with('users')->where('clinic_id',$appointment->clinic_id)->first();
        $appointment->appointment_date = $request->appointment_date;
        $appointment->appointment_time = $request->appointment_time;
        $appointment->start_date_time = Carbon::createFromFormat('Y-m-d H:i', $request->appointment_date . ' ' . $request->appointment_time, setting('default_time_zone'))->setTimezone('UTC');
        $appointment->save();

        $notification_data = [
            'id' => $appointment->id,
            'description' => $appointment->description,
            'appointment_duration' => $appointment->duration,
            'user_id' => $appointment->user_id,
            'user_name' => optional($appointment->user)->first_name ?? default_user_name(),
            'doctor_id' => $appointment->doctor_id,
            'doctor_name' => optional($appointment->doctor)->first_name,
            'appointment_date' => Carbon::parse($appointment->appointment_date)->format('Y-m-d'),
            'appointment_time' => Carbon::parse($appointment->appointment_time)->format('h:i A'),
            'appointment_services_names' => optional($appointment->clinicservice)->name ?? '--',
            'appointment_services_image' => optional($appointment->clinicservice)->file_url,
            'appointment_date_and_time' => $appointment->start_date_time->format('Y-m-d H:i'),
            'latitude' =>  null,
            'longitude' => null,
            'clinic_name' => $clinic_data->name,
            'clinic_id' => $clinic_data->id,
            'vendor_id' => $clinic_data->vendor_id,
            'receptionist_id' => $clinic_data->receptionist->receptionist_id ?? $receptionist->receptionist_id ?? null,
            'receptionist_name' => isset($receptionist) ? $receptionist->users->first_name.' '.$receptionist->users->last_name : 'unknown',
        ];
        $this->sendNotificationOnBookingUpdate('reschedule_appointment', $notification_data);

        return response()->json([
            'status' => true,
            'message' => __('appointment.update_appointment'),
        ], 200);
    }

    public function getRevenuechartData(Request $request)
    {

        $user = auth()->user();
        $userid = $user->id;

        $currentMonth = Carbon::now()->month;
        $currentYear = Carbon::now()->year;

        $monthlyTotals = Appointment::CheckMultivendor()->selectRaw('YEAR(start_date_time) as year')
                ->selectRaw('MONTH(start_date_time) as month')
                ->selectRaw('SUM(total_amount) as total_amount')
                ->where('status', 'checkout')
                ->groupByRaw('YEAR(start_date_time), MONTH(start_date_time)')
                ->orderByRaw('YEAR(start_date_time), MONTH(start_date_time)')
                ->get();

        if (auth()->user()->hasRole('vendor')) {
            $monthlyTotals = CommissionEarning::where('employee_id', $userid)->where('commission_status', '!=', 'pending')
                            ->join('appointments', 'commission_earnings.commissionable_id', '=', 'appointments.id')
                            ->selectRaw('YEAR(appointments.start_date_time) as year, MONTH(appointments.start_date_time) as month, SUM(commission_earnings.commission_amount) as total_amount')
                            ->groupByRaw('YEAR(appointments.start_date_time), MONTH(appointments.start_date_time)')
                            ->orderByRaw('YEAR(appointments.start_date_time), MONTH(appointments.start_date_time)')
                            ->get();
        }
        if (auth()->user()->hasRole('pharma')) {
            $monthlyTotals = EncounterPrescriptionBillingDetail::selectRaw('YEAR(created_at) as year, MONTH(created_at) as month, SUM(total_amount) as total_amount')
            ->whereHas('encounter', function ($query) use ($userid) {
                $query->where('pharma_id', $userid)->where('prescription_payment_status', 1);
            })->groupByRaw('YEAR(created_at), MONTH(created_at)')
            ->orderByRaw('YEAR(created_at), MONTH(created_at)')
            ->get();
        }
        $yearChartData = [];

        for ($month = 1; $month <= 12; $month++) {
            $found = false;
            foreach ($monthlyTotals as $total) {
                if ((int)$total->month === $month) {
                    $yearChartData[] = (float)$total->total_amount;
                    $found = true;
                    break;
                }
            }
            if (!$found) {
                $yearChartData[] = 0;
            }
        };

        $monthNames = [
            "Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct",
            "Nov", "Dec"
        ];


        $lastDay = Carbon::now()->endOfMonth()->day;
        $maxWeeks = min(ceil($lastDay / 7), 7);

        $monthlyWeekTotals = Appointment::CheckMultivendor()->selectRaw('FLOOR((DAY(start_date_time) - 1) / 7) + 1 as week, COALESCE(SUM(total_amount), 0) as total_amount')
                ->where('status', 'checkout')
                ->whereYear('start_date_time', $currentYear)
                ->whereMonth('start_date_time', $currentMonth)
                ->groupBy(DB::raw('FLOOR((DAY(start_date_time) - 1) / 7) + 1'))
                ->orderBy('week')
                ->get()
                ->keyBy('week');

        if (auth()->user()->hasRole('vendor')) {
            $monthlyWeekTotals = CommissionEarning::where('employee_id', $userid)
                    ->where('commission_status', '!=', 'pending')
                    ->join('appointments', 'commission_earnings.commissionable_id', '=', 'appointments.id')
                    ->selectRaw('FLOOR((DAY(appointments.start_date_time) - 1) / 7) + 1 as week, COALESCE(SUM(commission_earnings.commission_amount), 0) as total_amount')
                    ->whereYear('appointments.start_date_time', $currentYear)
                    ->whereMonth('appointments.start_date_time', $currentMonth)
                    ->groupBy(DB::raw('FLOOR((DAY(appointments.start_date_time) - 1) / 7) + 1'))
                    ->orderBy('week')
                    ->get()
                    ->keyBy('week');
        }
        if (auth()->user()->hasRole('pharma')) {
            $monthlyWeekTotals = EncounterPrescriptionBillingDetail::whereHas('encounter', function ($query) use ($userid) {
                $query->where('pharma_id', $userid)->where('prescription_payment_status', 1);
            })->selectRaw('FLOOR((DAY(created_at) - 1) / 7) + 1 as week, SUM(total_amount) as total_amount')
            ->whereYear('created_at', $currentYear)
            ->whereMonth('created_at', $currentMonth)
            ->groupBy(DB::raw('FLOOR((DAY(created_at) - 1) / 7) + 1'))
            ->orderBy('week')
            ->get()
            ->keyBy('week');
        }

        $monthlyChartData = [];
        for ($week = 1; $week <= $maxWeeks; $week++) {
            $weekTotal = $monthlyWeekTotals->get($week);
            $monthlyChartData[] = $weekTotal ? (float)$weekTotal->total_amount : 0;
        }

        $weekNames = [];
        for ($w = 1; $w <= $maxWeeks; $w++) {
            $weekNames[] = __('pharma::messages.week_' . $w);
        }


        $currentWeekStartDate = Carbon::now()->startOfWeek();
        $lastDayOfWeek = Carbon::now()->endOfWeek();

        $weeklyDayTotals = Appointment::CheckMultivendor()->selectRaw('DAY(start_date_time) as day, COALESCE(SUM(total_amount), 0) as total_amount')
                ->where('status', 'checkout')
                ->whereBetween('start_date_time', [$currentWeekStartDate, $lastDayOfWeek])
                ->groupBy(DB::raw('DAY(start_date_time)'))
                ->orderBy(DB::raw('DAY(start_date_time)'))
                ->get();

        if (auth()->user()->hasRole('vendor')) {
            $weeklyDayTotals = CommissionEarning::where('employee_id', $userid)
                    ->where('commission_status', '!=', 'pending')
                    ->join('appointments', 'commission_earnings.commissionable_id', '=', 'appointments.id')
                    ->selectRaw('DAY(appointments.start_date_time) as day, COALESCE(SUM(commission_earnings.commission_amount), 0) as total_amount')
                    ->where('appointments.status', 'checkout')
                    ->whereBetween('appointments.start_date_time', [$currentWeekStartDate, $lastDayOfWeek])
                    ->groupBy(DB::raw('DAY(appointments.start_date_time)'))
                    ->orderBy(DB::raw('DAY(appointments.start_date_time)'))
                    ->get();
        }
        if (auth()->user()->hasRole('pharma')) {
            $weeklyDayTotals =EncounterPrescriptionBillingDetail::whereHas('encounter', function ($query) use ($userid) {
                $query->where('pharma_id', $userid)->where('prescription_payment_status', 1);
            })->selectRaw('DAY(created_at) as day, SUM(total_amount) as total_amount')
            ->whereBetween('created_at', [$currentWeekStartDate, $lastDayOfWeek])
            ->groupBy('day')
            ->orderBy('day')
            ->get();
        }
        $weeklyChartData = [];

        for ($day =  $currentWeekStartDate->copy(); $day <= $lastDayOfWeek; $day->addDay()) {
            $found = false;

            foreach ($weeklyDayTotals as $total) {
                if ((int)$total->day === $day->day) {
                    $weeklyChartData[] = (float)$total->total_amount;
                    $found = true;
                    break;
                }
            }

            if (!$found) {
                $weeklyChartData[] = 0;
            }
        };

        $dayNames = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];


        $data = [
            'year_chart_data' => $yearChartData,
            'month_names' => $monthNames,
            'month_chart_data' => $monthlyChartData,
            'weekNames' => $weekNames,
            'week_chart_data' => $weeklyChartData,
            'dayNames' => $dayNames,
        ];

        return response()->json([
            'status' => true,
            'data' => $data,
            'message' => __('appointment.revenue_chart_data'),
        ], 200);
    }

    /**
     * Build exclusive tax breakdown using stored tax configuration.
     * Only includes service taxes, filters out medicine/product taxes.
     *
     * Output format (kept consistent across appointment states):
     * [
     *   { title: string, type: 'fixed'|'percent', value: number, amount: number, tax_scope: string }
     * ]
     */
    private function buildExclusiveTaxBreakdown(float $taxBase, $taxData): array
    {
        // Decode if needed
        if (is_string($taxData) && $taxData !== '') {
            $decoded = json_decode($taxData, true);
            if (json_last_error() === JSON_ERROR_NONE) {
                $taxData = $decoded;
            }
        }

        if (!is_array($taxData) || empty($taxData)) {
            return [];
        }

        $breakdown = [];

        foreach ($taxData as $tax) {
            $row = is_array($tax) ? $tax : (array) $tax;

            // Filter: Only include service taxes, exclude medicine/product taxes
            $moduleType = $row['module_type'] ?? null;
            $category = $row['category'] ?? null;
            
            // Skip if it's a product/medicine tax
            if ($moduleType === 'products' || $moduleType === 'pharma' || 
                $category === 'products' || $category === 'pharma' || 
                $category === 'medicine' || $category === 'medicines') {
                continue;
            }
            
            // Only include if it's a service tax (module_type is null, 'services', or category is 'service'/'services')
            $isServiceTax = (
                $moduleType === null || 
                $moduleType === 'services' || 
                $category === 'service' || 
                $category === 'services'
            );
            
            if (!$isServiceTax) {
                continue;
            }

            $title = (string) ($row['title'] ?? ($row['name'] ?? 'Tax'));
            $type = (string) ($row['type'] ?? 'percent'); // 'percent' | 'fixed'
            $value = (float) ($row['value'] ?? ($row['percent'] ?? 0));

            $taxScope = (string) (
                $row['tax_scope']
                ?? ($row['tax_type'] ?? ($row['taxScope'] ?? 'exclusive'))
            );

            $amount = 0.0;
            if ($type === 'percent') {
                $amount = ($taxBase * $value) / 100;
            } elseif ($type === 'fixed') {
                $amount = $value;
            }

            $breakdown[] = [
                'title' => $title,
                'type' => $type,
                'value' => (float) $value,
                'amount' => (float) round($amount, 2),
                'tax_scope' => $taxScope,
            ];
        }

        return $breakdown;
    }

}
