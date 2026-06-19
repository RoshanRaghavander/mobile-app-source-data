<?php
namespace Modules\Pharma\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\Pharma\Models\Medicine;
use Modules\Pharma\Models\MedicineCategory;
use Modules\Pharma\Models\MedicineForm;
use Modules\Pharma\Models\Supplier;
use Modules\Pharma\Models\Manufacturer;
use App\Models\User;
use Modules\Appointment\Models\EncounterPrescription;
use Modules\Pharma\Transformers\MedicineResource;
use Modules\Pharma\Transformers\CategoryResource;
use Modules\Pharma\Transformers\MedicineFormResource;
use Modules\Pharma\Transformers\SupplierResource;
use Modules\Pharma\Transformers\ManufacturerResource;
use Modules\Pharma\Http\Requests\MedicineRequest;
use Modules\Pharma\Http\Requests\UpdateMedicineRequest;
use Modules\Pharma\Http\Requests\Prescription;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Modules\Appointment\Models\PatientEncounter;
use Modules\Tax\Models\Tax;
use Modules\Pharma\Models\PurchasedOrder;
use Modules\Appointment\Models\EncounterPrescriptionBillingDetail;
use Carbon\Carbon;
use DB;
use Illuminate\Validation\ValidationException;
use Modules\Pharma\Models\MedicineHistory;
use Modules\Pharma\Transformers\MedicineHistoryResource;
use Modules\Clinic\Models\Clinics;

class MedicineController extends Controller
{

