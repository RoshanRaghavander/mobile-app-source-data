<?php

namespace App\Http\Controllers;

use Exception;
use App\Models\UserWallet;
use App\Models\Transaction;
use App\Models\Admin\Coupon;
use Illuminate\Http\Request;
use App\Models\Admin\Currency;
use App\Http\Controllers\Controller;
use App\Models\Vendor\VendorService;
use App\Models\Admin\CouponUserTrack;
use App\Constants\PaymentGatewayConst;
use Illuminate\Support\Facades\Session;
use Gloudemans\Shoppingcart\Facades\Cart;
use Illuminate\Support\Facades\Validator;
use App\Models\Admin\PaymentGatewayCurrency;
use App\Http\Helpers\Api\Helpers as apiResponse;
use App\Models\MyAddress;
use App\Models\Vendor\ServiceSchedule;

class CheckoutController extends Controller
{
    public function checkoutShow() {
        $cart = Cart::content();
        $service_charge = getServiceFixedCharge($cart)+getServicePercentCharge($cart);
        $service= VendorService::first();
        $scheduleTime = ServiceSchedule::get();
        $my_address = MyAddress::where('user_id',auth()->user()->id)->OrderBy('id','desc')->get();

        $user_wallets = UserWallet::auth()->get();
        $user_currencies = Currency::whereIn('id',$user_wallets->pluck('id')->toArray())->get();

        $payment_gateways_currencies = PaymentGatewayCurrency::whereHas('gateway', function ($gateway) {
            $gateway->where('slug', PaymentGatewayConst::add_money_slug());
            $gateway->where('status', 1);
        })->get();

        return view('frontend.pages.checkout',compact(
            'cart',
            'service',
            'scheduleTime',
            'service_charge',
            'payment_gateways_currencies',
            'my_address',
            // 'transactions',
        ));

    }


    public function addressSave(Request $request)
    {
        $validator = Validator::make($request->all(),[
            'address'  => "required|string|max:100",
            'landmark' => "nullable|string|max:100",
            'mobile' => "required|string|max:15",
            'address_type' => "required|string|max:10",
            'google_map' => "nullable|string|max:255",
        ]);

        if($validator->fails()) {
            return back()->withErrors($validator)->withInput()->with('modal','.address_add_modal');
        }
        $validated               = $validator->validate();
        $validated['user_id']    = auth()->user()->id;
        $validated['landmark'] = $validator->validated()['landmark'] ?? '';
        $validated['google_map'] = $validator->validated()['google_map'] ?? '';
        $validated['created_at'] = now();

        $address_id = MyAddress::insertGetId($validated);
        try{
            $addresses = MyAddress::where("user_id",auth()->user()->id)->get();
            $addressOptions = [];
            foreach ($addresses as $address) {
                $isSelected = ($address->id == $address_id) ? 'selected' : '';
                $addressOptions[] = '<option value="' . $address->id . '" '.$isSelected.'>' ."$address->address_type ". '('. $address->address.')' . '</option>';
            }
            return response()->json($addressOptions);

        }catch(Exception $e) {
            return back()->with(['error' => [__('Something went wrong! Please try again')]]);
        }

        return back()->with(['success' => [__('Address Added successfully')]]);

    }


    public function addressFetch(Request $request){
        if ($request->ajax()) {
            $addresses = MyAddress::latest()->get();

            $addressOptions = [];
            foreach ($addresses as $address) {
                $addressOptions[] = '<option value="' . $address->id . '">' . $address->address . '</option>';
            }

            return response()->json(['addressOptions' => $addressOptions]);
        }
    }

    public function applyCoupon(Request $request) {
        if ($request->ajax()) {
            $validator = Validator::make($request->all(), [
                'coupon'    => 'required|string',
            ]);
            if($validator->stopOnFirstFailure()->fails()){
                $error = ['errors' => $validator->errors()];
                return apiResponse::error($error, null, 500);
            }
            $validated = $validator->safe()->all();
            $coupon_check = Coupon::where('code',$request->coupon)->where('status',1)->first();



            if ($coupon_check) {
                $big_amount = $coupon_check->amount>Cart::subtotal();
                if ($big_amount) {
                    $error = ['error' => [__('You can\'t use this coupon')]];
                    return apiResponse::error($error, null, 422);
                }

                if ($coupon_check->expiration_type==1) {
                    if ($coupon_check->coupon_count>$coupon_check->coupon_used) {
                        $userTrack = CouponUserTrack::where('coupon_id',$coupon_check->id)->where('user_id',auth()->user()->id)->first();
                        if (!$userTrack) {
                            CouponUserTrack::create(['coupon_id'=>$coupon_check->id,'user_id'=>auth()->user()->id]);
                            $coupon_check->update(['coupon_used'=>$coupon_check->coupon_used+1]);
                            $cart = Cart::content();
                            $service_charge = getServiceFixedCharge($cart)+getServicePercentCharge($cart);
                            $main_amount = Cart::subtotal()+$service_charge-$coupon_check->amount;

                            Session::put('coupon',[
                                'code' => $coupon_check->code,
                                'amount' => $coupon_check->amount,
                                'main_balance' => $main_amount,
                            ]);

                            $data = [
                                'main_amount' => number_format(Session::get('coupon')['main_balance'],2),
                                'discount' => number_format(Session::get('coupon')['amount'],2),

                            ];

                            $message =  ['success'=>['Coupon Applied']];
                            return apiResponse::success($message,$data);
                        }else {
                            $error = ['error' => [__('Already used This coupon')]];
                            return apiResponse::error($error, null, 422);
                        }
                    }else {
                        $error = ['error' => [__('Coupon Code is Expired')]];
                        return apiResponse::error($error, null, 422);
                    }

                }else{

                    if(date('Y-m-d', strtotime(date('Y-m-d')))<= date('Y-m-d', strtotime($coupon_check->valid_date))){
                        if ($coupon_check->coupon_count>$coupon_check->coupon_used) {
                            $userTrack = CouponUserTrack::where('coupon_id',$coupon_check->id)->where('user_id',auth()->user()->id)->first();
                            if (!$userTrack) {
                                CouponUserTrack::create(['coupon_id'=>$coupon_check->id,'user_id'=>auth()->user()->id]);
                                $coupon_check->update(['coupon_used'=>$coupon_check->coupon_used+1]);
                                $cart = Cart::content();
                                $service_charge = getServiceFixedCharge($cart)+getServicePercentCharge($cart);
                                $main_amount = Cart::subtotal()+$service_charge-$coupon_check->amount;

                                Session::put('coupon',[
                                    'code' => $coupon_check->code,
                                    'amount' => $coupon_check->amount,
                                    'main_balance' => $main_amount,
                                ]);

                                $data = [
                                    'main_amount' => Session::get('coupon')['main_balance'],
                                    'discount' => number_format(Session::get('coupon')['amount'],2),
                                ];

                                $message =  ['success'=>[__('Coupon Applied')]];
                                return apiResponse::success($message,$data);
                            }else {
                                $error = ['error' => [__('Already used This coupon')]];
                                return apiResponse::error($error, null, 422);
                            }
                        }else {
                            $error = ['error' => [__('Coupon Code is Expired')]];
                            return apiResponse::error($error, null, 422);
                        }
                    }else{
                        $error = ['error' => [__('Coupon Code is Expired')]];
                        return apiResponse::error($error, null, 422);
                    }
                }
            }else {

                $error = ['error' => [__('Coupon Code Is Invalid')]];
                return apiResponse::error($error, null, 422);

            }

        }
    }

}
