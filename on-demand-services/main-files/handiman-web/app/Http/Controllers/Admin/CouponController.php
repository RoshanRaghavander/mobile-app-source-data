<?php

namespace App\Http\Controllers\Admin;

use Exception;
use App\Models\Admin\Coupon;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Helpers\Response;
use Illuminate\Support\Facades\Validator;

class CouponController extends Controller
{
    public function index() {
        $page_title = __("Coupon");
        $coupon = Coupon::orderBy('id','DESC')->paginate(15);
        return view('admin.sections.coupon.index',compact('page_title','coupon'));
    }

    public function store(Request $request) {
        $validator = Validator::make($request->all(), [
            'code'            => 'required|max:50|string',
            'amount'          => 'required|numeric',
            'coupon_count'    => 'nullable|max:50|string',
            'valid_date'      => 'nullable|string',
            'expiration_type' => 'required|string',
        ]);
        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput()->with("modal", "#coupon-add");
        }

        $validated = $validator->validate();
        $validated['admin_id'] = auth()->user()->id;
        $validated['created_at'] = now();

        try {
            Coupon::create($validated);
        } catch (Exception $e) {
            return back()->with(['error' => [__('Something went wrong! Please try again')]]);
        }
        return back()->with(['success' => [__('Coupon created successfully!')]]);

    }

    public function update(Request $request)
    {
        $coupon = Coupon::find($request->target);
        if (!$coupon) {
            return back()->with(['error' => __("Opps! Target time not found!")]);
        }

        $validator = Validator::make($request->all(), [
            'code'            => 'required|max:50|string',
            'amount'          => 'required|numeric',
            'count'           => 'nullable|max:50|string',
            'valid_date'      => 'nullable|string',
            'expiration_type' => 'required|string',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput()->with("modal", "#edit_coupon");
        }
        $validated = $validator->validate();
        $validated['admin_id'] = auth()->user()->id;
        $validated['updated_at'] = now();

        try {
            $coupon->update($validated);
        } catch (Exception $e) {
            return back()->with(['error' => [__('Something went wrong! Please try again')]]);
        }
        return back()->with(['success' => [__("Coupon updated successfully!")]]);
    }



    public function delete(Request $request) {
        $validator = Validator::make($request->all(),[
            'target' => 'required|string',
        ]);
        $validated = $validator->validate();
        $coupon = Coupon::where("id",$validated['target'])->first();

        try{
            $coupon->delete();
        }catch(Exception $e) {
            return back()->with(['error' => [__('Something went wrong! Please try again')]]);
        }
        return back()->with(['success' => [__('Coupon deleted successfully!')]]);
    }







    public function statusUpdate(Request $request) {
        $validator = Validator::make($request->all(),[
            'status'                    => 'required|boolean',
            'data_target'               => 'required|string',
        ]);


        if ($validator->stopOnFirstFailure()->fails()) {
            $error = ['error' => $validator->errors()];
            return Response::error($error,null,400);
        }

        $validated = $validator->safe()->all();
        $id = $validated['data_target'];

        $setup_status = coupon::findOrFail($id);

        if(!$setup_status) {
            $error = ['error' => [__('Page record not found in our system.')]];
            return Response::error($error,null,404);
        }


        try{

            $setup_status->update([
                'status' => ($validated['status'] == true) ? false : true,
            ]);

        }catch(Exception $e) {
            $error = ['error' => [__('Something went wrong! Please try again')]];
            return Response::error($error,null,500);
        }

        $success = ['success' => [__('Coupon status updated successfully!')]];

        return Response::success($success,null,200);
    }




}
