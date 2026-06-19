<?php

namespace Modules\Appointment\Http\Controllers\Backend\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Modules\Appointment\Models\PatientEncounter;
use Modules\Appointment\Transformers\EncounterResource;
use Modules\Appointment\Transformers\EncounterDetailsResource;
use PDF;
use Illuminate\Support\Facades\File;
use App\Models\Setting;
use Carbon\Carbon;

class PatientEncounterController extends Controller
{
    public function encounterList(Request $request)
    {
        // dd($request->all());        // Handle single encounter detail request
        if ($request->filled('id')) {
            $encounter_data = PatientEncounter::SetRole(auth()->user())->with('user', 'clinic', 'doctor', 'appointment','soap');
            
            // Filter by clinic_id if provided
            if($request->filled('clinic_id')){
                $encounter_data->where('clinic_id', $request->clinic_id);
            }

            // Filter by patient_id if provided (patient_id maps to user_id in encounters)
            if($request->filled('patient_id')){
                $encounter_data->where('user_id', $request->patient_id);
            }

            $encounter = $encounter_data->where('id', $request->id)->first();
            $responseData = new EncounterDetailsResource($encounter);

            return response()->json([
                'status' => true,
                'data' => $responseData,
                'message' => __('appointment.encounter_details'),
            ], 200);
        }

        // Handle encounter list request
        $perPage = $request->input('per_page', 10);

        $encounter_data = PatientEncounter::SetRole(auth()->user())->with('user', 'clinic', 'doctor', 'appointment','soap');

        // Filter by clinic_id if provided
        if($request->filled('clinic_id')){
            $encounter_data->where('clinic_id', $request->clinic_id);
        }

        // Filter by patient_id if provided (patient_id maps to user_id in encounters)
        if($request->filled('patient_id')){
            $encounter_data->where('user_id', $request->patient_id);
        }

        // Filter out completed encounters (status = 0 means completed, status = 1 means active/not completed)
        // $encounter_data->where('status', 1);

        $encounter = $encounter_data->paginate($perPage);
        $encounterCollection = EncounterResource::collection($encounter);

        return response()->json([
            'status' => true,
            'data' => $encounterCollection,
            'message' => __('appointment.encounter_list'),
        ], 200);
    }

    public function encounterInvoice(Request $request)
    {
        $id = $request->id;
        $data = PatientEncounter::where('id', $id)->with('user', 'clinic', 'doctor', 'medicalHistroy', 'prescriptions', 'EncounterOtherDetails', 'medicalReport', 'appointmentdetail', 'billingrecord')->first();

        $data['selectedProblemList'] =  $data->medicalHistroy()->where('type', 'encounter_problem')->get();
        $data['selectedObservationList'] = $data->medicalHistroy()->where('type', 'encounter_observations')->get();
        $data['notesList'] = $data->medicalHistroy()->where('type', 'encounter_notes')->get();
        $data['prescriptions'] = $data->prescriptions()->get();
        $data['other_details'] = $data->EncounterOtherDetails()->value('other_details') ?? null;
        $data['signature'] = optional(optional($data->doctor)->doctor)->Signature ?? null;
        $pdf = PDF::loadHTML(view("appointment::backend.encounter_template.invoice", ['data' => $data])->render())
            ->setOptions(['defaultFont' => 'sans-serif']);
        $baseDirectory = storage_path('app/public');
        $highestDirectory = collect(File::directories($baseDirectory))->map(function ($directory) {
            return basename($directory);
        })->max() ?? 0;
        $nextDirectory = intval($highestDirectory) + 1;
        while (File::exists($baseDirectory . '/' . $nextDirectory)) {
            $nextDirectory++;
        }
        $newDirectory = $baseDirectory . '/' . $nextDirectory;
        File::makeDirectory($newDirectory, 0777, true);

        $filename = 'invoice_' . $id . '.pdf';
        $filePath = $newDirectory . '/' . $filename;

        $pdf->save($filePath);

        $url = url('storage/' . $nextDirectory . '/' . $filename);
        return response()->json(['status' => true, 'link' => $url], 200);
    }