    public function list(Request $request)
    {
        try {
            $medicineQuery = Medicine::query();
            $user = auth()->user();

            // Apply role-based filtering
            $this->applyRoleBasedFilter($medicineQuery, $user, $request);

            // Apply expiry date filters
            $this->applyExpiryFilters($medicineQuery, $request);

            // Apply search filters
            $this->applySearchFilters($medicineQuery, $request);

            // Apply additional filters
            $this->applyAdditionalFilters($medicineQuery, $request);

            // Apply encounter filter
            $this->applyEncounterFilter($medicineQuery, $request);

            // Execute query with pagination
            $perPage = $request->input('per_page', 10);
            $medicineQuery->orderBy('created_at', 'desc');
            $medicinePaginated = $medicineQuery->paginate($perPage);
            $medicineCollection = MedicineResource::collection($medicinePaginated);

            return comman_custom_response([
                'code' => 200,
                'status' => true,
                'message' => __("pharma::messages.medicine_list"),
                'data' => $medicineCollection,
            ], 200);
        } catch (\Throwable $e) {
            \Log::error('Medicine list error: ' . $e->getMessage());
            return comman_custom_response([
                'code' => 500,
                'status' => false,
                'message' => 'Something went wrong while fetching medicine list.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Apply role-based filtering for medicines
     */
    private function applyRoleBasedFilter($query, $user, Request $request)
    {
        if (!$user) {
            return;
        }

        $clinicId = $request->input('clinic_id');
        $pharmaId = $request->input('pharma_id');

        // Pharma users see only their medicines
        if ($user->hasRole(['pharma'])) {
            $query->where('pharma_id', $user->id);
            return;
        }

        // Vendor users see medicines from all pharma in their clinics
        if ($user->hasRole(['vendor'])) {
            $this->filterByVendorClinics($query, $user->id);
            return;
        }

        // If clinic_id is explicitly provided, filter by that clinic
        if ($clinicId) {
            $this->filterByClinicId($query, $clinicId);
            return;
        }

        // If pharma_id is explicitly provided, use it
        if ($pharmaId) {
            $query->where('pharma_id', $pharmaId);
        }
    }

    /**
     * Filter medicines by vendor's clinics
     */
    private function filterByVendorClinics($query, $vendorId)
    {
        $clinicIds = Clinics::where('vendor_id', $vendorId)->pluck('id')->toArray();
        
        if (empty($clinicIds)) {
            $query->whereRaw('0=1');
            return;
        }

        $pharmaIds = User::whereIn('clinic_id', $clinicIds)
            ->where('user_type', 'pharma')
            ->pluck('id')
            ->toArray();

        if (empty($pharmaIds)) {
            $query->whereRaw('0=1');
            return;
        }

        $query->whereIn('pharma_id', $pharmaIds);
    }

    /**
     * Filter medicines by clinic ID
     */
    private function filterByClinicId($query, $clinicId)
    {
        $pharmaIds = User::where('clinic_id', $clinicId)
            ->where('user_type', 'pharma')
            ->pluck('id')
            ->toArray();

        if (empty($pharmaIds)) {
            $query->whereRaw('0=1');
            return;
        }

        $query->whereIn('pharma_id', $pharmaIds);
    }

    /**
     * Apply expiry date filters
     */
    private function applyExpiryFilters($query, Request $request)
    {
        $expiredMedicine = $request->input('expired_medicine');
        $type = $request->input('type');

        if ($expiredMedicine == 1 || $type == 'expire-medicine') {
            $query->where('expiry_date', '<=', Carbon::today());
            return;
        }

        if ($type == 'upcoming-expiry') {
            $fromDate = Carbon::today();
            $toDate = Carbon::today()->copy()->addDays(5);
            $query->whereBetween('expiry_date', [$fromDate, $toDate]);
            return;
        }

        if ($type == 'low-stock') {
            $query->whereRaw("CAST(quntity AS UNSIGNED) <= CAST(re_order_level AS UNSIGNED)")
                ->where('expiry_date', '>', Carbon::today());
            return;
        }

        if ($type === 'top-medicine') {
            $this->applyTopMedicineFilter($query);
        }
    }

    /**
     * Apply top medicine filter
     */
    private function applyTopMedicineFilter($query)
    {
        $topMedicines = EncounterPrescription::with('medicine')
            ->whereHas('medicine', function ($q) {
                $q->where('pharma_id', auth()->id());
            })
            ->select('medicine_id', DB::raw('COUNT(medicine_id) as total_sold'))
            ->groupBy('medicine_id')
            ->orderByDesc('total_sold')
            ->limit(10)
            ->get();

        if ($topMedicines->isEmpty()) {
            $query->whereRaw('0=1');
            return;
        }

        $medicineIds = $topMedicines->pluck('medicine_id');
        $idsString = $medicineIds->implode(',');

        $query->whereIn('id', $medicineIds)
            ->orderByRaw("FIELD(id, $idsString)");
    }

    /**
     * Apply search filters
     */
    private function applySearchFilters($query, Request $request)
    {
        $search = $request->input('search');
        
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('dosage', 'like', "%{$search}%")
                  ->orWhere('batch_no', 'like', "%{$search}%")
                  ->orWhereHas('form', function ($formQ) use ($search) {
                      $formQ->where('name', 'like', "%{$search}%");
                  })
                  ->orWhereHas('category', function ($catQ) use ($search) {
                      $catQ->where('name', 'like', "%{$search}%");
                  });
            });
        }

        if ($request->has('name')) {
            $query->where('name', 'like', '%' . $request->input('name') . '%');
        }
    }

    /**
     * Apply additional filters (form, category, supplier)
     */
    private function applyAdditionalFilters($query, Request $request)
    {
        // Form ID filter
        if ($request->has('form_id')) {
            $query->where('form_id', $request->input('form_id'));
        }

        // Category ID filter
        if ($request->has('category_id')) {
            $query->where('category_id', $request->input('category_id'));
        }

        // Form names filter (comma-separated)
        if ($request->has('form')) {
            $this->filterByFormNames($query, $request->input('form'));
        }

        // Category names filter (comma-separated)
        if ($request->has('category')) {
            $this->filterByCategoryNames($query, $request->input('category'));
        }

        // Supplier names filter (comma-separated)
        if ($request->has('supplier')) {
            $this->filterBySupplierNames($query, $request->input('supplier'));
        }
    }

    /**
     * Filter by form names
     */
    private function filterByFormNames($query, $formNames)
    {
        $names = array_filter(array_map('trim', explode(',', $formNames)));
        
        if (empty($names)) {
            $query->whereRaw('0=1');
            return;
        }

        $formIds = MedicineForm::where(function ($q) use ($names) {
            foreach ($names as $name) {
                $q->orWhere('name', 'like', "%{$name}%");
            }
        })->pluck('id');

        if ($formIds->isEmpty()) {
            $query->whereRaw('0=1');
            return;
        }

        $query->whereIn('form_id', $formIds);
    }

    /**
     * Filter by category names
     */
    private function filterByCategoryNames($query, $categoryNames)
    {
        $names = array_filter(array_map('trim', explode(',', $categoryNames)));
        
        if (empty($names)) {
            $query->whereRaw('0=1');
            return;
        }

        $categoryIds = MedicineCategory::where(function ($q) use ($names) {
            foreach ($names as $name) {
                $q->orWhere('name', 'like', "%{$name}%");
            }
        })->pluck('id');

        if ($categoryIds->isEmpty()) {
            $query->whereRaw('0=1');
            return;
        }

        $query->whereIn('category_id', $categoryIds);
    }

    /**
     * Filter by supplier names
     */
    private function filterBySupplierNames($query, $supplierNames)
    {
        $names = array_filter(array_map('trim', explode(',', $supplierNames)));
        
        if (empty($names)) {
            $query->whereRaw('0=1');
            return;
        }

        $supplierIds = Supplier::where(function ($q) use ($names) {
            foreach ($names as $name) {
                $q->orWhere('first_name', 'like', "%{$name}%");
            }
        })->pluck('id');

        if ($supplierIds->isEmpty()) {
            $query->whereRaw('0=1');
            return;
        }

        $query->whereIn('supplier_id', $supplierIds);
    }

    /**
     * Apply encounter filter to exclude already added medicines
     */
    private function applyEncounterFilter($query, Request $request)
    {
        $encounterId = $request->input('encounter_id');
        
        if (!$encounterId) {
            return;
        }

        $addedMedicineIds = EncounterPrescription::where('encounter_id', $encounterId)
            ->pluck('medicine_id')
            ->toArray();

        if (!empty($addedMedicineIds)) {
            $query->whereNotIn('id', $addedMedicineIds);
        }
    }

    public function category(Request $request)
    {
        try{
            $perPage = $request->input('per_page', 10);
            $categories = MedicineCategory::query();
            $categoryPaginated = $categories->paginate($perPage);
            $categoryCollection = MedicineResource::collection($categoryPaginated);
            $response = [
                'code' => 200,
                'status' => true,
                'message' => __("pharma::messages.medicine_category_list"),
                'data' => $categoryCollection,
            ];
            return comman_custom_response($response, 200);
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

    public function form(Request $request)
    {
        try{
            $perPage = $request->input('per_page', 10);
            $medicineForm = MedicineForm::query();
            $medicineFormPaginated = $medicineForm->paginate($perPage);
            $medicineFormCollection = MedicineFormResource::collection($medicineFormPaginated);
            $response = [
                'code' => 200,
                'status' => true,
                'message' => __("pharma::messages.medicine_form"),
                'data' => $medicineFormCollection,
            ];
            return comman_custom_response($response, 200);
        } catch (\Throwable $e) {
            \Log::error('Medicine Form list error: ' . $e->getMessage());
            return comman_custom_response([
                'code' => 500,
                'status' => false,
                'message' => 'Something went wrong while fetching medicine form list.',
                'error' => $e->getMessage()
            ], 500);
        }
    }
    public function supplier(Request $request)
    {
        try{
            $perPage = $request->input('per_page', 10);
            $suplier = Supplier::query();
            $suplierPaginated = $suplier->paginate($perPage);
            $supplierCollection = SupplierResource::collection($suplierPaginated);

            $response = [
                'code' => 200,
                'status' => true,
                'message' => __("pharma::messages.supplier_list"),
                'data' => $supplierCollection,
            ];
            return comman_custom_response($response, 200);
        } catch (\Throwable $e) {
            \Log::error('Suplier list error: ' . $e->getMessage());
            return comman_custom_response([
                'code' => 500,
                'status' => false,
                'message' => 'Something went wrong while fetching Suplier list.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

  public function manufacturer(Request $request)
{
    try {
        $user = auth()->user();
        $perPage = $request->input('per_page', 10);
        $search = $request->input('search');
        $manufacturerQuery = Manufacturer::query()
            ->when($search, function ($query) use ($search) {
                $query->where('name', 'like', '%' . $search . '%');
            });
        if ($user && $user->user_type === 'pharma') {
            $manufacturerQuery->where('pharma_id', $user->id);
        } elseif ($user && $user->hasRole('vendor')) {
            // Vendor/clinic admin: filter manufacturers from pharma users in their clinics
            $manufacturerQuery->whereHas('pharmaUser', function ($qry) use ($user) {
                $qry->whereHas('clinic', function ($qry) use ($user) {
                    $qry->where('vendor_id', $user->id);
                });
            });
        }
        $manufacturerQuery->orderBy('name');

        $manufacturerPaginated = $manufacturerQuery->paginate($perPage);
        $manufacturerCollection = ManufacturerResource::collection($manufacturerPaginated);

        $response = [
            'code' => 200,
            'status' => true,
            'message' => __("pharma::messages.manufacturer_list"),
            'data' => $manufacturerCollection,
        ];
        return comman_custom_response($response, 200);
    } catch (\Throwable $e) {
        \Log::error('Manufacturer list error: ' . $e->getMessage());
        return comman_custom_response([
            'code' => 500,
            'status' => false,
            'message' => 'Something went wrong while fetching Manufacturer list.',
            'error' => $e->getMessage()
        ], 500);
    }
}
    public function store(MedicineRequest $request)
    {

        try{
            // Use pharma_id from request if provided, otherwise use authenticated user's id
            $pharmaId = $request->has('pharma_id') && $request->pharma_id 
                ? $request->pharma_id 
                : auth()->user()->id;

            $data = [
                'name'              => $request->name,
                'dosage'            => $request->dosage,
                'category_id'       => $request->medicine_category_id,
                'form_id'           => $request->form_id,
                'expiry_date'       => $request->expiry_date,
                'note'              => $request->note,
                'supplier_id'       => $request->supplier_id,
                'contact_number'    => $request->contact_number,
                'payment_terms'     => $request->payment_terms,
                'quntity'           => $request->quntity,
                're_order_level'    => $request->re_order_level,
                'manufacturer_id'   => $request->manufacturer,
                'batch_no'          => $request->batch_no,
                'start_serial_no'   => $request->start_serial_no,
                'end_serial_no'     => $request->end_serial_no,
                'purchase_price'    => $request->purchase_price,
                'selling_price'     => $request->selling_price,
                'is_inclusive_tax'     => $request->is_inclusive_tax ?? 0,
                'stock_value'       => $request->quntity * $request->selling_price,
                'pharma_id'         => $pharmaId,
            ];

            $medicine = Medicine::create($data);
            $medicine->load('pharmaUser.clinic');
            MedicineHistory::create([
                'medicine_id'     => $medicine->id,
                'batch_no'        => $medicine->batch_no,
                'quntity'         => $medicine->quntity,
                'start_serial_no'  => $medicine->start_serial_no,
                'end_serial_no'   => $medicine->end_serial_no,
                'stock_value'     => $medicine->stock_value,
            ]);
            $message = __("pharma::messages.medicine_added");

            $clinicId = optional($medicine->pharmaUser)->clinic_id;
            $clinic = $clinicId ? Clinics::find($clinicId) : null;

            // Get vendor_id from clinic or from request, or from pharma user's clinic relationship
            $vendorId = null;
            if ($clinic) {
                $vendorId = $clinic->vendor_id;
            } elseif ($request->has('vendor_id') && $request->vendor_id) {
                $vendorId = $request->vendor_id;
            } elseif ($medicine->pharmaUser && optional($medicine->pharmaUser->clinic)->vendor_id) {
                $vendorId = $medicine->pharmaUser->clinic->vendor_id;
            }

            // Send add_medicine notification to doctor/admin/vendor
            sendNotification([
                'notification_type' => 'add_medicine',
                'medicine_name' => $request->name,
                'pharma_id' => $medicine->pharma_id,
                'quantity' => $request->quntity,
                'clinic_id' => $clinicId ?? optional($clinic)->id,
                'medicine' => $medicine,
                'vendor_id' => $vendorId,
            ]);

            $response = [
                'code' => 200,
                'status' => true,
                'message' => __("pharma::messages.medicine_added"),
                'data' => new MedicineResource($medicine),
            ];
            return comman_custom_response($response, 200);
        } catch (\Throwable $e) {
            \Log::error('Medicine add error: ' . $e->getMessage());
            return comman_custom_response([
                'code' => 500,
                'status' => false,
                'message' => 'Something went wrong while adding medicine.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function update(UpdateMedicineRequest $request, $id)
    {
        try {
            $medicine = Medicine::findOrFail($id);

            $data = $request->validated();
            $data['stock_value'] = $request->quntity * $request->selling_price;
            $data['is_inclusive_tax'] = $request->is_inclusive_tax ?? 0;
            $data['pharma_id'] = auth()->id();

            $medicine->update($data);

            return comman_custom_response([
                'code' => 200,
                'status' => true,
                'message' => __('pharma::messages.medicine_updated'),
                'data' => new MedicineResource($medicine),
            ]);
        } catch (\Throwable $e) {
            \Log::error('Medicine update error: ' . $e->getMessage());
            return comman_custom_response([
                'code' => 500,
                'status' => false,
                'message' => 'Something went wrong while updating medicine.',
                'error' => $e->getMessage()
            ]);
        }
    }


    public function addExtraMedicine(Prescription $request, $id)
    {
        try {
            $request_data = $request->all();

            $medicine = Medicine::findOrFail($request->medicine_id);
            $encounter = PatientEncounter::findOrFail($id);
            $request_data['name'] = $medicine->name . ' - ' . $medicine->dosage;
            $quantity = $request->quantity ?? 1;
            $selling_price = $medicine->selling_price ?? 0;

            $medicine_price = $quantity * $selling_price;
            $request_data['medicine_price'] = $medicine_price;
            $request_data['encounter_id'] = $id;
            $request_data['user_id'] = $encounter->user_id;

            // Inclusive Tax Logic
            $inclusive_tax_amount = 0;
            if ($medicine->is_inclusive_tax == 1) {
                $inclusiveTaxes = Tax::where(['category' => 'medicine', 'tax_type' => 'inclusive', 'status' => 1])->get();
                $request_data['inclusive_tax'] = $inclusiveTaxes->toJson();

                foreach ($inclusiveTaxes as $tax) {
                    $inclusive_tax_amount += $tax->type === 'percent'
                        ? ($medicine_price * $tax->value) / 100
                        : $tax->value;
                }
            }

            $request_data['inclusive_tax_amount'] = $inclusive_tax_amount;
            $request_data['total_amount'] = $medicine_price + $inclusive_tax_amount;

            $prescription = EncounterPrescription::create($request_data);

            // Recalculate encounter subtotal and tax
            $encounterId = $prescription->encounter_id;
            $subtotal = EncounterPrescription::where('encounter_id', $encounterId)
                ->selectRaw('SUM(medicine_price + COALESCE(inclusive_tax_amount, 0)) as subtotal')
                ->first()
                ->subtotal ?? 0;
// \Log::info($subtotal);
            $exclusiveTaxAmount = 0;
            $exclusiveTaxes = Tax::where(['category' => 'medicine', 'module_type'  => 'medicine', 'tax_type' => 'exclusive', 'status' => 1])->get();

            $exclusiveTaxesArray = [];
            foreach ($exclusiveTaxes as $tax) {
                if ($tax->type === 'percent') {
                    $taxAmount = ($subtotal * $tax->value) / 100;
                } else {
                    $taxAmount = $tax->value;
                }

                $exclusiveTaxAmount += $taxAmount;

                $taxData = $tax->toArray();
                $taxData['amount'] = $taxAmount;

                $exclusiveTaxesArray[] = $taxData;
            }

            $grandTotal = $subtotal + $exclusiveTaxAmount;

            EncounterPrescriptionBillingDetail::updateOrCreate(
                ['encounter_id' => $encounterId],
                [
                    'exclusive_tax' => $exclusiveTaxesArray,
                    'exclusive_tax_amount' => $exclusiveTaxAmount,
                    'total_amount' => $grandTotal,
                ]
            );


            return response()->json([
                'status' => true,
                'message' => 'Medicine added successfully.',
            ]);

        } catch (ModelNotFoundException $e) {
            return response()->json([
                'code' => 404,
                'status' => false,
                'message' => $e->getModel() === Medicine::class
                    ? 'Medicine not found.'
                    : 'Encounter not found.',
            ], 404);
        } catch (\Throwable $e) {
            \Log::error('Medicine add error: ' . $e->getMessage());
            return comman_custom_response([
                'code' => 500,
                'status' => false,
                'message' => 'Something went wrong while adding medicine.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function addStock(Request $request, $id)
    {
        try{
            $request->validate([

                'quantity'    => 'required|integer|min:1',
            ]);
            $medicine = Medicine::findOrFail($id);
            $medicine->quntity += $request->quantity;
            $medicine->save();

            MedicineHistory::create([
                'medicine_id'     => $medicine->id,
                'batch_no'        => $medicine->batch_no,
                'quntity'         => $request->quantity,
                'start_serial_no'  => $medicine->start_serial_no,
                'end_serial_no'   => $medicine->end_serial_no,
                'stock_value'     => $request->quantity * $medicine->selling_price,
            ]);
            return response()->json([
                'status' => true,
                'message' => 'Stock updated',
            ]);

        }  catch (ValidationException $e) {
            return response()->json([
                'code' => 422,
                'status' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors(),
            ], 422);
        }catch (ModelNotFoundException $e) {
            return response()->json([
                'code' => 404,
                'status' => false,
                'message' => $e->getModel() === Medicine::class
                    ? 'Medicine not found.'
                    : 'Encounter not found.',
            ], 404);
        } catch (\Throwable $e) {
            \Log::error('Medicine add error: ' . $e->getMessage());
            return comman_custom_response([
                'code' => 500,
                'status' => false,
                'message' => 'Something went wrong while adding medicine.',
                'error' => $e->getMessage()
            ], 500);
        }
    }
    public function medicineHistory(Request $request)
    {
        try {
            $perPage = $request->input('per_page', 10);
            $medicineId = $request->input('medicine_id');

            if (!$medicineId) {
                return response()->json([
                    'code' => 400,
                    'status' => false,
                    'message' => 'Medicine ID is required.',
                ], 400);
            }
            $history = MedicineHistory::with('medicine:id,name') // avoid N+1
            ->where('medicine_id', $medicineId)
            ->orderByDesc('created_at')
            ->paginate($perPage);
            $history = MedicineHistoryResource::collection($history);

            return response()->json([
                'status' => true,
                'data' => $history,
                'message' => __('pharma::messages.lbl_medicine_history_list'),
            ], 200);
        } catch (\Throwable $e) {
            \Log::error('Medicine history error: ' . $e->getMessage());
            return comman_custom_response([
                'code' => 500,
                'status' => false,
                'message' => 'Something went wrong while fetching medicine history.',
                'error' => $e->getMessage()
            ], 500);
        }
    }


}
