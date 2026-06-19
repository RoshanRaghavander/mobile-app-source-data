<?php

namespace Modules\Appointment\Transformers;

use Illuminate\Http\Resources\Json\JsonResource;
use Carbon\Carbon;

class MedicalReportRescource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request
     * @return array
     */
    public function toArray($request)
    {
        
        $test_case_name = null;
        if($this->encounterTestCase){
             $testCase = $this->encounterTestCase;
             $isPackage = $testCase->type === 'package';
             if($isPackage && $testCase->package){
                  $test_case_name = $testCase->package->name ?? $testCase->package->package_name;
             } elseif(!$isPackage && $testCase->testCase) {
                  $test_case_name = $testCase->testCase->name ?? $testCase->testCase->test_name;
             }
        }
        
        return [
            'id'=> $this->id,
            // 'user_id'=> $this->user_id,
            // 'encounter_id'=>$this->encounter_id,
            'test_case_id' => $this->test_case_id,
            'test_case_name' => $test_case_name,
            // 'name'=>$this->name,
            // 'date'=>$this->date,
            'report'=>$this->file_url,
            // 'created_by'=> $this->created_by,
            // 'updated_by'=> $this->updated_by,
            // 'deleted_by'=> $this->deleted_by,
            // 'created_at'=> $this->created_at,
            // 'updated_at'=> $this->updated_at,
            // 'deleted_at'=> $this->deleted_at
        ];
    }
}