    public function downloadPrescription(Request $request)
    {
        try {
            $id = $request->id;

            if (!$id) {
                return response()->json([
                    'status' => false,
                    'message' => 'Encounter ID is required'
                ], 400);
            }

            $data = PatientEncounter::where('id', $id)
                ->with('pharma', 'user', 'clinic', 'doctor', 'medicalHistroy', 'prescriptions', 'EncounterOtherDetails', 'medicalReport', 'appointmentdetail', 'billingrecord')
                ->first();

            if (!$data) {
                return response()->json([
                    'status' => false,
                    'message' => 'Encounter not found'
                ], 404);
            }

            $prescriptionsQuery = $data->prescriptions();
            // Only eager load medicine.form relationship if Medicine class exists
            if (class_exists('Modules\Pharma\Models\Medicine')) {
                $prescriptionsQuery->with('medicine.form');
            }
            $data['prescriptions'] = $prescriptionsQuery->get();
            $data['signature'] = optional(optional($data->doctor)->doctor)->Signature ?? null;
            $data['dateformate'] = Setting::where('name', 'date_formate')->value('val') ?? 'Y-m-d';
            $data['timeformate'] = Setting::where('name', 'time_formate')->value('val') ?? 'h:i A';
            $data['timezone'] = Setting::where('name', 'default_time_zone')->value('val') ?? 'UTC';
            
            $logo = null;
            $logoSetting = setting('logo');

            // Try to load logo from settings
            if ($logoSetting) {
                try {
                    $urlPath = parse_url($logoSetting, PHP_URL_PATH);
                    if ($urlPath) {
                        $logoPath = public_path(ltrim($urlPath, '/'));

                        if (file_exists($logoPath) && is_readable($logoPath)) {
                            $finfo = finfo_open(FILEINFO_MIME_TYPE);
                            $mimeType = finfo_file($finfo, $logoPath);
                            finfo_close($finfo);

                            $extensions = [
                                'image/jpeg' => 'jpeg',
                                'image/png'  => 'png',
                                'image/gif'  => 'gif',
                                'image/svg+xml' => 'svg+xml',
                                'image/webp' => 'webp'
                            ];

                            $extension = $extensions[$mimeType] ?? 'jpeg';
                            $logoData = file_get_contents($logoPath);
                            $logo = 'data:image/' . $extension . ';base64,' . base64_encode($logoData);
                        }
                    }
                } catch (\Exception $e) {
                    \Log::warning('Logo loading error: ' . $e->getMessage());
                }
            }

            // If no logo from settings, try default logo
            if (!$logo) {
                try {
                    $defaultLogoPath = public_path('images/default.png');
                    if (file_exists($defaultLogoPath) && is_readable($defaultLogoPath)) {
                        $logoData = file_get_contents($defaultLogoPath);
                        $logo = 'data:image/png;base64,' . base64_encode($logoData);
                    }
                } catch (\Exception $e) {
                    \Log::warning('Default logo loading error: ' . $e->getMessage());
                }
            }

            $data['logo'] = $logo;

            // Generate PDF
            try {
                $pdf = PDF::loadHTML(view("appointment::backend.encounter_template.pharma_prescription", ['data' => $data])->render())
                    ->setOptions(['defaultFont' => 'sans-serif']);
            } catch (\Exception $e) {
                \Log::error('PDF generation error: ' . $e->getMessage());
                return response()->json([
                    'status' => false,
                    'message' => 'Failed to generate PDF: ' . $e->getMessage()
                ], 500);
            }

            // Ensure storage directory exists
            $baseDirectory = storage_path('app/public');
            if (!File::exists($baseDirectory)) {
                File::makeDirectory($baseDirectory, 0755, true);
            }

            // Find next available directory
            $highestDirectory = 0;
            if (File::exists($baseDirectory)) {
                $directories = File::directories($baseDirectory);
                if (!empty($directories)) {
                    $highestDirectory = collect($directories)->map(function ($directory) {
                        return (int) basename($directory);
                    })->max() ?? 0;
                }
            }

            $nextDirectory = intval($highestDirectory) + 1;
            while (File::exists($baseDirectory . '/' . $nextDirectory)) {
                $nextDirectory++;
            }

            $newDirectory = $baseDirectory . '/' . $nextDirectory;

            // Create directory with proper permissions
            if (!File::exists($newDirectory)) {
                if (!File::makeDirectory($newDirectory, 0755, true)) {
                    \Log::error('Failed to create directory: ' . $newDirectory);
                    return response()->json([
                        'status' => false,
                        'message' => 'Failed to create storage directory'
                    ], 500);
                }
            }

            $filename = 'prescription_' . $id . '_' . time() . '.pdf';
            $filePath = $newDirectory . '/' . $filename;

            // Save PDF
            try {
                $pdf->save($filePath);
            } catch (\Exception $e) {
                \Log::error('PDF save error: ' . $e->getMessage());
                return response()->json([
                    'status' => false,
                    'message' => 'Failed to save PDF: ' . $e->getMessage()
                ], 500);
            }

            // Verify file was created
            if (!File::exists($filePath)) {
                return response()->json([
                    'status' => false,
                    'message' => 'PDF file was not created'
                ], 500);
            }

            $url = url('storage/' . $nextDirectory . '/' . $filename);

            return response()->json([
                'status' => true,
                'link' => $url
            ], 200);

        } catch (\Exception $e) {
            \Log::error('downloadPrescription error: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
                'request_id' => $request->id
            ]);

            return response()->json([
                'status' => false,
                'message' => 'Server Error: ' . $e->getMessage()
            ], 500);
        }
    }
}
