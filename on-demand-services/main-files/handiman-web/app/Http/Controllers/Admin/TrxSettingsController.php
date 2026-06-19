<?php

namespace App\Http\Controllers\Admin;

use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\Admin\PickupdeleveryCharge;
use App\Models\Admin\ServiceCategory;
use App\Models\Admin\ServiceFeesCharge;
use App\Models\Admin\TransactionSetting;
use Illuminate\Support\Facades\Validator;

class TrxSettingsController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $page_title = "Fees & Charges";
        $categories = ServiceCategory::get();
        $ServiceFeesCharge = ServiceFeesCharge::with('category')->get();
        $pickup_delivery_charge = PickupdeleveryCharge::first();

        return view('admin.sections.fees_charge.index',compact(
            'page_title',
            'ServiceFeesCharge',
            'pickup_delivery_charge'
        ));

    }

    /**
     * Update transaction charges
     * @param Request closer
     * @return back view
     */

    public function serviceChargeUpdate(Request $request){
        $validator = Validator::make($request->all(),[
            'service_cat_id'        => 'required',
            'vendor_fixed_charge'   => 'required|numeric',
            'vendor_percent_charge' => 'required|numeric',
            'user_fixed_charge'     => 'required|numeric',
            'user_percent_charge'   => 'required|numeric',
        ]);
        $validated = $validator->validate();
        $validated['admin_id'] = auth()->user()->id;
        $transaction_setting = ServiceFeesCharge::where('category_id',$request->service_cat_id)->first();
        try{
            $transaction_setting->update($validated);
        }catch(Exception $e) {
            return back()->with(['error' => [__('Something went wrong! Please try again')]]);
        }

        return back()->with(['success' => [__('Service Charge Updated Successfully!')]]);

    }





    public function pickupDeliveryUpdate(Request $request){

        // $pickup_delivery = PickupdeleveryCharge::where('id',$request->id);

        $validator = Validator::make($request->all(),[
            'charge_id'               => 'nullable',
            'pickup_fixed_charge'     => 'required',
            'delivery_fixed_charge'   => 'required',
            'delivery_percent_charge' => 'required',
        ]);

        $validated = $validator->validate();
        $validated['admin_id'] = auth()->user()->id;
        $pickup_delivery = PickupdeleveryCharge::where('id',$request->charge_id)->first();

        try{
            if (!$pickup_delivery) {
                PickupdeleveryCharge::create($validated);
            }else{
                $pickup_delivery->update($validated);
            }

        }catch(Exception $e) {
            return back()->with(['error' => [__('Something went wrong! Please try again')]]);
        }

        return back()->with(['success' => [__('Pickup & Delivery Charge Updated!')]]);

    }


    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
