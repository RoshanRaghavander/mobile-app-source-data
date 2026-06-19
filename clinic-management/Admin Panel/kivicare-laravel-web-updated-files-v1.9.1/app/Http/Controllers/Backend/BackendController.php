<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Providers\RouteServiceProvider;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Modules\Blog\Models\Blog;
use Modules\Product\Models\Order;
use Modules\Product\Models\OrderGroup;
use Modules\Clinic\Models\ClinicsService;
use Auth;
use Modules\Clinic\Models\ClinicAppointment;
use Modules\Clinic\Models\DoctorServiceMapping;
use Modules\Appointment\Models\Appointment;
use Modules\Clinic\Models\Receptionist;
use DB;
use Modules\Clinic\Models\Clinics;
use Modules\Commission\Models\CommissionEarning;
use Modules\Clinic\Models\ClinicServiceMapping;
use Modules\Clinic\Models\DoctorClinicMapping;
use Modules\Clinic\Models\Doctor;
use App\Models\Setting;
use Modules\Appointment\Models\PatientEncounter;
use Modules\Earning\Models\EmployeeEarning;
use Modules\Clinic\Models\ClinicsCategory;
use Modules\Appointment\Models\TemplatePrescription;
use Modules\Appointment\Models\EncounterTestCase;

class BackendController extends Controller
{
    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        if (auth()->user()->hasRole('employee')) {
            return redirect(RouteServiceProvider::EMPLOYEE_LOGIN_REDIRECT);
        }
        $current_user = setNamePrefix(User::find(auth()->user()->id));
        $today = Carbon::today();
        $action = $request->action ?? 'reset';

        $appointment = Appointment::CheckMultivendor();
        $totalappointment = $appointment->count();
        $patientcount = $appointment->with(['user'])->get();
        $childAge = 25;
        $oldAge = 50;

        $ageGroups = $patientcount->map(function ($appointment) use ($today) {
            $dob = optional($appointment->user)->date_of_birth;
            if (!$dob)
                return null;
            return Carbon::parse($dob)->diffInYears($today);
        })->filter()->groupBy(function ($age) use ($childAge, $oldAge) {
            if ($age < $childAge)
                return 'child';
            if ($age >= $oldAge)
                return 'old';
            return 'adult';
        });

        $childPatientCount = $ageGroups->get('child', collect())->count();
        $oldPatientCount = $ageGroups->get('old', collect())->count();
        $adultPatientCount = $ageGroups->get('adult', collect())->count();
        $paymenthistory = Appointment::CheckMultivendor()->with(['user', 'clinicservice', 'doctor', 'cliniccenter', 'appointmenttransaction'])
            ->orderByDesc('updated_at')
            ->take(5)
            ->get();

        // $paymenthistory = Appointment::CheckMultivendor()->with(['user', 'clinicservice', 'doctor', 'cliniccenter', 'appointmenttransaction'])->whereHas('appointmenttransaction', function ($query) {
        //     $query->where('payment_status', 1);
        // })
        //     ->orderByDesc('updated_at')
        //     ->take(5)
        //     ->get();



        $upcomingappointments = Appointment::CheckMultivendor()->with(['user', 'clinicservice', 'doctor', 'cliniccenter'])
            ->where('start_date_time', '>', now())
            ->where('status', 'confirmed')
            ->orderByDesc('updated_at')
            ->take(5)
            ->get();

        $appointmenttransaction = Appointment::CheckMultivendor()->with(['appointmenttransaction'])
            ->whereHas('appointmenttransaction', function ($query) {
                $query->where('payment_status', 1);
            })
            ->take(5)
            ->get();

        $total_amt = Appointment::CheckMultivendor()->with(['appointmenttransaction'])
            ->where('status', 'checkout')
            ->whereHas('appointmenttransaction', function ($query) {
                $query->where('payment_status', 1);
            })
            ->get();

        $totalrevenue = $total_amt->sum(function ($item) {
            return $item->appointmenttransaction->total_amount ?? 0;
        });


        // Appointment Pie chart
        $filter = request('filter', 'all');

        $appointmentQuery = Appointment::CheckMultivendor()
            ->whereNull('deleted_at');

        switch ($filter) {
            case 'year':
                $appointmentQuery->whereYear('start_date_time', Carbon::now()->year);
                break;

            case 'month':
                $appointmentQuery->whereYear('start_date_time', Carbon::now()->year)
                    ->whereMonth('start_date_time', Carbon::now()->month);
                break;

            case 'week':
                $appointmentQuery->whereBetween('start_date_time', [
                    Carbon::now()->startOfWeek(),
                    Carbon::now()->endOfWeek()
                ]);
                break;

            default:
                // no filter
                break;
        }

        $appointmentStatusList = ['cancelled', 'confirmed', 'pending', 'checkout', 'check_in'];

        $appointmentStatusCounts = $appointmentQuery
            ->selectRaw("status, COUNT(*) as count")
            ->whereIn('status', $appointmentStatusList)
            ->groupBy('status')
            ->pluck('count', 'status')
            ->toArray();

        $appointment_status_chart = [];
        foreach ($appointmentStatusList as $status) {
            $appointment_status_chart[$status] = $appointmentStatusCounts[$status] ?? 0;
        }

        // \Log::info("Pharma Admin Earning: " . $pharma_admin_earning);

        $commissionEarnings = CommissionEarning::selectRaw('
                CASE 
                    WHEN commissionable_type = "Modules\\\\Appointment\\\\Models\\\\Appointment" AND user_type = "admin" THEN "admin_earning"
                    WHEN commissionable_type = "Modules\\\\Appointment\\\\Models\\\\Appointment" AND user_type = "doctor" THEN "doctor_earning"
                    WHEN commissionable_type = "Modules\\\\Appointment\\\\Models\\\\Appointment" AND user_type = "vendor" THEN "clinic_earning"
                    WHEN commissionable_type = "Modules\\\\Appointment\\\\Models\\\\PatientEncounter" AND user_type = "admin" THEN "pharma_admin_earning"
                    ELSE "other"
                END as earning_type,
                SUM(commission_amount) as total_amount
            ')
            ->whereIn('commission_status', ['paid', 'unpaid'])
            ->where(function ($query) {
                $query->where(function ($q) {
                    $q->where('commissionable_type', 'Modules\Appointment\Models\Appointment')
                        ->whereIn('user_type', ['admin', 'doctor', 'vendor']);
                })->orWhere(function ($q) {
                    $q->where('commissionable_type', 'Modules\Appointment\Models\PatientEncounter')
                        ->where('user_type', 'admin');
                });
            })
            ->groupBy('earning_type')
            ->pluck('total_amount', 'earning_type');
        // dd($commissionEarnings->toArray());
        $pharma_admin_earning = $commissionEarnings->get('pharma_admin_earning', 0) ?? 0;

        \Log::info("Pharma Admin Earning: " . $pharma_admin_earning);
        $admin_earning = ($commissionEarnings->get('admin_earning', 0) ?? 0) + $pharma_admin_earning;
        $doctor_earning = $commissionEarnings->get('doctor_earning', 0) ?? 0;
        $clinic_earning = $commissionEarnings->get('clinic_earning', 0) ?? 0;
        $cancellation_charge_amount = Appointment::CheckMultivendor()->whereNotNull('cancellation_charge_amount')->get();
        $total_cancellation_charge = $cancellation_charge_amount->sum('cancellation_charge_amount');
        $totalfinalrevenue = $totalrevenue + $total_cancellation_charge + $pharma_admin_earning;
        \Log::info("Total Final Revenue: " . $totalfinalrevenue);


        $userQuery = User::where('user_type', 'user');

        $total_active_user = (clone $userQuery)->where('status', 1)->count();
        $total_inactive_user = (clone $userQuery)->where('status', 0)->count();
        $total_user = $total_active_user + $total_inactive_user;

        $vendorQuery = User::where('user_type', 'vendor')->where('status', 1);

        $totalactivevendor = (clone $vendorQuery)->whereNotNull('email_verified_at')->count();

        $receptionist = User::where('user_type', 'receptionist')->where('status', 1);

        $totalreceptionist = (clone $receptionist)->whereNotNull('email_verified_at')->count();

        $register_vendor = $vendorQuery->orderByDesc('updated_at')->take(4)->get();

        $clinicservice = ClinicsService::CheckMultivendor()->where('status', 1)->get();
        $total_clinicservice = $clinicservice->count();

        $clinicsQuery = Clinics::query();
        if (multiVendor() == "0") {
            $clinicsQuery = $clinicsQuery->whereHas('vendor', function ($q) {
                $q->whereIn('user_type', ['admin', 'demo_admin']);
            });
        }
        $total_clinics = $clinicsQuery->count();

        $total_pharma = User::where('user_type', 'pharma')->whereNull('deleted_at')->count();

        $doctorQuery = Doctor::query()->where('status', 1);
        if (multiVendor() == "0") {
            $doctorQuery->whereHas('vendor', function ($q) {
                $q->whereIn('user_type', ['admin', 'demo_admin']);
            });
        }
        $total_doctor = $doctorQuery->count();
        $total_supplier = checkPlugin('pharma') == 'active'
            ? \Modules\Pharma\Models\Supplier::whereNull('deleted_at')->count()
            : 0;
        $total_medicine = checkPlugin('pharma') == 'active'
            ? \Modules\Pharma\Models\Medicine::where('expiry_date', '>=', Carbon::today())->count()
            : 0;


        $date_range = '';
        $setting = Setting::where('name', 'date_formate')->first();
        $dateformate = $setting ? $setting->val : 'Y-m-d';

        $setting = Setting::where('name', 'time_formate')->first();
        $timeformate = $setting ? $setting->val : 'h:i A';



        $timeZoneSetting = Setting::where('name', 'default_time_zone')->first();
        $timeZone = $timeZoneSetting ? $timeZoneSetting->val : 'UTC';

        $data = [
            'appointment_status_chart' => $appointment_status_chart,
            'total_appointments' => $totalappointment ?? 0,
            'total_commission' => 0,
            'total_revenue' => $totalfinalrevenue ?? 0,
            'total_new_customers' => 0,
            'upcomming_appointments' => $upcomingappointments ?? [],
            'top_services' => [],
            'revenue_chart' => [],
            'total_orders' => 0,
            'product_sales' => 0,
            'payment_history' => $paymenthistory ?? [],
            'child_patient_count' => $childPatientCount,
            'old_patient_count' => $oldPatientCount,
            'adult_patient_count' => $adultPatientCount,
            'total_user' => $total_user ?? 0,
            'total_active_user' => $total_active_user ?? 0,
            'total_inactive_user' => $total_inactive_user ?? 0,
            'totalactivevendor' => $totalactivevendor ?? 0,
            'register_vendor' => $register_vendor ?? [],
            'total_clinicservice' => $total_clinicservice ?? 0,
            'total_clinics' => $total_clinics ?? 0,
            'dateformate' => $dateformate,
            'timeformate' => $timeformate,
            'timeZone' => $timeZone,
            'total_pharma' => $total_pharma,
            'total_doctor' => $total_doctor,
            'total_supplier' => $total_supplier,
            'total_medicine' => $total_medicine,
            'total_receptionist' => $totalreceptionist,
            'admin_earning' => $admin_earning ?? 0,
            'doctor_earning' => $doctor_earning ?? 0,
            'clinic_earning' => $clinic_earning ?? 0,
        ];


        $totalServices = [];

        $data['total_commission'] = [];

        $data['total_commission'] = \Currency::format(0);

        $bookings = [];


        $data['top_services'] = [];

        $chartBookingRevenue = [];

        $data['revenue_chart']['xaxis'] = [];
        $data['revenue_chart']['total_bookings'] = [];
        $data['revenue_chart']['total_price'] = [];

        $orders = Order::where(function ($q) {
            $q->orWhereIn('order_group_id', OrderGroup::pluck('id'));
        });

        $data['total_orders'] = $orders->count();

        $data['product_sales'] = \Currency::format($orders->sum('total_admin_earnings'));
        return view('backend.dashboard.index', compact('data', 'date_range', 'current_user', 'timeZone'));
    }

