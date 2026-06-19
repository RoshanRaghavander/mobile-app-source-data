<?php

namespace App\Http\Controllers\Api\V1\User;

use Exception;
use App\Models\MyAddress;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use App\Http\Helpers\Api\Helpers as ApiResponse;

class AddressController extends Controller
{
    public function index()    {
        $my_address = MyAddress::where("user_id",auth()->user()->id)->get();
        $message = ['success' =>  [__('Data fetch Successfully')]];
        return ApiResponse::success($message, $my_address);
    }


    public function edit(Request $request){

        $address = MyAddress::find($request->target);
        if(!$address){
            $error = ['error'=>[__('Request Invalid')]];
            return ApiResponse::error($error);
        }


        $message = ['success' =>  [__('Data fetch Successfully')]];
        return ApiResponse::success($message, $address);



    }



    public function store(Request $request)
    {
        $validator = Validator::make($request->all(),[
            'address'      => "required|string|max:100",
            'landmark'     => "required|string|max:100",
            'mobile'       => "required|string|max:15",
            'address_type' => "nullable|string|max:10",
            'google_map'   => "required|string|max:255",
        ]);

        if($validator->fails()) {
            $error = ['error' => [$validator->errors()->all()]];
            return ApiResponse::onlyValidation($error);
        }

        $validated               = $validator->validate();
        $validated['user_id']    = auth()->user()->id;
        $validated['created_at'] = now();

        try{
             MyAddress::create($validated);
        }catch(Exception $e) {
            $error = ['error'=>[__('Something went wrong! Please try again')]];
            return ApiResponse::error($error);
        }

        $message =  ['success'=>[__('Address Added successfully')]];
        return ApiResponse::onlySuccess($message);

    }




    public function update(Request $request)
    {

        $address = MyAddress::find($request->target);
        if (!$address) {
            $error = ['error'=>[__('Opps! Target State not found')]];
            return ApiResponse::error($error);
        }

        $validator = Validator::make($request->all(),[
            'address'  => "required|string|max:100",
            'landmark' => "required|string|max:100",
            'mobile' => "required|string|max:100",
            'address_type' => "nullable|string|max:10",
            'google_map' => "required|string|max:255",
        ]);

        if($validator->fails()) {
            $error = ['error' => [$validator->errors()->all()]];
            return ApiResponse::onlyValidation($error);
        }

        $validated              = $validator->validate();
        $validated['mobile']    = $validated["mobile"];
        $validated['user_id']   = auth()->user()->id;
        $validated['updated_at'] = now();

        try {
            $address->update($validated);
        } catch (Exception $e) {
            $error = ['error'=>[__('Something went wrong! Please try again')]];
            return ApiResponse::error($error);
        }


        $message =  ['success'=>[__('Address Updated successfully')]];
        return ApiResponse::onlySuccess($message);
    }





    public function delete(Request $request) {
        $validator = Validator::make($request->all(),[
            'target' => 'required|string',
        ]);
        $validated = $validator->validate();
        $category = MyAddress::where("id",$validated['target'])->first();

        try{
            $category->delete();
        }catch(Exception $e) {
            $error = ['error'=>[__('Something went wrong! Please try again')]];
            return ApiResponse::error($error);
        }

        $message =  ['success'=>[__('Address deleted successfully')]];
        return ApiResponse::onlySuccess($message);
    }

}
