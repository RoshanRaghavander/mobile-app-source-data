<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller as BaseController;
use Maatwebsite\Excel\Facades\Excel;

class Controller extends BaseController
{
    use AuthorizesRequests, DispatchesJobs, ValidatesRequests;

    /**
     * success response method.
     *
     * @return \Illuminate\Http\Response
     */
    public function sendResponse($result, $message)
    {
        $response = [
            'status' => true,
            'data' => $result,
            'message' => $message,
        ];

        return response()->json($response, 200);
    }

    /**
     * return error response.
     *
     * @return \Illuminate\Http\Response
     */
    public function sendError($error, $errorMessages = [], $code = 404)
    {
        $response = [
            'status' => false,
            'message' => $error,
        ];

        if (! empty($errorMessages)) {
            $response['data'] = $errorMessages;
        }

        return response()->json($response, $code);
    }

    protected string $exportClass = '';

    public function export(Request $request)
    {
        $columns = explode(',', $request->columns);
        $type = $request->file_type;
        $exportDoctorId = $request->export_doctor_id;
        $dateRangeInput = trim((string) ($request->date_range ?? ''));

        // date range is optional; avoid generating ['',''] which makes exports return empty results.
        if ($dateRangeInput === '') {
            $dateRange = [];
        } else {
            // Support both "YYYY-MM-DD to YYYY-MM-DD" and flatpickr-like "YYYY-MM-DD - YYYY-MM-DD"
            if (str_contains($dateRangeInput, ' to ')) {
                $dateRange = array_map('trim', explode(' to ', $dateRangeInput));
            } elseif (str_contains($dateRangeInput, ' - ')) {
                $dateRange = array_map('trim', explode(' - ', $dateRangeInput));
            } else {
                $dateRange = [$dateRangeInput];
            }

            // If only one date provided, treat it as both start/end.
            if (count($dateRange) === 1) {
                $dateRange[1] = $dateRange[0];
            }

            // Drop empty parts if any.
            $dateRange = array_values(array_filter($dateRange, fn ($v) => $v !== ''));
        }

        if (! empty($this->exportClass)) {
            switch ($type) {
                case 'csv':
                    return Excel::download(new $this->exportClass($columns, $dateRange, $exportDoctorId), 'file.csv', \Maatwebsite\Excel\Excel::CSV);
                    break;
                case 'xlsx':
                    return Excel::download(new $this->exportClass($columns, $dateRange, $exportDoctorId), 'file.xlsx', \Maatwebsite\Excel\Excel::XLSX);
                    break;
                case 'xls':
                    return Excel::download(new $this->exportClass($columns, $dateRange, $exportDoctorId), 'file.xls', \Maatwebsite\Excel\Excel::XLS);
                    break;
                case 'ods':
                    return Excel::download(new $this->exportClass($columns, $dateRange, $exportDoctorId), 'file.ods', \Maatwebsite\Excel\Excel::ODS);
                    break;
                case 'html':
                    return Excel::download(new $this->exportClass($columns, $dateRange, $exportDoctorId), 'file.html', \Maatwebsite\Excel\Excel::HTML);
                    break;
                case 'pdf':
                    return Excel::download(new $this->exportClass($columns, $dateRange, $exportDoctorId), 'file.pdf', \Maatwebsite\Excel\Excel::DOMPDF);
                    break;
            }
        }

        return abort(500);
    }
}
