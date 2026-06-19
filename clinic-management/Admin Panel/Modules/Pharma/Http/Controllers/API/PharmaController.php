<?php

namespace Modules\Pharma\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Modules\Earning\Models\EmployeeEarning;
use Modules\Pharma\Transformers\PayoutHistoryResource;
use App\Models\User;
use Modules\Commission\Models\Commission;
use Modules\Clinic\Transformers\CommissionResource;
use Modules\Clinic\Transformers\EmployeeCommissionResource;
use Illuminate\Support\Facades\DB;
use Modules\Pharma\Models\Medicine;
use Modules\Pharma\Models\Supplier;
use Modules\Appointment\Models\EncounterPrescription;
use Modules\Appointment\Models\EncounterPrescriptionBillingDetail;
use Modules\Appointment\Models\PatientEncounter;
use App\Http\Resources\PatientEncounterResource;
use Modules\Commission\Models\CommissionEarning;
use Carbon\Carbon;

class PharmaController extends Controller
{
    public function payoutHistory(Request $request)
    {
        try {
            $perPage = $request->input('per_page', 10);
            $user = auth()->user();

            $payout_data = EmployeeEarning::with('employee')
                ->where('user_type', 'pharma')
                ->orderBy('updated_at', 'desc');
            if (
                $user &&
                (
                    (isset($user->user_type) && $user->user_type == 'pharma') ||
                    (method_exists($user, 'getRoleNames') && $user->getRoleNames()->contains('pharma'))
                )
            ) {
                $payout_data->where('employee_id', $user->id);
            }
            $payout_data = $payout_data->paginate($perPage);
            $responseData = PayoutHistoryResource::collection($payout_data);

            return response()->json([
                'status' => true,
                'data' => $responseData,
                'message' => __('clinic.commission_list'),
            ], 200);
        } catch (\Throwable $e) {
            \Log::error('Medicine category list error: ' . $e->getMessage());
            return comman_custom_response([
                'code' => 500,
                'status' => false,
                'message' => 'Something went wrong while fetching medicine category list.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function listPharma(Request $request)
    {
        $perPage = $request->input('per_page', 10);
        $clinicId = $request->input('clinic_id');
        $search = $request->input('search');

        $query = User::pharmaRole(auth()->user())->with('pharmaCommission')->where('user_type', 'pharma');

        if ($clinicId) {
            $query->where('clinic_id', $clinicId);
        }

        // Add search functionality
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('first_name', 'like', "%$search%")
                    ->orWhere('last_name', 'like', "%$search%")
                    ->orWhere('email', 'like', "%$search%")
                    ->orWhere('mobile', 'like', "%$search%")
                    ->orWhere(DB::raw("CONCAT(first_name, ' ', last_name)"), 'like', "%$search%");
            });
        }

        $pharmas = $query->paginate($perPage);
        $pharmas->getCollection()->transform(function ($pharma) {
            $pharma->commission = EmployeeCommissionResource::collection($pharma->pharmaCommission);
            return $pharma;
        });

        // Extract the actual data array from paginated response
        $pharmaList = $pharmas->items();

        return response()->json([
            'status' => true,
            'message' => 'Pharma list fetched successfully',
            'data' => $pharmaList,
            'pagination' => [
                'current_page' => $pharmas->currentPage(),
                'per_page' => $pharmas->perPage(),
                'total' => $pharmas->total(),
                'last_page' => $pharmas->lastPage(),
                'from' => $pharmas->firstItem(),
                'to' => $pharmas->lastItem(),
            ]
        ]);
    }

    public function pharmaCommissionList(Request $request)
    {
        $perPage = $request->input('per_page', 10);
        $commission_list = Commission::where('type', 'pharma_commission')->where('status', 1);

        $commission = $commission_list->orderBy('updated_at', 'desc');

        $commission = $commission->paginate($perPage);
        $responseData = CommissionResource::collection($commission);

        return response()->json([
            'status' => true,
            'data' => $responseData,
            'message' => __('clinic.commission_list'),
        ], 200);
    }

    public function pharmaDashboardDetail(Request $request)
    {

        $topSupplierLimit = $request->top_supplier ?? 10;
        $todayPrescriptionLimit = $request->today_prescription ?? 10;
        $current_user = setNamePrefix(User::find(auth()->user()->id));
        $timezone = \App\Models\Setting::where('name', 'default_time_zone')->value('val') ?? 'UTC';
        $today = Carbon::now($timezone)->startOfDay();

        $totalMedicine = Medicine::where('pharma_id', auth()->user()->id)->count();
        $topSold = EncounterPrescription::whereHas('medicine', function ($query) {
            $query->where('pharma_id', auth()->user()->id);
        })
            ->whereNull('deleted_at')
            ->select('medicine_id', DB::raw('COUNT(*) as total_sold'))
            ->groupBy('medicine_id')
            ->get();

        // Step 1: Get all totals sorted desc
        $sortedTotals = $topSold->pluck('total_sold')->sortDesc()->values();

        // Step 2: Take top 5 unique totals
        $top5Values = $sortedTotals->unique()->take(5);

        // Step 3: Count how many medicines have one of those top 5 totals
        $topMedicines = $topSold->filter(function ($item) use ($top5Values) {
            return $top5Values->contains($item->total_sold);
        })->count();

        $fromDate = $today->copy()->addDays(1);
        $toDate = $today->copy()->addDays(5);

        $expiredMedicineCount = Medicine::where('pharma_id', auth()->user()->id)
            ->whereBetween('expiry_date', [$fromDate, $toDate])
            ->count();

        $lowStockMeidcineCount = Medicine::where('pharma_id', auth()->user()->id)
            ->whereRaw("CAST(quntity AS UNSIGNED) <= CAST(re_order_level AS UNSIGNED)")
            ->whereDate('expiry_date', '>', $today)
            ->count();

        $toalEarning = CommissionEarning::where('user_type', 'pharma')
            ->where('employee_id', auth()->user()->id)
            ->whereIn('commission_status', ['unpaid', 'paid'])
            ->sum('commission_amount') ?? 0;

        $totalRevenue = EncounterPrescriptionBillingDetail::whereHas('encounter', function ($query) {
            $query->where('pharma_id', auth()->id())->where('prescription_payment_status', 1);
        })
            ->sum('total_amount');

        $pharmaId = auth()->id();

        $topSuppliers = Supplier::whereHas('medicine.purchasedOrders', function ($query) use ($pharmaId) {
            $query->where('pharma_id', $pharmaId)
                ->whereIn('payment_status', ['completed', 'paid'])
                ->where('order_status', 'delivered');
        })
            ->leftJoin('medicines', 'medicines.supplier_id', '=', 'suppliers.id')
            ->leftJoin('purchased_orders', function ($join) use ($pharmaId) {
                $join->on('purchased_orders.medicine_id', '=', 'medicines.id')
                    ->where('purchased_orders.pharma_id', '=', $pharmaId)
                    ->whereIn('purchased_orders.payment_status', ['completed', 'paid'])
                    ->where('purchased_orders.order_status', '=', 'delivered');
            })
            ->select('suppliers.id', 'suppliers.first_name', 'suppliers.last_name', 'suppliers.status', 'suppliers.email')
            ->selectRaw('COALESCE(SUM(CAST(purchased_orders.quantity AS UNSIGNED)), 0) as purchase_count')
            ->whereNull('suppliers.deleted_at')
            ->groupBy('suppliers.id', 'suppliers.first_name', 'suppliers.last_name', 'suppliers.status', 'suppliers.email')
            ->orderByDesc('purchase_count')
            ->limit($topSupplierLimit)
            ->get()
            ->map(function ($supplier) {
                return [
                    'id' => $supplier->id,
                    'status' => $supplier->status,
                    'full_name' => $supplier->first_name . ' ' . $supplier->last_name,
                    'email' => $supplier->email,
                    'unit' => (int) ($supplier->purchase_count ?? 0),
                    'image_url' => getSingleMedia($supplier, 'supplier_image', false),
                ];
            });

        $clinicId = auth()->user()->clinic_id;

        $encounters = PatientEncounter::with(['user', 'doctor', 'prescriptions.medicine'])
            ->where('clinic_id', $clinicId)
            ->where('pharma_id', $pharmaId) // Only show encounters assigned to THIS pharma
            ->whereHas('prescriptions.medicine', function ($q) use ($pharmaId) {
                $q->where('pharma_id', $pharmaId);
            })
            ->where(function ($query) {
                // Only show unpaid prescriptions (status = 0 or null)
                $query->where('prescription_payment_status', 0)
                    ->orWhereNull('prescription_payment_status');
            })
            ->where(function ($query) {
                // Only show pending prescriptions (exclude completed ones)
                // prescription_status: 0 = Pending, 1 = Completed
                $query->where('prescription_status', 0)
                    ->orWhereNull('prescription_status');
            })
            ->orderBy('created_at', 'desc')
            ->take($todayPrescriptionLimit)
            ->get();

        $todayPrescription = $encounters->filter(function ($encounter) use ($pharmaId) {
            $prescriptions = $encounter->prescriptions;

            if ($prescriptions->isEmpty()) {
                return false;
            }

            return $prescriptions->every(function ($prescription) use ($pharmaId) {
                return $prescription->medicine && $prescription->medicine->pharma_id == $pharmaId;
            });
        })->values();

        $todayPrescription = PatientEncounterResource::collection($todayPrescription);

        $responseData = [
            'pharma_total_medicine' => $totalMedicine,
            'pharma_top_medicine' => $topMedicines,
            'pharma_expired_medicine' => $expiredMedicineCount,
            'pharma_low_stock_medicine' => $lowStockMeidcineCount,
            'pharma_total_earning' => $toalEarning,
            'pharma_total_revenue' => $totalRevenue,
            'top_suppliers' => $topSuppliers,
            'today_prescription' => $todayPrescription,
        ];

        return response()->json([
            'status' => true,
            'data' => $responseData,
            'message' => __('messages.dashboard_detail'),
        ], 200);
    }



}