    // Appointment chart filter
    public function filterAppointmentChart(Request $request)
    {
        $filter = $request->filter ?? 'year';

        $query = Appointment::CheckMultivendor()->whereNull('deleted_at');

        switch ($filter) {
            case 'year':
                $query->whereYear('start_date_time', now()->year);
                break;
            case 'month':
                $query->whereMonth('start_date_time', now()->month);
                break;
            case 'week':
                $query->whereBetween('start_date_time', [now()->startOfWeek(), now()->endOfWeek()]);
                break;
        }

        $statusList = ['cancelled', 'confirmed', 'pending', 'checkout', 'check_in'];
        $counts = $query->selectRaw("status, COUNT(*) as count")
            ->whereIn('status', $statusList)
            ->groupBy('status')
            ->pluck('count', 'status')
            ->toArray();

        $chartData = [];
        foreach ($statusList as $status) {
            $chartData[$status] = $counts[$status] ?? 0;
        }

        return response()->json([
            'chartData' => $chartData
        ]);
    }



    public function daterange($daterange)
    {
        if (auth()->user()->hasRole('employee')) {
            return redirect(RouteServiceProvider::EMPLOYEE_LOGIN_REDIRECT);
        }
        $current_user = setNamePrefix(User::find(auth()->user()->id));
        $today = Carbon::today();
        $action = request()->action ?? 'reset';
        if ($daterange === null) {
            $startDate = now()->subDays(7)->format('Y-m-d');
            $endDate = now()->format('Y-m-d');
            $date_range = $startDate . ' to ' . $endDate;
        } else {
            $decodedDateRange = urldecode($daterange);
            $dateRangeParts = explode(' to ', $decodedDateRange);
            $startDate = $dateRangeParts[0] ?? date('Y-m-d');
            $endDate = $dateRangeParts[1] ?? date('Y-m-d');
            $date_range = $startDate . ' to ' . $endDate;
        }
        $appointment = Appointment::CheckMultivendor();
        $totalappointment = $appointment->where(function ($query) use ($startDate, $endDate) {

            $query->whereDate('start_date_time', '>=', $startDate)
                ->whereDate('start_date_time', '<=', $endDate);
        })->count();
        $patientcount = $appointment->with(['user'])->where(function ($query) use ($startDate, $endDate) {

            $query->whereDate('start_date_time', '>=', $startDate)
                ->whereDate('start_date_time', '<=', $endDate);
        })->get();

        $childAge = 25;
        $oldAge = 50;

        $ageGroups = $patientcount->map(function ($appointment) use ($today) {
            $dob = optional($appointment->user)->date_of_birth;
            if (!$dob)
                return null;
            return Carbon::parse($dob)->diffInYears($today);
        })->filter()->groupBy(function ($age) use ($childAge, $oldAge) {
            if ($age < $childAge)
                return 'child';
            if ($age >= $oldAge)
                return 'old';
            return 'adult';
        });

        $childPatientCount = $ageGroups->get('child', collect())->count();
        $oldPatientCount = $ageGroups->get('old', collect())->count();
        $adultPatientCount = $ageGroups->get('adult', collect())->count();
        $paymenthistory = Appointment::CheckMultivendor()->with(['user', 'clinicservice', 'doctor', 'cliniccenter', 'appointmenttransaction'])
            ->where(function ($query) use ($startDate, $endDate) {

                $query->whereDate('start_date_time', '>=', $startDate)
                    ->whereDate('start_date_time', '<=', $endDate);
            })
            ->orderByDesc('updated_at')
            ->take(5)
            ->get();



        $upcomingappointments = Appointment::CheckMultivendor()->with(['user', 'clinicservice', 'doctor', 'cliniccenter'])
            ->where(function ($query) use ($startDate, $endDate) {

                $query->whereDate('start_date_time', '>=', $startDate)
                    ->whereDate('start_date_time', '<=', $endDate);
            })
            ->where('start_date_time', '>', now())
            ->where('status', 'confirmed')
            ->orderByDesc('updated_at')
            ->take(5)
            ->get();

        $appointmenttransaction = Appointment::CheckMultivendor()->with(['appointmenttransaction'])
            ->where(function ($query) use ($startDate, $endDate) {

                $query->whereDate('start_date_time', '>=', $startDate)
                    ->whereDate('start_date_time', '<=', $endDate);
            })
            ->whereHas('appointmenttransaction', function ($query) {
                $query->where('payment_status', 1);
            })
            ->get();
        $commissionEarnings = CommissionEarning::selectRaw('
                CASE 
                    WHEN commissionable_type = "Modules\\\\Appointment\\\\Models\\\\Appointment" AND user_type = "admin" THEN "admin_earning"
                    WHEN commissionable_type = "Modules\\\\Appointment\\\\Models\\\\Appointment" AND user_type = "doctor" THEN "doctor_earning"
                    WHEN commissionable_type = "Modules\\\\Appointment\\\\Models\\\\Appointment" AND user_type = "vendor" THEN "clinic_earning"
                    WHEN commissionable_type = "Modules\\\\Appointment\\\\Models\\\\PatientEncounter" AND user_type = "admin" THEN "pharma_admin_earning"
                    ELSE "other"
                END as earning_type,
                SUM(commission_amount) as total_amount
            ')
            ->whereIn('commission_status', ['paid', 'unpaid'])
            ->where(function ($query) {
                $query->where(function ($q) {
                    $q->where('commissionable_type', 'Modules\Appointment\Models\Appointment')
                        ->whereIn('user_type', ['admin', 'doctor', 'vendor']);
                })->orWhere(function ($q) {
                    $q->where('commissionable_type', 'Modules\Appointment\Models\PatientEncounter')
                        ->where('user_type', 'admin');
                });
            })
            ->whereDate('updated_at', '>=', $startDate)
            ->whereDate('updated_at', '<=', $endDate)
            ->groupBy('earning_type')
            ->pluck('total_amount', 'earning_type');

        $pharma_admin_earning = $commissionEarnings->get('pharma_admin_earning', 0) ?? 0;
        \Log::info("Pharma Admin Earning: " . $pharma_admin_earning);
        $admin_earning = ($commissionEarnings->get('admin_earning', 0) ?? 0) + $pharma_admin_earning;
        $doctor_earning = $commissionEarnings->get('doctor_earning', 0) ?? 0;
        $clinic_earning = $commissionEarnings->get('clinic_earning', 0) ?? 0;
        $cancellation_charge_amount = Appointment::CheckMultivendor()->where(function ($query) use ($startDate, $endDate) {
            $query->whereDate('start_date_time', '>=', $startDate)
                ->whereDate('start_date_time', '<=', $endDate);
        })->whereNotNull('cancellation_charge_amount')->get();
        $total_cancellation_charge = $cancellation_charge_amount->sum('cancellation_charge_amount');

        // $cancleappointment=Appointment::CheckMultivendor()->where('status','')

        $totalamt = $appointmenttransaction->sum('appointmenttransaction.total_amount') ?? 0;

        $totalrevenue = $totalamt + $total_cancellation_charge + $pharma_admin_earning;

        // Appointment Pie chart
        $filter = request('filter', 'all');

        $appointmentQuery = Appointment::CheckMultivendor()
            ->whereNull('deleted_at');

        switch ($filter) {
            case 'year':
                $appointmentQuery->whereYear('start_date_time', Carbon::now()->year);
                break;

            case 'month':
                $appointmentQuery->whereYear('start_date_time', Carbon::now()->year)
                    ->whereMonth('start_date_time', Carbon::now()->month);
                break;

            case 'week':
                $appointmentQuery->whereBetween('start_date_time', [
                    Carbon::now()->startOfWeek(),
                    Carbon::now()->endOfWeek()
                ]);
                break;

            default:
                // no filter
                break;
        }

        $appointmentStatusList = ['cancelled', 'confirmed', 'pending', 'checkout', 'check_in'];

        $appointmentStatusCounts = $appointmentQuery
            ->selectRaw("status, COUNT(*) as count")
            ->whereIn('status', $appointmentStatusList)
            ->groupBy('status')
            ->pluck('count', 'status')
            ->toArray();

        $appointment_status_chart = [];
        foreach ($appointmentStatusList as $status) {
            $appointment_status_chart[$status] = $appointmentStatusCounts[$status] ?? 0;
        }


        $userQuery = User::where('user_type', 'user')
            ->where('created_at', '>=', $startDate)
            ->where('created_at', '<=', $endDate);

        $total_active_user = (clone $userQuery)->where('status', 1)->count();
        $total_inactive_user = (clone $userQuery)->where('status', 0)->count();
        $total_user = $total_active_user + $total_inactive_user;

        $vendorQuery = User::where('user_type', 'vendor')
            ->where('created_at', '>=', $startDate)
            ->where('created_at', '<=', $endDate)
            ->where('status', 1);

        $totalactivevendor = $vendorQuery->count();

        $total_pharma = User::where('user_type', 'pharma')->whereNull('deleted_at')->where('created_at', '>=', $startDate)
            ->where('created_at', '<=', $endDate)
            ->where('status', 1)->count();
        $doctorQuery = Doctor::query()
            ->where('status', 1)
            ->whereBetween('created_at', [$startDate, $endDate]);

        if (multiVendor() == "0") {
            $doctorQuery->whereHas('vendor', function ($q) {
                $q->whereIn('user_type', ['admin', 'demo_admin']);
            });
        }

        $total_doctor = $doctorQuery->count();
        $total_supplier = class_exists('Modules\Pharma\Models\Supplier')
            ? \Modules\Pharma\Models\Supplier::whereNull('deleted_at')->where('created_at', '>=', $startDate)
                ->where('created_at', '<=', $endDate)
                ->where('status', 1)->count()
            : 0;
        $total_medicine = class_exists('Modules\Pharma\Models\Medicine')
            ? \Modules\Pharma\Models\Medicine::where('expiry_date', '>=', Carbon::today())->where('created_at', '>=', $startDate)
                ->where('created_at', '<=', $endDate)->count()
            : 0;

        $register_vendor = $vendorQuery->orderByDesc('updated_at')->take(4)->get();

        $clinicservice = ClinicsService::CheckMultivendor()->where('status', 1)->where('created_at', '>=', $startDate)
            ->where('created_at', '<=', $endDate)->get();
        $total_clinicservice = $clinicservice->count();

        $clinicsQuery = Clinics::query()
            ->where('created_at', '>=', $startDate)
            ->where('created_at', '<=', $endDate);
        if (multiVendor() == "0") {
            $clinicsQuery = $clinicsQuery->whereHas('vendor', function ($q) {
                $q->whereIn('user_type', ['admin', 'demo_admin']);
            });
        }
        $total_clinics = $clinicsQuery->count();
        $setting = Setting::where('name', 'date_formate')->first();
        $dateformate = $setting ? $setting->val : 'Y-m-d';
        $setting = Setting::where('name', 'time_formate')->first();
        $timeformate = $setting ? $setting->val : 'h:i A';

        $timeZoneSetting = Setting::where('name', 'default_time_zone')->first();
        $timeZone = $timeZoneSetting ? $timeZoneSetting->val : 'UTC';

        $data = [
            'appointment_status_chart' => $appointment_status_chart,
            'total_appointments' => $totalappointment ?? 0,
            'total_commission' => 0,
            'total_revenue' => $totalrevenue ?? 0,
            'total_new_customers' => 0,
            'upcomming_appointments' => $upcomingappointments ?? [],
            'top_services' => [],
            'revenue_chart' => [],
            'total_orders' => 0,
            'product_sales' => 0,
            'payment_history' => $paymenthistory ?? [],
            'child_patient_count' => $childPatientCount,
            'old_patient_count' => $oldPatientCount,
            'adult_patient_count' => $adultPatientCount,
            'total_user' => $total_user ?? 0,
            'total_active_user' => $total_active_user ?? 0,
            'total_inactive_user' => $total_inactive_user ?? 0,
            'totalactivevendor' => $totalactivevendor ?? 0,
            'register_vendor' => $register_vendor ?? [],
            'total_clinicservice' => $total_clinicservice ?? 0,
            'total_clinics' => $total_clinics ?? 0,
            'dateformate' => $dateformate,
            'timeformate' => $timeformate,
            'timeZone' => $timeZone,
            'total_pharma' => $total_pharma,
            'total_doctor' => $total_doctor,
            'total_supplier' => $total_supplier,
            'total_medicine' => $total_medicine,
            'admin_earning' => $admin_earning ?? 0,
            'doctor_earning' => $doctor_earning ?? 0,
            'clinic_earning' => $clinic_earning ?? 0,
        ];



        $totalServices = [];

        $data['total_commission'] = [];

        $data['total_commission'] = \Currency::format(0);

        $bookings = [];


        $data['top_services'] = [];

        $chartBookingRevenue = [];

        $data['revenue_chart']['xaxis'] = [];
        $data['revenue_chart']['total_bookings'] = [];
        $data['revenue_chart']['total_price'] = [];

        $orders = Order::where(function ($q) {
            $q->orWhereIn('order_group_id', OrderGroup::pluck('id'));
        });

        $data['total_orders'] = $orders->count();

        $data['product_sales'] = \Currency::format($orders->sum('total_admin_earnings'));
        return view('backend.dashboard.index', compact('data', 'date_range', 'current_user', 'timeZone'));
    }

    public function setCurrentServiceProvider($service_provider_id)
    {
        request()->session()->forget('selected_service_provider');

        request()->session()->put('selected_service_provider', $service_provider_id);

        return redirect()->back()->with('success', 'Current Service Provider Has Been Changes')->withInput();
    }

    public function resetServiceProvider()
    {
        request()->session()->forget('selected_service_provider');

        return redirect()->back()->with('success', 'Show All Service Provider Content')->withInput();
    }

    public function setUserSetting(Request $request)
    {
        auth()->user()->update(['user_setting' => $request->settings]);

        return response()->json(['status' => true]);
    }

    public function doctorDashboard(Request $request)
    {
        $user = auth()->user();
        $current_user = setNamePrefix(User::find(auth()->user()->id));
        $appointment = Appointment::SetRole(auth()->user());

        $totalappointment = $appointment->where('doctor_id', $user->id)->count();

        $totalpatient = $appointment->distinct()->pluck('user_id')->count();

        $totalearning = EmployeeEarning::where('employee_id', $user->id)->sum('total_amount');

        $total_service = DoctorServiceMapping::where('doctor_id', $user->id)->count();

        $timeZoneSetting = Setting::where('name', 'default_time_zone')->first();
        $timeZone = $timeZoneSetting ? $timeZoneSetting->val : 'UTC';

        $data = [
            'total_appointments' => $totalappointment ?? 0,
            'total_patient' => $totalpatient ?? 0,
            'total_earning' => $totalearning ?? 0,
            'total_service_count' => $total_service ?? 0,

        ];
        return view('backend.dashboard.doctor', compact('data', 'current_user', 'timeZone'));
    }
    public function vendorDashboard(Request $request)
    {
        $current_user = setNamePrefix(User::find(auth()->user()->id));
        $today = Carbon::today();
        $action = $request->action ?? 'reset';
        $date_range = '';
        $userid = auth()->id();
        $location = Clinics::where('vendor_id', $userid)->where('status', 1)->count();
        $service = ClinicsService::where('vendor_id', $userid)->where('status', 1)->count();
        $appointment = Appointment::query();
        $totalappointment_customer = $appointment->with(['cliniccenter', 'clinicservice'])->whereHas('cliniccenter', function ($query) use ($userid) {
            $query->where('vendor_id', $userid);
        })->count();

        $total_patient = User::role('user')->setRolePatients(auth()->user())->count();

        $paymenthistory = $appointment->with(['user', 'clinicservice', 'doctor', 'cliniccenter', 'appointmenttransaction'])->whereHas('cliniccenter', function ($query) use ($userid) {
            $query->where('vendor_id', $userid);
        })
            ->orderByDesc('updated_at')
            ->take(5)
            ->get();

        $childAge = 25;
        $oldAge = 50;

        // OPTIMIZED: Calculate age groups using collection methods (single pass)
        $patient = Appointment::with(['user', 'clinicservice', 'doctor', 'cliniccenter', 'appointmenttransaction'])->whereHas('cliniccenter', function ($query) use ($userid) {
            $query->where('vendor_id', $userid);
        })->get();

        $ageGroups = $patient->map(function ($appointment) use ($today) {
            $dob = optional($appointment->user)->date_of_birth;
            if (!$dob)
                return null;
            return Carbon::parse($dob)->diffInYears($today);
        })->filter()->groupBy(function ($age) use ($childAge, $oldAge) {
            if ($age < $childAge)
                return 'child';
            if ($age >= $oldAge)
                return 'old';
            return 'adult';
        });

        $childPatientCount = $ageGroups->get('child', collect())->count();
        $oldPatientCount = $ageGroups->get('old', collect())->count();
        $adultPatientCount = $ageGroups->get('adult', collect())->count();


        $clinics = Clinics::with(['clinicappointment'])
            ->where('vendor_id', $userid)
            ->where('status', 1)
            ->orderByDesc('updated_at')
            ->get();

        $toplocation = [];

        foreach ($clinics as $clinic) {
            $locationappointmentCount = optional($clinic->clinicappointment)->count();
            $locationtotalAmount = optional($clinic->clinicappointment)->sum('total_amount');

            $toplocation[] = [
                'clinic_name' => $clinic->name,
                'appointment_count' => $locationappointmentCount,
                'total_amount' => $locationtotalAmount,
                'clinic_image' => $clinic->file_url,
            ];
        }

        $upcomingappointments = $appointment->with(['cliniccenter'])->whereHas('cliniccenter', function ($query) use ($userid) {
            $query->where('vendor_id', $userid);
        })
            ->where('start_date_time', '>', now())
            ->where('status', 'confirmed')
            ->orderByDesc('updated_at')
            ->take(5)
            ->get();

        $totalrevenue = CommissionEarning::where('employee_id', $userid)->where('commission_status', '!=', 'pending')->sum('commission_amount');

        // $totalrevenue = $appointmenttransaction->sum('appointmenttransaction.total_amount');
        $total_doctor = Doctor::where('vendor_id', $userid)->where('status', 1)->count();
        $setting = Setting::where('name', 'date_formate')->first();
        $dateformate = $setting ? $setting->val : 'Y-m-d';
        $setting = Setting::where('name', 'time_formate')->first();
        $timeformate = $setting ? $setting->val : 'h:i A';

        $timeZoneSetting = Setting::where('name', 'default_time_zone')->first();
        $timeZone = $timeZoneSetting ? $timeZoneSetting->val : 'UTC';

        $data = [
            'total_appointments' => $totalappointment_customer ?? 0,
            'total_commission' => 0,
            'total_revenue' => $totalrevenue ?? 0,
            'total_new_customers' => $total_patient ?? 0,
            'upcomming_appointments' => $upcomingappointments ?? [],
            'top_services' => [],
            'revenue_chart' => [],
            'total_orders' => 0,
            'product_sales' => 0,
            'total_location' => $location ?? 0,
            'total_service' => $service ?? 0,
            'payment_history' => $paymenthistory ?? [],
            'child_patient_count' => $childPatientCount ?? 0,
            'old_patient_count' => $oldPatientCount ?? 0,
            'adult_patient_count' => $adultPatientCount ?? 0,
            'top_location' => $toplocation ?? [],
            'total_doctor' => $total_doctor ?? 0,
            'dateformate' => $dateformate,
            'timeformate' => $timeformate,
            'timeZone' => $timeZone,
        ];

        $totalServices = [];
        $data['total_commission'] = [];

        $data['total_commission'] = \Currency::format(0);

        $bookings = [];

        $data['top_services'] = [];

        $chartBookingRevenue = [];

        $data['revenue_chart']['xaxis'] = [];
        $data['revenue_chart']['total_bookings'] = [];
        $data['revenue_chart']['total_price'] = [];

        $orders = Order::where(function ($q) {
            $q->orWhereIn('order_group_id', OrderGroup::pluck('id'));
        });

        $data['total_orders'] = $orders->count();

        $data['product_sales'] = \Currency::format($orders->sum('total_admin_earnings'));

        return view('backend.dashboard.vendor', compact('data', 'date_range', 'current_user', 'timeZone'));
    }
    public function vendorDateRange($daterange)
    {
        $current_user = setNamePrefix(User::find(auth()->user()->id));
        $today = Carbon::today();
        $action = request()->action ?? 'reset';
        if ($daterange === null) {
            $startDate = now()->subDays(7)->format('Y-m-d');
            $endDate = now()->format('Y-m-d');
            $date_range = $startDate . ' to ' . $endDate;
        } else {
            $decodedDateRange = urldecode($daterange);
            $dateRangeParts = explode(' to ', $decodedDateRange);
            $startDate = $dateRangeParts[0] ?? date('Y-m-d');
            $endDate = $dateRangeParts[1] ?? date('Y-m-d');
            $date_range = $startDate . ' to ' . $endDate;
        }

        $userid = auth()->id();
        $location = Clinics::where('vendor_id', $userid)->where('created_at', '>=', $startDate)->where('created_at', '<=', $endDate)->where('status', 1)->count();
        $service = ClinicsService::where('vendor_id', $userid)->where('status', 1)->where('created_at', '>=', $startDate)->where('created_at', '<=', $endDate)->count();
        $appointment = Appointment::query();
        $totalappointment_customer = $appointment->with(['cliniccenter', 'clinicservice'])
            ->where(function ($query) use ($startDate, $endDate) {

                $query->whereDate('start_date_time', '>=', $startDate)
                    ->whereDate('start_date_time', '<=', $endDate);
            })->whereHas('cliniccenter', function ($query) use ($userid) {
                $query->where('vendor_id', $userid);
            })->count();

        $patientcount = $appointment->with(['user', 'cliniccenter'])->where(function ($query) use ($startDate, $endDate) {

            $query->whereDate('start_date_time', '>=', $startDate)
                ->whereDate('start_date_time', '<=', $endDate);
        })->whereHas('cliniccenter', function ($query) use ($userid) {
            $query->where('vendor_id', $userid);
        })
            ->orderByDesc('updated_at')
            ->get();

        $childAge = 25;
        $oldAge = 50;

        $ageGroups = $patientcount->map(function ($appointment) use ($today) {
            $dob = optional($appointment->user)->date_of_birth;
            if (!$dob)
                return null;
            return Carbon::parse($dob)->diffInYears($today);
        })->filter()->groupBy(function ($age) use ($childAge, $oldAge) {
            if ($age < $childAge)
                return 'child';
            if ($age >= $oldAge)
                return 'old';
            return 'adult';
        });

        $childPatientCount = $ageGroups->get('child', collect())->count();
        $oldPatientCount = $ageGroups->get('old', collect())->count();
        $adultPatientCount = $ageGroups->get('adult', collect())->count();

        $paymenthistory = Appointment::with(['user', 'clinicservice', 'doctor', 'cliniccenter', 'appointmenttransaction'])
            ->where(function ($query) use ($startDate, $endDate) {

                $query->whereDate('start_date_time', '>=', $startDate)
                    ->whereDate('start_date_time', '<=', $endDate);
            })
            ->whereHas('cliniccenter', function ($query) use ($userid) {
                $query->where('vendor_id', $userid);
            })
            ->orderByDesc('updated_at')
            ->take(5)
            ->get();

        $clinics = Clinics::with([
            'clinicappointment' => function ($query) use ($startDate, $endDate) {
                $query->whereDate('start_date_time', '>=', $startDate)
                    ->whereDate('start_date_time', '<=', $endDate);
            }
        ])
            ->where('vendor_id', $userid)
            ->where('status', 1)
            ->orderByDesc('updated_at')
            ->get();

        $toplocation = [];

        foreach ($clinics as $clinic) {
            $locationappointmentCount = optional($clinic->clinicappointment)->count();
            $locationtotalAmount = optional($clinic->clinicappointment)->sum('total_amount');

            $toplocation[] = [
                'clinic_name' => $clinic->name,
                'appointment_count' => $locationappointmentCount,
                'total_amount' => $locationtotalAmount,
                'clinic_image' => $clinic->file_url,
            ];
        }
        $upcomingappointments = Appointment::with(['cliniccenter'])->whereHas('cliniccenter', function ($query) use ($userid) {
            $query->where('vendor_id', $userid);
        })
            ->whereDate('start_date_time', '>=', $startDate)
            ->whereDate('start_date_time', '<=', $endDate)
            ->where('start_date_time', '>', now())
            ->where('status', 'confirmed')
            ->orderByDesc('updated_at')
            ->take(5)
            ->get();

        $totalrevenue = CommissionEarning::where('employee_id', $userid)->where('commission_status', '!=', 'pending')
            ->WhereHas('getAppointment', function ($appointment) use ($startDate, $endDate) {
                $appointment->whereBetween('start_date_time', [$startDate, $endDate]);
            })
            ->sum('commission_amount');

        $total_doctor = Doctor::where('vendor_id', $userid)->where('created_at', '>=', $startDate)
            ->where('created_at', '<=', $endDate)->where('status', 1)->count();
        $setting = Setting::where('name', 'date_formate')->first();
        $dateformate = $setting ? $setting->val : 'Y-m-d';
        $setting = Setting::where('name', 'time_formate')->first();
        $timeformate = $setting ? $setting->val : 'h:i A';
        $timeZoneSetting = Setting::where('name', 'default_time_zone')->first();
        $timeZone = $timeZoneSetting ? $timeZoneSetting->val : 'UTC';
        $data = [
            'total_appointments' => $totalappointment_customer ?? 0,
            'total_commission' => 0,
            'total_revenue' => $totalrevenue ?? 0,
            'total_new_customers' => $totalappointment_customer ?? 0,
            'upcomming_appointments' => $upcomingappointments ?? [],
            'top_services' => [],
            'revenue_chart' => [],
            'total_orders' => 0,
            'product_sales' => 0,
            'total_location' => $location ?? 0,
            'total_service' => $service ?? 0,
            'payment_history' => $paymenthistory ?? [],
            'child_patient_count' => $childPatientCount ?? 0,
            'old_patient_count' => $oldPatientCount ?? 0,
            'adult_patient_count' => $adultPatientCount ?? 0,
            'top_location' => $toplocation ?? [],
            'total_doctor' => $total_doctor ?? 0,
            'dateformate' => $dateformate,
            'timeformate' => $timeformate,
            'timeZone' => $timeZone,
        ];

        $totalServices = [];
        $data['total_commission'] = [];

        $data['total_commission'] = \Currency::format(0);

        $bookings = [];

        $data['top_services'] = [];

        $chartBookingRevenue = [];

        $data['revenue_chart']['xaxis'] = [];
        $data['revenue_chart']['total_bookings'] = [];
        $data['revenue_chart']['total_price'] = [];

        $orders = Order::where(function ($q) {
            $q->orWhereIn('order_group_id', OrderGroup::pluck('id'));
        });

        $data['total_orders'] = $orders->count();

        $data['product_sales'] = \Currency::format($orders->sum('total_admin_earnings'));

        return view('backend.dashboard.vendor', compact('data', 'date_range', 'current_user', 'timeZone'));
    }
    public function receptionistDashboard(Request $request)
    {
        $current_user = setNamePrefix(User::find(auth()->user()->id));
        $user = auth()->user();

        $receptionist = Receptionist::CheckMultivendor()->where('receptionist_id', $user->id)->pluck('clinic_id');

        $totalappointment = 0;
        $totalpatient = 0;
        $totalearning = 0;
        $totalassigndoctor = 0;
        $upcoming_appointment = [];

        if ($receptionist->isNotEmpty()) {
            $appointment = Appointment::SetRole(auth()->user());
            $totalappointment = $appointment->where('clinic_id', $receptionist)->count();
            $totalpatient = User::with('appointment')->whereHas('appointment.cliniccenter', function ($qry) use ($receptionist) {
                $qry->where('clinic_id', $receptionist);
            })->count();
            $totalearning = $appointment->with('appointmenttransaction')->whereHas('appointmenttransaction', function ($q) {
                $q->where('payment_status', '!=', '0');
            })
                ->where('clinic_id', $receptionist)
                ->selectRaw('SUM(total_amount) as total_amount_sum')
                ->first();

            $totalassigndoctor = DoctorClinicMapping::Where('clinic_id', $receptionist)->count();
        }

        $timeZoneSetting = Setting::where('name', 'default_time_zone')->first();
        $timeZone = $timeZoneSetting ? $timeZoneSetting->val : 'UTC';

        $data = [
            'total_appointments' => $totalappointment ?? 0,
            'total_patient' => $totalpatient ?? 0,
            'total_earning' => $totalearning->total_amount_sum ?? 0,
            'total_assign_doctor' => $totalassigndoctor ?? 0,
        ];

        return view('backend.dashboard.receptionist', compact('data', 'current_user', 'timeZone'));
    }



    private function calculatePatientAgeGroups($labIds)
    {
        if ($labIds->isEmpty()) {
            return [0, 0, 0];
        }

        // Optimized: Calculate age in database instead of PHP loop
        $today = Carbon::today();
        $demographics = Appointment::whereIn('appointments.lab_id', $labIds)
            ->join('users', 'appointments.user_id', '=', 'users.id')
            ->whereNotNull('users.date_of_birth')
            ->selectRaw('
                SUM(CASE WHEN DATEDIFF(?, users.date_of_birth) < 25*365 THEN 1 ELSE 0 END) as child_count,
                SUM(CASE WHEN DATEDIFF(?, users.date_of_birth) >= 50*365 THEN 1 ELSE 0 END) as old_count,
                SUM(CASE WHEN DATEDIFF(?, users.date_of_birth) >= 25*365 
                          AND DATEDIFF(?, users.date_of_birth) < 50*365 THEN 1 ELSE 0 END) as adult_count
            ', [$today, $today, $today, $today])
            ->first();

        return [
            (int) ($demographics->child_count ?? 0),
            (int) ($demographics->old_count ?? 0),
            (int) ($demographics->adult_count ?? 0),
        ];
    }








    // public function getRevenuechartData(Request $request, $type)
    // {

    //     $startDate = $request->input('start_date');
    //     $endDate = $request->input('end_date');

    //     $user = auth()->user();
    //     $userid = $user->id;

    //     $date_range_string = $startDate . ' to ' . $endDate;

    //     $currentMonth = Carbon::now()->month;
    //     $currentYear = Carbon::now()->year;

    //     if ($type == 'Year') {

    //         $monthlyTotals = Appointment::CheckMultivendor()->selectRaw('YEAR(start_date_time) as year')
    //             ->selectRaw('MONTH(start_date_time) as month')
    //             ->selectRaw('SUM(total_amount) as total_amount')
    //             ->where('status', 'checkout')
    //             ->groupByRaw('YEAR(start_date_time), MONTH(start_date_time)')
    //             ->orderByRaw('YEAR(start_date_time), MONTH(start_date_time)')
    //             ->get();


    //         if (auth()->user()->hasRole('vendor')) {
    //             $monthlyTotals = CommissionEarning::where('employee_id', $userid)->where('commission_status', '!=', 'pending')
    //                 ->join('appointments', 'commission_earnings.commissionable_id', '=', 'appointments.id')
    //                 ->selectRaw('YEAR(appointments.start_date_time) as year, MONTH(appointments.start_date_time) as month, SUM(commission_earnings.commission_amount) as total_amount')
    //                 ->groupByRaw('YEAR(appointments.start_date_time), MONTH(appointments.start_date_time)')
    //                 ->orderByRaw('YEAR(appointments.start_date_time), MONTH(appointments.start_date_time)')
    //                 ->get();
    //         }
    //         $chartData = [];

    //         for ($month = 1; $month <= 12; $month++) {
    //             $found = false;
    //             foreach ($monthlyTotals as $total) {
    //                 if ((int) $total->month === $month) {
    //                     $total_amount = (float) $total->total_amount;
    //                     $chartData[] = round($total_amount, 2);
    //                     $found = true;
    //                     break;
    //                 }
    //             }
    //             if (!$found) {
    //                 $chartData[] = 0;
    //             }
    //         }
    //         ;
    //         $pharmaCommisionEarning = CommissionEarning::where([
    //             'commissionable_type' => 'Modules\Appointment\Models\PatientEncounter',
    //             'user_type' => 'admin',
    //             'commission_status' => 'paid'
    //         ])->whereYear('updated_at', $currentYear)->sum('commission_amount');
    //         if (!empty($chartData)) {
    //             $chartData[count($chartData) - 1] += $pharmaCommisionEarning;
    //         }

    //         $category = [
    //             __('dashboard.Jan'),
    //             __('dashboard.Feb'),
    //             __('dashboard.Mar'),
    //             __('dashboard.Apr'),
    //             __('dashboard.May'),
    //             __('dashboard.Jun'),
    //             __('dashboard.Jul'),
    //             __('dashboard.Aug'),
    //             __('dashboard.Sep'),
    //             __('dashboard.Oct'),
    //             __('dashboard.Nov'),
    //             __('dashboard.Dec')
    //         ];
    //     } else if ($type == 'Month') {

    //         $firstWeek = Carbon::now()->startOfMonth()->week;

    //         $monthlyWeekTotals = Appointment::CheckMultivendor()->selectRaw('YEAR(start_date_time) as year, MONTH(start_date_time) as month, WEEK(start_date_time) as week, COALESCE(SUM(total_amount), 0) as total_amount')
    //             ->where('status', 'checkout')
    //             ->whereYear('start_date_time', $currentYear)
    //             ->whereMonth('start_date_time', $currentMonth)
    //             ->groupBy('year', 'month', 'week')
    //             ->orderBy('year')
    //             ->orderBy('month')
    //             ->orderBy('week')
    //             ->get();

    //         if (auth()->user()->hasRole('vendor')) {

    //             $monthlyWeekTotals = CommissionEarning::where('employee_id', $userid)
    //                 ->where('commission_status', '!=', 'pending')
    //                 ->join('appointments', 'commission_earnings.commissionable_id', '=', 'appointments.id') // assuming commissionable_id relates to appointments
    //                 ->selectRaw('YEAR(appointments.start_date_time) as year, MONTH(appointments.start_date_time) as month, WEEK(appointments.start_date_time) as week, COALESCE(SUM(commission_earnings.commission_amount), 0) as total_amount')
    //                 ->whereYear('appointments.start_date_time', $currentYear)
    //                 ->whereMonth('appointments.start_date_time', $currentMonth)
    //                 ->groupBy('year', 'month', 'week')
    //                 ->orderBy('year')
    //                 ->orderBy('month')
    //                 ->orderBy('week')
    //                 ->get();
    //         }

    //         $chartData = [];


    //         for ($i = $firstWeek; $i <= $firstWeek + 4; $i++) {
    //             $found = false;

    //             foreach ($monthlyWeekTotals as $total) {

    //                 if ((int) $total->month === $currentMonth && (int) $total->week === $i) {
    //                     $total_amount = (float) $total->total_amount;
    //                     $chartData[] = round($total_amount, 2);
    //                     $found = true;
    //                     break;
    //                 }
    //             }
    //             if (!$found) {
    //                 $chartData[] = 0;
    //             }
    //         }
    //         $pharmaCommisionEarning = CommissionEarning::where([
    //             'commissionable_type' => 'Modules\Appointment\Models\PatientEncounter',
    //             'user_type' => 'admin',
    //             'commission_status' => 'paid'
    //         ])->sum('commission_amount');

    //         // Add to last week's value
    //         if (!empty($chartData)) {
    //             $chartData[count($chartData) - 1] += $pharmaCommisionEarning;
    //         }
    //         $category = [__('messages.week_1'), __('messages.week_2'), __('messages.week_3'), __('messages.week_4'), __('messages.week_5')];
    //     } else if ($type == 'Week') {

    //         $currentWeekStartDate = Carbon::now()->startOfWeek();
    //         $lastDayOfWeek = Carbon::now()->endOfWeek();

    //         $weeklyDayTotals = Appointment::CheckMultivendor()->selectRaw('DAY(start_date_time) as day, COALESCE(SUM(total_amount), 0) as total_amount')
    //             ->where('status', 'checkout')
    //             ->whereYear('start_date_time', $currentYear)
    //             ->whereMonth('start_date_time', $currentMonth)
    //             ->whereBetween('start_date_time', [$currentWeekStartDate, $currentWeekStartDate->copy()->addDays(6)])
    //             ->groupBy('day')
    //             ->orderBy('day')
    //             ->get();

    //         if (auth()->user()->hasRole('vendor')) {

    //             $weeklyDayTotals = CommissionEarning::where('employee_id', $userid)
    //                 ->where('commission_status', '!=', 'pending')
    //                 ->join('appointments', 'commission_earnings.commissionable_id', '=', 'appointments.id')
    //                 ->selectRaw('DAY(appointments.start_date_time) as day, COALESCE(SUM(commission_earnings.commission_amount), 0) as total_amount')
    //                 ->where('appointments.status', 'checkout')
    //                 ->whereYear('appointments.start_date_time', $currentYear)
    //                 ->whereMonth('appointments.start_date_time', $currentMonth)
    //                 ->whereBetween('appointments.start_date_time', [$currentWeekStartDate, $currentWeekStartDate->copy()->addDays(6)])
    //                 ->groupBy('day')
    //                 ->orderBy('day')
    //                 ->get();

    //         }

    //         $chartData = [];

    //         for ($day = $currentWeekStartDate; $day <= $lastDayOfWeek; $day->addDay()) {
    //             $found = false;

    //             foreach ($weeklyDayTotals as $total) {
    //                 if ((int) $total->day === $day->day) {
    //                     $total_amount = (float) $total->total_amount;
    //                     $chartData[] = round($total_amount, 2);
    //                     $found = true;
    //                     break;
    //                 }
    //             }

    //             if (!$found) {
    //                 $chartData[] = 0;
    //             }
    //         }
    //         ;
    //         $pharmaCommisionEarning = CommissionEarning::where([
    //             'commissionable_type' => 'Modules\Appointment\Models\PatientEncounter',
    //             'user_type' => 'admin',
    //             'commission_status' => 'paid'
    //         ])->sum('commission_amount');

    //         // Add to Sunday (last day)
    //         if (!empty($chartData)) {
    //             $chartData[count($chartData) - 1] += $pharmaCommisionEarning;
    //         }

    //         $category = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
    //     } else {
    //         $monthlyTotals = Appointment::CheckMultivendor()->selectRaw('YEAR(start_date_time) as year')
    //             ->selectRaw('MONTH(start_date_time) as month')
    //             ->selectRaw('SUM(total_amount) as total_amount')
    //             ->where('status', 'checkout')
    //             ->whereBetween('start_date_time', [$startDate, $endDate])
    //             ->groupByRaw('YEAR(start_date_time), MONTH(start_date_time)')
    //             ->orderByRaw('YEAR(start_date_time), MONTH(start_date_time)')
    //             ->get();

    //         if (auth()->user()->hasRole('vendor')) {
    //             $monthlyTotals = CommissionEarning::where('employee_id', $userid)
    //                 ->where('commission_status', '!=', 'pending')
    //                 ->join('appointments', 'commission_earnings.commissionable_id', '=', 'appointments.id')
    //                 ->selectRaw('YEAR(appointments.start_date_time) as year, MONTH(appointments.start_date_time) as month, SUM(commission_earnings.commission_amount) as total_amount')
    //                 ->whereBetween('appointments.start_date_time', [$startDate, $endDate])
    //                 ->groupByRaw('YEAR(appointments.start_date_time), MONTH(appointments.start_date_time)')
    //                 ->orderByRaw('YEAR(appointments.start_date_time), MONTH(appointments.start_date_time)')
    //                 ->get();
    //         }

    //         $chartData = [];

    //         $startDateObj = \Carbon\Carbon::parse($startDate);
    //         $endDateObj = \Carbon\Carbon::parse($endDate);

    //         $category = [];

    //         if ($startDateObj->year == $endDateObj->year) {
    //             $category = [
    //                 "Jan",
    //                 "Feb",
    //                 "Mar",
    //                 "Apr",
    //                 "May",
    //                 "Jun",
    //                 "Jul",
    //                 "Aug",
    //                 "Sep",
    //                 "Oct",
    //                 "Nov",
    //                 "Dec"
    //             ];

    //             for ($month = 1; $month <= 12; $month++) {
    //                 $totalAmount = $monthlyTotals->where('month', $month)->sum('total_amount');
    //                 $total_amount = (float) $totalAmount;
    //                 $chartData[] = round($total_amount, 2);
    //             }
    //         } else {
    //             for ($year = $startDateObj->year; $year <= $endDateObj->year; $year++) {
    //                 $monthStart = ($year == $startDateObj->year) ? $startDateObj->month : 1;
    //                 $monthEnd = ($year == $endDateObj->year) ? $endDateObj->month : 12;

    //                 for ($month = $monthStart; $month <= $monthEnd; $month++) {
    //                     $category[] = date("M", mktime(0, 0, 0, $month, 1));

    //                     $totalAmount = $monthlyTotals->where('month', $month)->sum('total_amount');
    //                     $total_amount = (float) $totalAmount;
    //                     $chartData[] = round($total_amount, 2);
    //                 }
    //             }
    //         }
    //     }

    //     $data = [

    //         'chartData' => $chartData,
    //         'category' => $category

    //     ];

    //     return response()->json(['data' => $data, 'status' => true]);
    // }
    public function getRevenuechartData(Request $request, $type)
    {
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');

        $user = auth()->user();
        $userId = $user->id;
        $now = Carbon::now();
        $currentMonth = $now->month;
        $currentYear = $now->year;

        $chartData = [];
        $category = [];

        // Enhanced helper to support optional date filtering
        $getPharmaCommission = function ($start = null, $end = null) use ($currentMonth, $currentYear) {
            $query = CommissionEarning::where([
                'commissionable_type' => 'Modules\Appointment\Models\PatientEncounter',
                'user_type' => 'admin'
            ])->whereIn('commission_status', ['paid', 'unpaid']);

            if ($start && $end) {
                $query->whereBetween('updated_at', [$start, $end]);
            } else {
                $query->whereYear('updated_at', $currentYear);

            }

            return $query->sum('commission_amount');
        };


        if ($type == 'Year') {

            $monthlyTotals = Appointment::CheckMultivendor()
                ->leftJoin('appointment_transactions', function ($join) {
                    $join->on('appointments.id', '=', 'appointment_transactions.appointment_id')
                        ->where('appointment_transactions.payment_status', '=', 1);
                })
                ->leftJoin('patient_encounters', 'appointments.id', '=', 'patient_encounters.appointment_id') // Join with encounters
                ->leftJoin('billing_record', function ($join) {
                    $join->on('patient_encounters.id', '=', 'billing_record.encounter_id')
                        ->where('billing_record.payment_status', '=', 1);
                })
                ->selectRaw('YEAR(appointments.start_date_time) as year')
                ->selectRaw('MONTH(appointments.start_date_time) as month')
                ->selectRaw('SUM(COALESCE(NULLIF(billing_record.final_total_amount, 0), appointment_transactions.total_amount, appointments.total_amount)) as total_amount') // Use billing amount if exists, else transaction amount, else appointment total_amount
                ->where('appointments.status', 'checkout')
                ->where(function ($query) {
                    $query->whereNotNull('appointment_transactions.id')
                        ->orWhereNotNull('billing_record.id')
                        ->orWhere(function ($q) {
                            // Include appointments with checkout status and total_amount > 0 (for seed data without transactions)
                            $q->whereNull('appointment_transactions.id')
                                ->whereNull('billing_record.id')
                                ->where('appointments.total_amount', '>', 0);
                        });
                })
                ->groupByRaw('YEAR(appointments.start_date_time), MONTH(appointments.start_date_time)')
                ->orderByRaw('YEAR(appointments.start_date_time), MONTH(appointments.start_date_time)')
                ->get();

            if ($user->hasRole('vendor')) {
                $monthlyTotals = CommissionEarning::where('commission_earnings.employee_id', $userId)
                    ->where('commission_earnings.commission_status', '!=', 'pending')
                    ->where('commission_earnings.user_type', 'vendor')
                    ->join('appointments', 'commission_earnings.commissionable_id', '=', 'appointments.id')
                    ->leftJoin('patient_encounters', 'appointments.id', '=', 'patient_encounters.appointment_id')
                    ->leftJoin('billing_record', 'patient_encounters.id', '=', 'billing_record.encounter_id')
                    ->selectRaw('YEAR(appointments.start_date_time) as year, MONTH(appointments.start_date_time) as month, SUM(commission_earnings.commission_amount + COALESCE(billing_record.bed_charges, 0)) as total_amount')
                    ->groupByRaw('YEAR(appointments.start_date_time), MONTH(appointments.start_date_time)')
                    ->orderByRaw('YEAR(appointments.start_date_time), MONTH(appointments.start_date_time)')
                    ->get();
            }

            $pharmaMonthlyEarnings = CommissionEarning::where([
                'commissionable_type' => 'Modules\Appointment\Models\PatientEncounter',
                'user_type' => 'admin'
            ])->whereIn('commission_status', ['paid', 'unpaid'])
                ->whereYear('updated_at', $currentYear)
                ->selectRaw('MONTH(updated_at) as month, SUM(commission_amount) as total_amount')
                ->groupBy('month')
                ->pluck('total_amount', 'month');

            for ($month = 1; $month <= 12; $month++) {
                $amount = optional($monthlyTotals->first(function ($item) use ($month, $currentYear) {
                    return $item->month == $month && $item->year == $currentYear;
                }))->total_amount ?? 0;
                $pharmaAmount = $pharmaMonthlyEarnings->get($month, 0);

                if ($user->hasRole('vendor')) {
                    $chartData[] = round($amount, 2);
                } else {
                    $chartData[] = round($amount + $pharmaAmount, 2);
                }
            }

            $category = [
                __('dashboard.Jan'),
                __('dashboard.Feb'),
                __('dashboard.Mar'),
                __('dashboard.Apr'),
                __('dashboard.May'),
                __('dashboard.Jun'),
                __('dashboard.Jul'),
                __('dashboard.Aug'),
                __('dashboard.Sep'),
                __('dashboard.Oct'),
                __('dashboard.Nov'),
                __('dashboard.Dec')
            ];
        } elseif ($type == 'Month') {
            $lastDay = Carbon::now()->endOfMonth()->day;
            $maxWeeks = min(ceil($lastDay / 7), 7);

            $monthlyWeekTotals = Appointment::CheckMultivendor()
                ->leftJoin('appointment_transactions', function ($join) {
                    $join->on('appointments.id', '=', 'appointment_transactions.appointment_id')
                        ->where('appointment_transactions.payment_status', '=', 1);
                })
                ->leftJoin('patient_encounters', 'appointments.id', '=', 'patient_encounters.appointment_id')
                ->leftJoin('billing_record', function ($join) {
                    $join->on('patient_encounters.id', '=', 'billing_record.encounter_id')
                        ->where('billing_record.payment_status', '=', 1);
                })
                ->selectRaw('FLOOR((DAY(appointments.start_date_time) - 1) / 7) + 1 as week, COALESCE(SUM(COALESCE(NULLIF(billing_record.final_total_amount, 0), appointment_transactions.total_amount, appointments.total_amount)), 0) as total_amount')
                ->where('appointments.status', 'checkout')
                ->where(function ($query) {
                    $query->whereNotNull('appointment_transactions.id')
                        ->orWhereNotNull('billing_record.id')
                        ->orWhere(function ($q) {
                            $q->whereNull('appointment_transactions.id')
                                ->whereNull('billing_record.id')
                                ->where('appointments.total_amount', '>', 0);
                        });
                })
                ->whereYear('appointments.start_date_time', $currentYear)
                ->whereMonth('appointments.start_date_time', $currentMonth)
                ->groupBy(DB::raw('FLOOR((DAY(appointments.start_date_time) - 1) / 7) + 1'))
                ->orderBy('week')
                ->get()
                ->keyBy('week');

            if ($user->hasRole('vendor')) {
                $monthlyWeekTotals = CommissionEarning::where('commission_earnings.employee_id', $userId)
                    ->where('commission_earnings.commission_status', '!=', 'pending')
                    ->where('commission_earnings.user_type', 'vendor')
                    ->join('appointments', 'commission_earnings.commissionable_id', '=', 'appointments.id')
                    ->leftJoin('patient_encounters', 'appointments.id', '=', 'patient_encounters.appointment_id')
                    ->leftJoin('billing_record', 'patient_encounters.id', '=', 'billing_record.encounter_id')
                    ->selectRaw('FLOOR((DAY(appointments.start_date_time) - 1) / 7) + 1 as week, COALESCE(SUM(commission_earnings.commission_amount + COALESCE(billing_record.bed_charges, 0)), 0) as total_amount')
                    ->whereYear('appointments.start_date_time', $currentYear)
                    ->whereMonth('appointments.start_date_time', $currentMonth)
                    ->groupBy(DB::raw('FLOOR((DAY(appointments.start_date_time) - 1) / 7) + 1'))
                    ->orderBy('week')
                    ->get()
                    ->keyBy('week');
            }

            $pharmaWeeklyEarnings = CommissionEarning::where([
                'commissionable_type' => 'Modules\Appointment\Models\PatientEncounter',
                'user_type' => 'admin'
            ])->whereIn('commission_status', ['paid', 'unpaid'])
                ->whereYear('updated_at', $currentYear)
                ->whereMonth('updated_at', $currentMonth)
                ->selectRaw('FLOOR((DAY(updated_at) - 1) / 7) + 1 as week, SUM(commission_amount) as total_amount')
                ->groupBy('week')
                ->pluck('total_amount', 'week');

            $chartData = [];
            for ($week = 1; $week <= $maxWeeks; $week++) {
                $weekTotal = $monthlyWeekTotals->get($week);
                $amount = $weekTotal ? $weekTotal->total_amount : 0;
                $pharmaAmount = $pharmaWeeklyEarnings->get($week, 0);

                if ($user->hasRole('vendor')) {
                    $chartData[] = round($amount, 2);
                } else {
                    $chartData[] = round($amount + $pharmaAmount, 2);
                }
            }

            $category = [];
            for ($w = 1; $w <= $maxWeeks; $w++) {
                $category[] = __('messages.week_' . $w);
            }
        } elseif ($type == 'Week') {
            $weekStart = $now->copy()->startOfWeek(Carbon::MONDAY);
            $weekEnd = $now->copy()->endOfWeek(Carbon::SUNDAY);
            $currentWeekStartDate = $weekStart; // Define the variable

            $weeklyDayTotals = Appointment::CheckMultivendor()
                ->leftJoin('appointment_transactions', function ($join) {
                    $join->on('appointments.id', '=', 'appointment_transactions.appointment_id')
                        ->where('appointment_transactions.payment_status', '=', 1);
                })
                ->leftJoin('patient_encounters', 'appointments.id', '=', 'patient_encounters.appointment_id') // Join with encounters
                ->leftJoin('billing_record', function ($join) {
                    $join->on('patient_encounters.id', '=', 'billing_record.encounter_id')
                        ->where('billing_record.payment_status', '=', 1);
                })
                ->selectRaw('DAY(appointments.start_date_time) as day, COALESCE(SUM(COALESCE(NULLIF(billing_record.final_total_amount, 0), appointment_transactions.total_amount, appointments.total_amount)), 0) as total_amount') // Use billing amount if exists, else transaction amount, else appointment total_amount
                ->where('appointments.status', 'checkout')
                ->where(function ($query) {
                    $query->whereNotNull('appointment_transactions.id')
                        ->orWhereNotNull('billing_record.id')
                        ->orWhere(function ($q) {
                            // Include appointments with checkout status and total_amount > 0 (for seed data without transactions)
                            $q->whereNull('appointment_transactions.id')
                                ->whereNull('billing_record.id')
                                ->where('appointments.total_amount', '>', 0);
                        });
                })
                ->whereYear('appointments.start_date_time', $currentYear)
                ->whereMonth('appointments.start_date_time', $currentMonth)
                ->whereBetween('appointments.start_date_time', [$currentWeekStartDate, $currentWeekStartDate->copy()->addDays(6)])
                ->groupBy(DB::raw('DAY(appointments.start_date_time)'))
                ->orderBy(DB::raw('DAY(appointments.start_date_time)'))
                ->get();

            if ($user->hasRole('vendor')) {
                $weeklyDayTotals = CommissionEarning::where('commission_earnings.employee_id', $userId)
                    ->where('commission_earnings.commission_status', '!=', 'pending')
                    ->where('commission_earnings.user_type', 'vendor')
                    ->join('appointments', 'commission_earnings.commissionable_id', '=', 'appointments.id')
                    ->leftJoin('patient_encounters', 'appointments.id', '=', 'patient_encounters.appointment_id')
                    ->leftJoin('billing_record', 'patient_encounters.id', '=', 'billing_record.encounter_id')
                    ->selectRaw('DAY(appointments.start_date_time) as day, COALESCE(SUM(commission_earnings.commission_amount + COALESCE(billing_record.bed_charges, 0)), 0) as total_amount')
                    ->where('appointments.status', 'checkout')
                    ->whereYear('appointments.start_date_time', $currentYear)
                    ->whereMonth('appointments.start_date_time', $currentMonth)
                    ->whereBetween('appointments.start_date_time', [$currentWeekStartDate, $currentWeekStartDate->copy()->addDays(6)])
                    ->groupBy(DB::raw('DAY(appointments.start_date_time)'))
                    ->orderBy(DB::raw('DAY(appointments.start_date_time)'))
                    ->get();
            }

            $pharmaDailyEarnings = CommissionEarning::where([
                'commissionable_type' => 'Modules\Appointment\Models\PatientEncounter',
                'user_type' => 'admin'
            ])->whereIn('commission_status', ['paid', 'unpaid'])
                ->whereBetween('updated_at', [$weekStart->copy()->toDateString(), $weekEnd->copy()->toDateString()])
                ->selectRaw('DAY(updated_at) as day, SUM(commission_amount) as total_amount')
                ->groupBy('day')
                ->pluck('total_amount', 'day');

            for ($day = $weekStart->copy(); $day->lte($weekEnd); $day->addDay()) {
                $dayNumber = (int) $day->format('d');
                $amount = optional($weeklyDayTotals->firstWhere('day', $dayNumber))->total_amount ?? 0;
                $pharmaAmount = $pharmaDailyEarnings->get($dayNumber, 0);

                if ($user->hasRole('vendor')) {
                    $chartData[] = round($amount, 2);
                } else {
                    $chartData[] = round($amount + $pharmaAmount, 2);
                }
            }

            $category = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
        } else {
            // For custom date ranges, determine the best grouping based on range length
            $startDateObj = \Carbon\Carbon::parse($startDate);
            $endDateObj = \Carbon\Carbon::parse($endDate);
            $daysDifference = $startDateObj->diffInDays($endDateObj);

            if ($daysDifference <= 7) {
                // For ranges <= 7 days, show daily data
                $monthlyTotals = Appointment::CheckMultivendor()
                    ->leftJoin('appointment_transactions', function ($join) {
                        $join->on('appointments.id', '=', 'appointment_transactions.appointment_id')
                            ->where('appointment_transactions.payment_status', '=', 1);
                    })
                    ->leftJoin('patient_encounters', 'appointments.id', '=', 'patient_encounters.appointment_id') // Join with encounters
                    ->leftJoin('billing_record', function ($join) {
                        $join->on('patient_encounters.id', '=', 'billing_record.encounter_id')
                            ->where('billing_record.payment_status', '=', 1);
                    })
                    ->selectRaw('DATE(appointments.start_date_time) as date')
                    ->selectRaw('SUM(COALESCE(NULLIF(billing_record.final_total_amount, 0), appointment_transactions.total_amount, appointments.total_amount)) as total_amount') // Use billing amount if exists, else transaction amount, else appointment total_amount
                    ->where('appointments.status', 'checkout')
                    ->where(function ($query) {
                        $query->whereNotNull('appointment_transactions.id')
                            ->orWhereNotNull('billing_record.id')
                            ->orWhere(function ($q) {
                                // Include appointments with checkout status and total_amount > 0 (for seed data without transactions)
                                $q->whereNull('appointment_transactions.id')
                                    ->whereNull('billing_record.id')
                                    ->where('appointments.total_amount', '>', 0);
                            });
                    })
                    ->whereBetween('appointments.start_date_time', [$startDate, $endDate])
                    ->groupBy(DB::raw('DATE(appointments.start_date_time)'))
                    ->orderBy(DB::raw('DATE(appointments.start_date_time)'))
                    ->get();
            } else {
                // For longer ranges, show monthly data
                $monthlyTotals = Appointment::CheckMultivendor()
                    ->leftJoin('appointment_transactions', function ($join) {
                        $join->on('appointments.id', '=', 'appointment_transactions.appointment_id')
                            ->where('appointment_transactions.payment_status', '=', 1);
                    })
                    ->leftJoin('patient_encounters', 'appointments.id', '=', 'patient_encounters.appointment_id') // Join with encounters
                    ->leftJoin('billing_record', function ($join) {
                        $join->on('patient_encounters.id', '=', 'billing_record.encounter_id')
                            ->where('billing_record.payment_status', '=', 1);
                    })
                    ->selectRaw('YEAR(appointments.start_date_time) as year')
                    ->selectRaw('MONTH(appointments.start_date_time) as month')
                    ->selectRaw('SUM(COALESCE(NULLIF(billing_record.final_total_amount, 0), appointment_transactions.total_amount, appointments.total_amount)) as total_amount') // Use billing amount if exists, else transaction amount, else appointment total_amount
                    ->where('appointments.status', 'checkout')
                    ->where(function ($query) {
                        $query->whereNotNull('appointment_transactions.id')
                            ->orWhereNotNull('billing_record.id')
                            ->orWhere(function ($q) {
                                // Include appointments with checkout status and total_amount > 0 (for seed data without transactions)
                                $q->whereNull('appointment_transactions.id')
                                    ->whereNull('billing_record.id')
                                    ->where('appointments.total_amount', '>', 0);
                            });
                    })
                    ->whereBetween('appointments.start_date_time', [$startDate, $endDate])
                    ->groupByRaw('YEAR(appointments.start_date_time), MONTH(appointments.start_date_time)')
                    ->orderByRaw('YEAR(appointments.start_date_time), MONTH(appointments.start_date_time)')
                    ->get();
            }

            if (auth()->user()->hasRole('vendor')) {
                if ($daysDifference <= 7) {
                    // For ranges <= 7 days, show daily data
                    $monthlyTotals = CommissionEarning::where('commission_earnings.employee_id', $userId)
                        ->where('commission_earnings.commission_status', '!=', 'pending')
                        ->where('commission_earnings.user_type', 'vendor')
                        ->join('appointments', 'commission_earnings.commissionable_id', '=', 'appointments.id')
                        ->leftJoin('patient_encounters', 'appointments.id', '=', 'patient_encounters.appointment_id')
                        ->leftJoin('billing_record', 'patient_encounters.id', '=', 'billing_record.encounter_id')
                        ->selectRaw('DATE(appointments.start_date_time) as date, COALESCE(SUM(commission_earnings.commission_amount + COALESCE(billing_record.bed_charges, 0)), 0) as total_amount')
                        ->whereBetween('appointments.start_date_time', [$startDate, $endDate])
                        ->groupBy(DB::raw('DATE(appointments.start_date_time)'))
                        ->orderBy(DB::raw('DATE(appointments.start_date_time)'))
                        ->get();
                } else {
                    // For longer ranges, show monthly data
                    $monthlyTotals = CommissionEarning::where('commission_earnings.employee_id', $userId)
                        ->where('commission_earnings.commission_status', '!=', 'pending')
                        ->where('commission_earnings.user_type', 'vendor')
                        ->join('appointments', 'commission_earnings.commissionable_id', '=', 'appointments.id')
                        ->leftJoin('patient_encounters', 'appointments.id', '=', 'patient_encounters.appointment_id')
                        ->leftJoin('billing_record', 'patient_encounters.id', '=', 'billing_record.encounter_id')
                        ->selectRaw('YEAR(appointments.start_date_time) as year, MONTH(appointments.start_date_time) as month, COALESCE(SUM(commission_earnings.commission_amount + COALESCE(billing_record.bed_charges, 0)), 0) as total_amount')
                        ->whereBetween('appointments.start_date_time', [$startDate, $endDate])
                        ->groupByRaw('YEAR(appointments.start_date_time), MONTH(appointments.start_date_time)')
                        ->orderByRaw('YEAR(appointments.start_date_time), MONTH(appointments.start_date_time)')
                        ->get();
                }
            }

            $chartData = [];
            $category = [];

            if ($daysDifference <= 7) {
                // Handle daily pharmacological data
                $pharmaDailyEarnings = CommissionEarning::where([
                    'commissionable_type' => 'Modules\Appointment\Models\PatientEncounter',
                    'user_type' => 'admin'
                ])->whereIn('commission_status', ['paid', 'unpaid'])
                    ->whereBetween('updated_at', [$startDate, $endDate])
                    ->selectRaw('DATE(updated_at) as date, SUM(commission_amount) as total_amount')
                    ->groupBy('date')
                    ->pluck('total_amount', 'date');

                // Handle daily data
                $currentDate = $startDateObj->copy();
                while ($currentDate <= $endDateObj) {
                    $dateStr = $currentDate->format('Y-m-d');
                    $category[] = $currentDate->format('M d');

                    $totalAmount = $monthlyTotals->where('date', $dateStr)->sum('total_amount');
                    $pharmaAmount = $pharmaDailyEarnings->get($dateStr, 0);

                    if ($user->hasRole('vendor')) {
                        $chartData[] = round($totalAmount, 2);
                    } else {
                        $chartData[] = round($totalAmount + $pharmaAmount, 2);
                    }

                    $currentDate->addDay();
                }
            } else {
                // Handle monthly pharmacological data
                $pharmaMonthlyEarnings = CommissionEarning::where([
                    'commissionable_type' => 'Modules\Appointment\Models\PatientEncounter',
                    'user_type' => 'admin'
                ])->whereIn('commission_status', ['paid', 'unpaid'])
                    ->whereBetween('updated_at', [$startDate, $endDate])
                    ->selectRaw('YEAR(updated_at) as year, MONTH(updated_at) as month, SUM(commission_amount) as total_amount')
                    ->groupBy('year', 'month')
                    ->get();

                // Handle monthly data
                if ($startDateObj->year == $endDateObj->year) {
                    // Same year - show months from start to end
                    $monthStart = $startDateObj->month;
                    $monthEnd = $endDateObj->month;

                    for ($month = $monthStart; $month <= $monthEnd; $month++) {
                        $category[] = date("M", mktime(0, 0, 0, $month, 1));

                        $totalAmount = $monthlyTotals->where('month', $month)->sum('total_amount');
                        $pharmaAmount = $pharmaMonthlyEarnings->where('month', $month)->sum('total_amount');

                        if ($user->hasRole('vendor')) {
                            $chartData[] = round($totalAmount, 2);
                        } else {
                            $chartData[] = round($totalAmount + $pharmaAmount, 2);
                        }
                    }
                } else {
                    // Different years - show all months in range
                    for ($year = $startDateObj->year; $year <= $endDateObj->year; $year++) {
                        $monthStart = ($year == $startDateObj->year) ? $startDateObj->month : 1;
                        $monthEnd = ($year == $endDateObj->year) ? $endDateObj->month : 12;

                        for ($month = $monthStart; $month <= $monthEnd; $month++) {
                            $category[] = date("M Y", mktime(0, 0, 0, $month, 1, $year));

                            $totalAmount = $monthlyTotals->where('month', $month)->where('year', $year)->sum('total_amount');
                            $pharmaAmount = $pharmaMonthlyEarnings->where('month', $month)->where('year', $year)->sum('total_amount');

                            if ($user->hasRole('vendor')) {
                                $chartData[] = round($totalAmount, 2);
                            } else {
                                $chartData[] = round($totalAmount + $pharmaAmount, 2);
                            }
                        }
                    }
                }
            }

        }

        return response()->json([
            'data' => [
                'chartData' => $chartData,
                'category' => $category
            ],
            'status' => true
        ]);
    }

    public function getAppointments(Request $request)
    {
        $user = auth()->user();

        $data = Appointment::with('user')->where('doctor_id', $user->id)->get();

        $timezone = Setting::where('name', 'default_time_zone')->value('val') ?? 'UTC';

        $data->transform(function ($appointment) use ($timezone) {
            $service = ClinicsService::with('systemservice')->find($appointment->service_id);
            $appointment->service_name = $service ? $service->name ?? null : null;

            $appointment->start_date_time = Carbon::parse($appointment->start_date_time)->setTimezone($timezone)->format('Y-m-d H:i:s');

            return $appointment;
        });

        return response()->json(['data' => $data, 'status' => true]);
    }


    public function getClinicAppointments(Request $request)
    {
        $user = auth()->user();


        $clinic_id = Receptionist::where('receptionist_id', $user->id)->pluck('clinic_id');

        $data = Appointment::with('user')->where('clinic_id', $clinic_id)->get();

        $timezone = Setting::where('name', 'default_time_zone')->value('val') ?? 'UTC';

        $data->transform(function ($appointment) use ($timezone) {
            $service = ClinicsService::with('systemservice')->find($appointment->service_id);
            $appointment->service_name = $service ? $service->name ?? null : null;

            $appointment->start_date_time = Carbon::parse($appointment->start_date_time)->setTimezone($timezone)->format('Y-m-d H:i:s');

            return $appointment;
        });
        return response()->json(['data' => $data, 'status' => true]);
    }


    public function getAjaxList(Request $request)
    {
        // dd("dfsds");
        $items = [];
        $value = $request->q;

        $auth_user = auth()->user();

        switch ($request->type) {
            case 'service':
                $items = ClinicsService::CheckMultivendor()->select('id', 'name as text')->where('status', 1)->get();
                break;
            case 'category':
                $items = ClinicsCategory::select('id', 'name as text')->where('status', 1)->where('featured', 1)->get();
                break;
            case 'clinic':
                $items = Clinics::CheckMultivendor()->select('id', 'name as text')->where('status', 1)->get();
                break;
            case 'doctor':
                $items = Doctor::CheckMultivendor()->with('user:id,first_name,last_name')
                    ->whereHas('user', function ($query) {
                        $query->where('status', 1);
                    })
                    ->get()
                    ->map(function ($doctor) {
                        return [
                            'id' => $doctor->id,
                            'text' => optional($doctor->user)->first_name . ' ' . optional($doctor->user)->last_name,
                        ];
                    });
                break;
            case 'blog':

                $items = Blog::select('id', 'title as text')->where('status', 1)->get();
                break;
            case 'medicine':
                $items = class_exists('Modules\Pharma\Models\Medicine')
                    ? \Modules\Pharma\Models\Medicine::select('id', 'name', 'dosage')->where('expiry_date', '>=', Carbon::today())
                        ->get()
                        ->map(function ($medicine) {
                            return [
                                'id' => $medicine->id,
                                'text' => trim($medicine->name . ' - ' . $medicine->dosage),
                            ];
                        })
                    : collect();
                break;
            case 'medicine-template':
                $templateId = $request->get('template_id');


                $usedMedicineIds = TemplatePrescription::where('template_id', $templateId)
                    ->pluck('medicine_id')
                    ->toArray();

                $items = class_exists('Modules\Pharma\Models\Medicine')
                    ? \Modules\Pharma\Models\Medicine::select('id', 'name', 'dosage')
                        ->where('expiry_date', '>=', Carbon::today())
                        ->when(!empty($usedMedicineIds), function ($query) use ($usedMedicineIds) {
                            $query->whereNotIn('id', $usedMedicineIds);
                        })
                        ->get()
                        ->map(function ($medicine) {
                            return [
                                'id' => $medicine->id,
                                'text' => trim($medicine->name . ' - ' . $medicine->dosage),
                            ];
                        })
                    : collect();

                return response()->json(['results' => $items]);
                break;



            case 'clinic-medicine':
                $referer = request()->headers->get('referer');
                $encounterId = 0;
                if ($referer && preg_match('/encounter-detail-page\/(\d+)/', $referer, $matches)) {
                    $encounterId = $matches[1];
                }
                $clinicId = 0;
                $addMedicine = [];

                if ($encounterId) {
                    $patient_encounters = PatientEncounter::where('id', $encounterId)->first();
                    $clinicId = $patient_encounters->clinic_id ?? 0;
                    if ($patient_encounters) {
                        $addMedicine = $patient_encounters->prescriptions()->pluck('medicine_id')->toArray();
                    }
                }

                $pharmaIds = DB::table('users')
                    ->where('clinic_id', $clinicId)
                    ->where('user_type', 'pharma')
                    ->pluck('id')
                    ->toArray();
                // dd($addMedicine);
                $items = class_exists('Modules\Pharma\Models\Medicine')
                    ? \Modules\Pharma\Models\Medicine::select('id', 'name', 'dosage')
                        ->whereNotNull('expiry_date')
                        ->whereDate('expiry_date', '>=', Carbon::today()->toDateString())
                        ->whereIn('pharma_id', $pharmaIds)
                        ->whereNotIn('id', $addMedicine)
                        ->when($value && $value != '', function ($query) use ($value) {
                            return $query->where(function ($q) use ($value) {
                                $q->where('name', 'like', '%' . $value . '%')
                                    ->orWhere('dosage', 'like', '%' . $value . '%');
                            });
                        })
                        ->when($request->has('pharma_id'), function ($query) use ($request) {
                            $query->where('pharma_id', $request->get('pharma_id'));
                        })
                        ->get()
                        ->map(function ($medicine) {
                            return [
                                'id' => $medicine->id,
                                'text' => trim($medicine->name . ' - ' . $medicine->dosage),
                            ];
                        })
                    : collect();

                return response()->json(['results' => $items]);
                break;

            case 'medicine_prescription':
                $referer = request()->headers->get('referer');
                $encounterId = 0;
                $pharmaId = null;

                if ($referer) {
                    if (preg_match('/add-extra-medicine\/(\d+)/', $referer, $matches)) {
                        $encounterId = $matches[1];
                    } elseif (preg_match('/patient-prescription\/edit\/(\d+)/', $referer, $matches)) {
                        $prescriptionId = $matches[1];

                        $encounterId = DB::table('encounter_prescription')
                            ->where('id', $prescriptionId)
                            ->value('encounter_id');
                    }
                }

                // Get pharma_id from encounter if encounterId exists
                if ($encounterId) {
                    $pharmaId = DB::table('patient_encounters')
                        ->where('id', $encounterId)
                        ->value('pharma_id');
                }

                $usedMedicineIds = DB::table('encounter_prescription')
                    ->where('encounter_id', $encounterId)
                    ->whereNull('deleted_at')
                    ->pluck('medicine_id')
                    ->toArray();

                // Build query
                if (class_exists('Modules\Pharma\Models\Medicine')) {
                    $query = \Modules\Pharma\Models\Medicine::setRole(auth()->user())->select('id', 'name', 'dosage')
                        ->where('expiry_date', '>=', Carbon::today())
                        ->whereNotIn('id', $usedMedicineIds);
                } else {
                    $query = DB::table('medicines')->select('id', 'name', 'dosage')
                        ->where('expiry_date', '>=', Carbon::today())
                        ->whereNotIn('id', $usedMedicineIds);
                }

                // Filter by pharma_id if available
                if ($pharmaId) {
                    $query->where('pharma_id', $pharmaId);
                }

                $items = $query->get()
                    ->map(function ($medicine) {
                        return [
                            'id' => $medicine->id,
                            'text' => trim($medicine->name . ' - ' . $medicine->dosage),
                        ];
                    });

                return response()->json(['results' => $items]);
                break;


            default:
                $items = collect();
                break;
        }

        return response()->json(['status' => true, 'results' => $items]);
    }

    private function calculateCancellationCharges($labIds)
    {
        if ($labIds->isEmpty()) {
            return 0;
        }

        return Appointment::whereIn('lab_id', $labIds)
            ->whereNotNull('cancellation_charge_amount')
            ->sum('cancellation_charge_amount');
    }

    private function getUpcomingAppointments($labIds)
    {
        if ($labIds->isEmpty()) {
            return collect();
        }

        return Appointment::with(['user', 'lab'])
            ->whereIn('lab_id', $labIds)
            ->where('start_date_time', '>', now())
            ->where('status', 'confirmed')
            ->orderByDesc('updated_at')
            ->take(5)
            ->get();
    }













}
