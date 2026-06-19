<?php

namespace App\Http\Controllers\Api\V1;

use Exception;
use App\Models\MyAddress;
use App\Models\UserWallet;
use App\Models\Transaction;
use App\Models\Admin\Coupon;
use Illuminate\Http\Request;
use App\Models\ServiceReview;
use App\Models\TemporaryData;
use App\Constants\GlobalConst;
use Illuminate\Support\Facades\DB;
use App\Models\Admin\BasicSettings;
use App\Http\Controllers\Controller;
use App\Models\Admin\PaymentGateway;
use App\Models\Vendor\VendorService;
use Illuminate\Support\Facades\Auth;
use App\Models\Admin\CouponUserTrack;
use App\Models\Admin\ServiceCategory;
use App\Constants\PaymentGatewayConst;
use App\Models\Vendor\ServiceSchedule;
use App\Traits\PaymentGateway\Authorize;
use App\Models\Admin\ServiceOrderDetails;
use Illuminate\Support\Facades\Validator;
use App\Models\Vendor\ServiceDateSchedule;
use App\Models\Admin\PaymentGatewayCurrency;
use net\authorize\api\contract\v1 as AnetAPI;
use App\Http\Helpers\Api\Helpers as ApiResponse;
use KingFlamez\Rave\Facades\Rave as Flutterwave;
use net\authorize\api\controller as AnetController;
use App\Http\Helpers\PaymentGateway as HelpersPaymentGateway;


class ServiceOrderController extends Controller
{
    use Authorize;

    public function serviceDetails(Request $request) {

        $reviews = ServiceReview::where('service_id',$request->id)->get();
        $reviewData = $reviews->map(function ($review) {
            return [
                'id' => $review->id,
                'name' => $review->user->full_name ?? '',
                'comment' => $review->review ?? '',
                'image' => $review->user->image ?? '',
                'date' => $review->created_at ?? '',
            ];
        });

        $vendorService = VendorService::where('id',$request->id)->first();
        if(!$vendorService){
            $error = ['error'=>[__('Request Invalid')]];
            return ApiResponse::error($error);
        }
        $serviceDetails=[
            'id'=>$vendorService->id,
            'vendor_id'=>$vendorService->vendor_id,
            'image'=>$vendorService->thumbnail,
            'vendor'=>$vendorService->vendor->full_name,
            'service_name'=>$vendorService->service_name,
            'item'=>$vendorService->item,
            'price'=>$vendorService->price,
            'details'=>$vendorService->details,

        ];

        $data=[
            'service_image_path' => files_asset_path_basename('service'),
            'currency_code' => get_default_currency_code(),
            'default_image' =>files_asset_path_basename('default'),
            'user_image' =>files_asset_path_basename('user-profile'),
            'serviceDetails'=>$serviceDetails,
            'reviews' => $reviewData,
        ];

        $message = ['success' =>  [__('Service details fetch Successfully')]];
        return ApiResponse::success($message, $data);
    }


    public function services() {
        $categories = ServiceCategory::with('service','fees')->where('status',1)->orderBy('id','DESC')->get();

        $data =[
            'service_image_path' => files_asset_path_basename('service'),
            'category_image_path' => files_asset_path_basename('category'),
            'default_image' =>files_asset_path_basename('default'),
            'currency_code' => get_default_currency_code(),
            'categories'=> $categories,
        ];
        $message = ['success' =>  [__('Service fetch Successfully')]];
        return ApiResponse::success($message, $data);
    }


    // time schedule for service Order

    public function getDateTime() {

        $dates = ServiceDateSchedule::get();
        $scheduleTime = ServiceSchedule::get();

        // gateways List
        $gateways = PaymentGateway::where('status', 1)->where('slug', PaymentGatewayConst::add_money_slug())->get()->map(function($gateway){

            $currencies = PaymentGatewayCurrency::where('payment_gateway_id',$gateway->id)->get()->map(function($data){
              return[
                'id' => $data->id,
                'payment_gateway_id' => $data->payment_gateway_id,
                'type' => $data->gateway->type,
                'name' => $data->name,
                'alias' => $data->alias,
                'currency_code' => $data->currency_code,
                'currency_symbol' => $data->currency_symbol,
                'image' => $data->image,
                'min_limit' => getAmount($data->min_limit,4),
                'max_limit' => getAmount($data->max_limit,4),
                'percent_charge' => getAmount($data->percent_charge,4),
                'fixed_charge' => getAmount($data->fixed_charge,4),
                'rate' => getAmount($data->rate,4),
                'created_at' => $data->created_at,
                'updated_at' => $data->updated_at,
              ];

            });
            return[
                'id' => $gateway->id,
                'image' => $gateway->image,
                'slug' => $gateway->slug,
                'code' => $gateway->code,
                'type' => $gateway->type,
                'alias' => $gateway->alias,
                'supported_currencies' => $gateway->supported_currencies,
                'status' => $gateway->status,
                'currencies' => $currencies

            ];
        });

        // payment type
        $paymentType = [
            [
                'id'    => 1,
                'field_name' => 'cash_on_delivery',
                'label_name' => "Cash On Delivery",
                'value' => "cash_on_delivery",
            ],
            [
                'id'    => 2,
                'field_name' => 'online_payment',
                'label_name' => "Online Payment",
                'value' => "online_payment",
            ],

         ];
          $paymentType = (array) $paymentType;




        $data = [
            'scheduleTime' => $scheduleTime,
            'dates' => $dates,
            'gateways'=> $gateways,
            'paymentType' => $paymentType,
        ];

        $message = ['success' => [__('DateTime fetch Successfully')]];
        return ApiResponse::success($message, $data);
    }



    public function getAddress() {
        $address = MyAddress::where('user_id',Auth::user()->id)->get();

        $data = [
            'address' => $address,
        ];

        $message = ['success' => [__('Address fetch Successfully')]];
        return ApiResponse::success($message, $data);
    }

    public function addressSave(Request $request)
    {
        $validator = Validator::make($request->all(),[
            'address'      => "required|string|max:100",
            'landmark'     => "nullable|string|max:100",
            'mobile'       => "required|string|max:15",
            'address_type' => "required|string|max:10",
            'google_map'   => "nullable|string|max:255",
        ]);

        if($validator->fails()) {
            $error = ['error' => [$validator->errors()->all()]];
            return ApiResponse::onlyValidation($error);
        }

        $validated               = $validator->validate();
        $validated['user_id']    = Auth::user()->id;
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


    public function applyCoupon(Request $request) {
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
                if ($coupon_check->expiration_type==1) {
                    if ($coupon_check->coupon_count>$coupon_check->coupon_used) {
                        $userTrack = CouponUserTrack::where('coupon_id',$coupon_check->id)->where('user_id',auth()->user()->id)->first();
                        if (!$userTrack) {
                            CouponUserTrack::create(['coupon_id'=>$coupon_check->id,'user_id'=>auth()->user()->id]);
                            $coupon_check->update(['coupon_used'=>$coupon_check->coupon_used+1]);

                            $data = [
                                'coupon'=>$coupon_check,
                            ];

                            $message =  ['success'=>[__('Coupon Applied')]];
                            return apiResponse::success($message,$data);
                        }else {
                            $error = ['error'=>[__('Already used This coupon')]];
                            return ApiResponse::error($error);
                        }
                    }else {
                        $error = ['error'=>[__('Coupon Code is Expired')]];
                        return ApiResponse::error($error);
                    }

                }else{

                    if(date('Y-m-d', strtotime(date('Y-m-d')))<= date('Y-m-d', strtotime($coupon_check->valid_date))){
                        if ($coupon_check->coupon_count>$coupon_check->coupon_used) {
                            $userTrack = CouponUserTrack::where('coupon_id',$coupon_check->id)->where('user_id',auth()->user()->id)->first();
                            if (!$userTrack) {
                                CouponUserTrack::create(['coupon_id'=>$coupon_check->id,'user_id'=>auth()->user()->id]);
                                $coupon_check->update(['coupon_used'=>$coupon_check->coupon_used+1]);


                                $data = [
                                    'coupon'=>$coupon_check,
                                ];

                                $message =  ['success'=>[__('Coupon Applied')]];
                                return apiResponse::success($message,$data);
                            }else {
                                $error = ['error'=>[__('Already used This coupon')]];
                                return ApiResponse::error($error);
                            }
                        }else {
                            $error = ['error'=>[__('Coupon Code is Expired')]];
                            return ApiResponse::error($error);
                        }
                    }else{
                        $error = ['error' => [__('Coupon Code is Expired')]];
                        return apiResponse::error($error, null, 422);
                    }
                }
            }else {

                $error = ['error'=>[__('Coupon Code is Expired')]];
                return ApiResponse::error($error);

            }

    }



    public function checkout(Request $request) {

        $validator = Validator::make($request->all(), [
            'schedule_time' => 'required|string',
            'schedule_date' => 'required|string',
            'address'       => 'required|string',
            'payment_type'  => 'required|string',
            'currency'      => 'required|string',
            'card_info'     => 'required',
            'coupon_amount' => 'nullable|numeric',
        ]);

        if($validator->fails()) {
            $error = ['error' => [$validator->errors()->all()]];
            return ApiResponse::onlyValidation($error);
        }
        $validated = $validator->validate();

        $card_info = json_decode($validated['card_info'],true);

        $address = MyAddress::where('id',$validated['address'])->first();
        if (!$address) {
            $error = ['error' => ["Invalid Address"]];
            return ApiResponse::error($error);
        }

        $order = [
            'name'             => auth()->user()->firstname,
            'address'           => $address->address,
            'landmark'         => $address->landmark,
            'address_type'     => $address->address_type,
            'phone'            => $address->mobile ?? '',
            'google_map'       => $address->google_map,
            'schedule_time'    => $validated['schedule_time'],
            'schedule_date'    => $validated['schedule_date'],
            'type_address'     => $validated['address'],
            'payment_type'     => $validated['payment_type'],
            'my_wallet'         => $request->payment_type == "online_payment" && $request->currency=="my_wallet"  ? true : false,
            'service_type'     => PaymentGatewayConst::SERVICE,
            'cart_info'     => $card_info,

        ];

        $mainBalance = apiSubtotal($card_info)+getServiceFixedChargeApi($card_info)+getServicePercentChargeApi($card_info);

        $coupon = $validated['coupon_amount'] ?? 0;
        $total = $mainBalance-$coupon;

        if ($request->payment_type == "cash_on_delivery") {

                $id = DB::table("transactions")->insertGetId([
                    'details'                     => json_encode($order),
                    'user_id'                     => auth()->user()->id,
                    'vendor_id'                   => vendorIdGet($card_info),
                    'request_amount'              => apiSubtotal($card_info),
                    'fixed_charge'                => getServiceFixedChargeApi($card_info),
                    'percent_charge'              => getServicePercentChargeApi($card_info),
                    'total_charge'                => getServiceFixedChargeApi($card_info)+getServicePercentChargeApi($card_info),
                    'payable'                     => $total,
                    'discount'                    => $coupon,
                    'type'                        => PaymentGatewayConst::TYPESERVICEORDER,
                    'trx_id'                      => 'SO'.getTrxNum(),
                    'attribute'                   => PaymentGatewayConst::SERVICE,
                    'status'                      => PaymentGatewayConst::STATUSPENDING,
                    'created_at'                  => now(),

                ]);

                $transaction = DB::table("transactions")->where('id', $id)->first();
                $trx_id = $transaction->trx_id;

                $serviceOrderDetailsData = [];
                foreach ($card_info as $detail) {
                    $serviceOrderDetailsData[] = [
                        'transaction_id' => $id,
                        'trx_id'         => $trx_id,
                        'vendor_id'      => $detail['options']['vendor_id'],
                        'user_id'        => $detail['options']['user_id'],
                        'category_id'    => $detail['options']['cat_id'],
                        'service_id'     => $detail['id'],
                        'service_name'   => $detail['name'],
                        'quantity'       => $detail['qty'],
                        'single_price'   => $detail['price'],
                        'item'           => $detail['options']['item'],
                        'fixed_charge'   => getServiceFixedChargeSingleApi($detail),
                        'percent_charge' => getServicePercentChargeSingleApi($detail),
                        'discount'       => getAmountWithDiscount(),
                        'status'         => PaymentGatewayConst::STATUSPENDING,
                        'created_at'     => now(),
                    ];
                }

                ServiceOrderDetails::insert($serviceOrderDetailsData);
                $message = ['success'=>[__('Service Order Insert Successfully')]];
                return ApiResponse::success($message);
        }
        elseif($request->payment_type == "online_payment" && $request->currency=="my_wallet"){
            $user_wallet = UserWallet::where('user_id', Auth::user()->id)->first();
            if ($user_wallet->balance<$total) {
                $message = ['error'=>[__('Sorry, Insufficient Balance')]];
                return ApiResponse::onlyError($message);
            }

            $id = DB::table("transactions")->insertGetId([
                'details'                     => json_encode($order),
                'user_id'                     => auth()->user()->id,
                'vendor_id'                   => vendorIdGet($card_info),
                'request_amount'              => apiSubtotal($card_info),
                'fixed_charge'                => getServiceFixedChargeApi($card_info),
                'percent_charge'              => getServicePercentChargeApi($card_info),
                'total_charge'                => getServiceFixedChargeApi($card_info)+getServicePercentChargeApi($card_info),
                'payable'                     => $total,
                'discount'                    => $coupon,
                'type'                        => PaymentGatewayConst::TYPESERVICEORDER,
                'trx_id'                      => 'SO'.getTrxNum(),
                'attribute'                   => PaymentGatewayConst::SERVICE,
                'status'                      => PaymentGatewayConst::STATUSPENDING,
                'created_at'                  => now(),

            ]);

            $transaction = DB::table("transactions")->where('id', $id)->first();
            $trx_id = $transaction->trx_id;

            $serviceOrderDetailsData = [];
            foreach ($card_info as $detail) {
                $serviceOrderDetailsData[] = [
                    'transaction_id' => $id,
                    'trx_id'         => $trx_id,
                    'vendor_id'      => $detail['options']['vendor_id'],
                    'user_id'        => $detail['options']['user_id'],
                    'category_id'    => $detail['options']['cat_id'],
                    'service_id'     => $detail['id'],
                    'service_name'   => $detail['name'],
                    'quantity'       => $detail['qty'],
                    'single_price'   => $detail['price'],
                    'item'           => $detail['options']['item'],
                    'fixed_charge'   => getServiceFixedChargeSingleApi($detail),
                    'percent_charge' => getServicePercentChargeSingleApi($detail),
                    'discount'       => getAmountWithDiscount(),
                    'status'         => PaymentGatewayConst::STATUSPENDING,
                    'created_at'     => now(),
                ];
            }
            ServiceOrderDetails::insert($serviceOrderDetailsData);
            $user_wallet->balance -= $total;
            $user_wallet->save();

            $message = ['success'=>[__('Service Order Insert Successfully')]];
            return ApiResponse::success($message);
        }
        elseif ($request->payment_type == "online_payment") {

            $validator = Validator::make($request->all(), [
                'currency'  => "required|exists:payment_gateway_currencies,alias",
            ]);
            if($validator->fails()){
                $error =  ['error'=>$validator->errors()->all()];
                return ApiResponse::validation($error);
            }
            $user = auth()->user();
            $request->merge([
                'amount'=>apiSubtotal($card_info),
                'fixed_charge'=> getServiceFixedChargeApi($card_info),
                'percent_charge'=> getServicePercentChargeApi($card_info),
                'order'=> $order,
            ]);

            $alias = $request->currency;
            $amount = $total;
            $payment_gateways_currencies = PaymentGatewayCurrency::where('alias',$alias)->whereHas('gateway', function ($gateway) {
                $gateway->where('slug', PaymentGatewayConst::add_money_slug());
                $gateway->where('status', 1);
                 })->first();
            if( !$payment_gateways_currencies){
            $error = ['error'=>[__('Gateway Information is not available. Please provide payment gateway currency alias')]];
            return ApiResponse::error($error);
            }

            if($amount < ($payment_gateways_currencies->min_limit/$payment_gateways_currencies->rate) || $amount > ($payment_gateways_currencies->max_limit/$payment_gateways_currencies->rate)) {
                $error = ['error'=>[__("Please follow the transaction limit")]];
                return ApiResponse::error($error);
            }

            try{
                $instance = HelpersPaymentGateway::init($request->all())->gateway()->api()->get();
                $trx = $instance['response']['id']??$instance['response']['trx']??$instance['response']['reference_id']??$instance['response']['order_id']  ?? $instance['response']['temp_identifier']??$instance['response'] ?? '';

                $temData = TemporaryData::where('identifier',$trx)->first();
                if(!$temData){
                    $error = ['error'=>["Invalid Request"]];
                    return ApiResponse::error($error);
                }
                $payment_gateway_currency = PaymentGatewayCurrency::where('id', $temData->data->currency)->first();
                $payment_gateway = PaymentGateway::where('id', $temData->data->gateway)->first();


                if($payment_gateway->type == "AUTOMATIC") {
                    if($temData->type == PaymentGatewayConst::STRIPE) {

                        $data =[
                            'gateway_type' => $payment_gateway->type,
                            'gateway_currency_name' => $payment_gateway_currency->name,
                            'alias' => $payment_gateway_currency->alias,
                            'identify' => $temData->type,
                            'url' => @$temData->data->response->link."?prefilled_email=".@$user->email,
                            'method' => "get",
                        ];

                        $message =  ['success'=>[__('Service Order Insert Successfully')]];
                        return ApiResponse::success($message,$data);
                    }elseif($temData->type == PaymentGatewayConst::PAYPAL) {
                        $data =[
                            'gateway_type' => $payment_gateway->type,
                            'gateway_currency_name' => $payment_gateway_currency->name,
                            'alias' => $payment_gateway_currency->alias,
                            'identify' => $temData->type,
                            'url' => @$temData->data->response->links,
                            'method' => "get",
                        ];

                        $message =  ['success'=>[__('Service Order Insert Successfully')]];
                        return ApiResponse::success($message,$data);

                    }elseif($temData->type == PaymentGatewayConst::FLUTTER_WAVE) {
                        $data =[
                            'gateway_type' => $payment_gateway->type,
                            'gateway_currency_name' => $payment_gateway_currency->name,
                            'alias' => $payment_gateway_currency->alias,
                            'identify' => $temData->type,
                            'url' => @$temData->data->response->link,
                            'method' => "get",
                        ];

                        $message =  ['success'=>[__('Service Order Insert Successfully')]];
                        return ApiResponse::success($message,$data);

                    }elseif($temData->type == PaymentGatewayConst::SSLCOMMERZ) {

                        $data =[
                            'gateway_type' => $payment_gateway->type,
                            'gateway_currency_name' => $payment_gateway_currency->name,
                            'alias' => $payment_gateway_currency->alias,
                            'identify' => $temData->type,
                            'url' => $instance['response']['link'],
                            'method' => "get",
                        ];
                        $message =  ['success'=>['Service Order Insert Successfully']];
                        return ApiResponse::success($message,$data);

                    }else if($temData->type == PaymentGatewayConst::RAZORPAY){

                        $data =[
                            'gateway_type'          => $payment_gateway->type,
                            'gateway_currency_name' => $payment_gateway_currency->name,
                            'alias'                 => $payment_gateway_currency->alias,
                            'identify'              => $temData->type,
                            'url'                   => $instance['response']['redirect_url'],
                            'method'                => "get",
                        ];
                        $message =  ['success'=>[__('Service Order Insert Successfully')]];
                        return ApiResponse::success($message,$data);

                    }elseif($temData->type == PaymentGatewayConst::PAYSTACK) {
                        $payment_informations =[
                            'trx' =>  $temData->identifier,
                            'gateway_currency_name' =>  $payment_gateway_currency->name,
                            'request_amount' => get_amount($temData->data->amount->requested_amount,$temData->data->amount->default_currency,4),
                            'exchange_rate' => "1".' '.$temData->data->amount->default_currency.' = '.get_amount($temData->data->amount->sender_cur_rate,$temData->data->amount->sender_cur_code,4),
                            'total_charge' => get_amount($temData->data->amount->total_charge,$temData->data->amount->sender_cur_code,4),
                            'will_get' => get_amount($temData->data->amount->will_get,$temData->data->amount->default_currency,4),
                            'payable_amount' =>  get_amount($temData->data->amount->total_amount,$temData->data->amount->sender_cur_code,4),
                        ];
                        $data =[
                            'gateway_type' => $payment_gateway->type,
                            'gateway_currency_name' => $payment_gateway_currency->name,
                            'alias' => $payment_gateway_currency->alias,
                            'identify' => $temData->type,
                            'payment_informations' => $payment_informations,
                            'url' => @$instance['response']['link'],
                            'method' => "get",
                        ];
                        $message =  ['success'=>[__('Service Order Insert Successfully')]];
                        return ApiResponse::success($message, $data);

                    }elseif ($temData->type == PaymentGatewayConst::AUTHORIZE) {
                        $payment_informations =[
                            'trx' =>  $temData->identifier,
                            'gateway_currency_name' =>  $payment_gateway_currency->name,
                            'request_amount' => get_amount($temData->data->amount->requested_amount,$temData->data->amount->default_currency,4),
                            'exchange_rate' => "1".' '.$temData->data->amount->default_currency.' = '.get_amount($temData->data->amount->sender_cur_rate,$temData->data->amount->sender_cur_code,4),
                            'total_charge' => get_amount($temData->data->amount->total_charge,$temData->data->amount->sender_cur_code,4),
                            'will_get' => get_amount($temData->data->amount->will_get,$temData->data->amount->default_currency,4),
                            'payable_amount' =>  get_amount($temData->data->amount->total_amount,$temData->data->amount->sender_cur_code,4),
                        ];

                        $data =[
                            'gateway_type' => $payment_gateway->type,
                            'gateway_currency_name' => $payment_gateway_currency->name,
                            'alias' => $payment_gateway_currency->alias,
                            'identify' => $temData->type,
                            'payment_informations' => $payment_informations,
                            'url' => $instance['response']['redirect_url'],
                            'method' => "get",
                        ];
                        $message =  ['success'=>[__('Service Order Insert Successfully')]];
                        return ApiResponse::success($message, $data);
                    }

                }
            }catch(Exception $e) {
                $error = ['error'=>[__($e->getMessage())]];
                return ApiResponse::error($error);
            }

            return $instance;

        }

    }




    //return success methods
     //stripe success
     public function stripePaymentSuccess($trx){
        $token = $trx;
        $checkTempData = TemporaryData::where("type",PaymentGatewayConst::STRIPE)->where("identifier",$token)->first();
        $message = ['error' => [__('Transaction failed. Record didn\'t saved properly. Please try again')]];

        if(!$checkTempData) return ApiResponse::error($message);
        $checkTempData = $checkTempData->toArray();

        try{
            HelpersPaymentGateway::init($checkTempData)->type(PaymentGatewayConst::TYPESERVICEORDER)->responseReceive('stripe');
        }catch(Exception $e) {
            $message = ['error' => [__("Something went wrong! Please try again")]];
            return ApiResponse::error($message);
        }

        $message = ['success' => [__("Payment Successful, Please Go Back Your App")]];
        return ApiResponse::onlysuccess($message);
    }


    public function stripePaymentCancel(Request $request, $gateway)
    {
        $message = ['error' => ["Something is Wrong"]];
        return ApiResponse::error($message);
    }

    //paypal success
    public function paypalPaymentSuccess(Request $request, $gateway){
        $requestData = $request->all();
        $token = $requestData['token'] ?? "";
        $checkTempData = TemporaryData::where("type",$gateway)->where("identifier",$token)->first();
        if(!$checkTempData) return redirect()->route('service')->with(['error' => ['Transaction Failed. Record didn\'t saved properly. Please try again.']]);
        $checkTempData = $checkTempData->toArray();
        try{
            HelpersPaymentGateway::init($checkTempData)->type(PaymentGatewayConst::TYPESERVICEORDER)->responseReceive('paypal');
        }catch(Exception $e) {
            $message = ['error' => [__("Something went wrong! Please try again")]];
            return ApiResponse::error($message);
        }
        $message = ['success' => [__("Payment Successful, Please Go Back Your App")]];
        return ApiResponse::onlysuccess($message);

    }

    public function paypalPaymentCancel(Request $request, $gateway)
    {
        $message = ['error' => [__("Something is Wrong")]];
        return ApiResponse::error($message);
    }

       // flutterwave success

       public function flutterWavePaymentSuccess()
       {
           $status = request()->status;
           if ($status ==  'successful') {
               $transactionID = Flutterwave::getTransactionIDFromCallback();
               $data = Flutterwave::verifyTransaction($transactionID);
               $requestData = request()->tx_ref;
               $token = $requestData;
               $checkTempData = TemporaryData::where("type",'flutterwave')->where("identifier",$token)->first();
               $message = ['error' => [__('Transaction Failed. Record didn\'t saved properly. Please try again')]];
               if(!$checkTempData) return ApiResponse::error($message);
               $checkTempData = $checkTempData->toArray();
               try{
                    HelpersPaymentGateway::init($checkTempData)->type(PaymentGatewayConst::TYPESERVICEORDER)->responseReceive('flutterWave');
               }catch(Exception $e) {
                    $message = ['error' => [$e->getMessage()]];
                    ApiResponse::error($message);
               }
                $message = ['success' => [__("Payment Successful, Please Go Back Your App")]];
                return ApiResponse::onlysuccess($message);
           }
           elseif ($status ==  'cancelled'){
                $message = ['error' => [__('Payment Cancelled')]];
                ApiResponse::error($message);
           }
           else{
                $message = ['error' => [__('Payment Failed')]];
                ApiResponse::error($message);
           }
       }


     //sslcommerz success
     public function sslcommerzPaymentSuccess(Request $request){

        $data = $request->all();
        $token = $data['tran_id'];
        $checkTempData = TemporaryData::where("type",PaymentGatewayConst::SSLCOMMERZ)->where("identifier",$token)->first();
        $message = ['error' => [__('Transaction Failed. Record didn\'t saved properly. Please try again')]];
        if(!$checkTempData) return ApiResponse::error($message);
        $checkTempData = $checkTempData->toArray();

        $creator_table = $checkTempData['data']->creator_table ?? null;
        $creator_id = $checkTempData['data']->creator_id ?? null;
        $creator_guard = $checkTempData['data']->creator_guard ?? null;
        $api_authenticated_guards = PaymentGatewayConst::apiAuthenticateGuard();
        if($creator_table != null && $creator_id != null && $creator_guard != null) {
            if(!array_key_exists($creator_guard,$api_authenticated_guards)) throw new Exception('Request user doesn\'t save properly. Please try again');
            $creator = DB::table($creator_table)->where("id",$creator_id)->first();
            if(!$creator) throw new Exception("Request user doesn\'t save properly. Please try again");
            $api_user_login_guard = $api_authenticated_guards[$creator_guard];
            Auth::guard($api_user_login_guard)->loginUsingId($creator->id);
        }
        if( $data['status'] != "VALID"){
            $message = ['error' => ["Service Order Failed"]];
            return ApiResponse::error($message);
        }
        try{
            HelpersPaymentGateway::init($checkTempData)->type(PaymentGatewayConst::TYPESERVICEORDER)->responseReceive('sslcommerz');
        }catch(Exception $e) {
            $message = ['error' => ["Something Is Wrong..."]];
            return ApiResponse::error($message);
        }
        $message = ['success' => [__("Payment Successful, Please Go Back Your App")]];
        return ApiResponse::onlysuccess($message);
    }

     //sslCommerz fails
     public function sslcommerzPaymentFails(Request $request){
        $data = $request->all();

        $token = $data['tran_id'];
        $checkTempData = TemporaryData::where("type",PaymentGatewayConst::SSLCOMMERZ)->where("identifier",$token)->first();
        $message = ['error' => [__('Transaction Failed. Record didn\'t saved properly. Please try again')]];
        if(!$checkTempData) return ApiResponse::error($message);
        $checkTempData = $checkTempData->toArray();

        $creator_table = $checkTempData['data']->creator_table ?? null;
        $creator_id = $checkTempData['data']->creator_id ?? null;
        $creator_guard = $checkTempData['data']->creator_guard ?? null;

        $api_authenticated_guards = PaymentGatewayConst::apiAuthenticateGuard();
        if($creator_table != null && $creator_id != null && $creator_guard != null) {
            if(!array_key_exists($creator_guard,$api_authenticated_guards)) throw new Exception(__('Request user doesn\'t save properly. Please try again'));
            $creator = DB::table($creator_table)->where("id",$creator_id)->first();
            if(!$creator) throw new Exception("Request user doesn\'t save properly. Please try again");
            $api_user_login_guard = $api_authenticated_guards[$creator_guard];
            Auth::guard($api_user_login_guard)->loginUsingId($creator->id);
        }
        if( $data['status'] == "FAILED"){
            TemporaryData::destroy($checkTempData['id']);
            $message = ['error' => [__("Service Order Failed")]];
            return ApiResponse::error($message);
        }

    }


    //sslCommerz canceled
    public function sslcommerzPaymentCancel(Request $request){
        $data = $request->all();
        $token = $data['tran_id'];
        $checkTempData = TemporaryData::where("type",PaymentGatewayConst::SSLCOMMERZ)->where("identifier",$token)->first();
        $message = ['error' => [__('Transaction Failed. Record didn\'t saved properly. Please try again')]];
        if(!$checkTempData) return ApiResponse::error($message);
        $checkTempData = $checkTempData->toArray();


        $creator_table = $checkTempData['data']->creator_table ?? null;
        $creator_id = $checkTempData['data']->creator_id ?? null;
        $creator_guard = $checkTempData['data']->creator_guard ?? null;

        $api_authenticated_guards = PaymentGatewayConst::apiAuthenticateGuard();
        if($creator_table != null && $creator_id != null && $creator_guard != null) {
            if(!array_key_exists($creator_guard,$api_authenticated_guards)) throw new Exception(__('Request user doesn\'t save properly. Please try again'));
            $creator = DB::table($creator_table)->where("id",$creator_id)->first();
            if(!$creator) throw new Exception(__("Request user doesn\'t save properly. Please try again"));
            $api_user_login_guard = $api_authenticated_guards[$creator_guard];
            Auth::guard($api_user_login_guard)->loginUsingId($creator->id);
        }
        if( $data['status'] != "VALID"){
            TemporaryData::destroy($checkTempData['id']);
            $message = ['error' => [__("Service Order Canceled")]];
            return ApiResponse::error($message);
        }
    }

    public function redirectBtnPay(Request $request, $gateway)
    {
        try{
            return HelpersPaymentGateway::init([])->handleBtnPay($gateway, $request->all());
        }catch(Exception $e) {
            $message = ['error' => [$e->getMessage()]];
            return ApiResponse::error($message);
        }
    }
    public function successGlobal(Request $request, $gateway){

        try{
            $token = HelpersPaymentGateway::getToken($request->all(),$gateway);
            $temp_data = TemporaryData::where("identifier",$token)->first();

            if(!$temp_data) {
                if(Transaction::where('callback_ref',$token)->exists()) {
                    $message = ['error' => [__('Transaction request sended successfully!')]];
                    return ApiResponse::error($message);
                }else {
                    $message = ['error' => [__('Transaction failed. Record didn\'t saved properly. Please try again')]];
                    return ApiResponse::error($message);
                }
            }

            $update_temp_data = json_decode(json_encode($temp_data->data),true);
            $update_temp_data['callback_data']  = $request->all();
            $temp_data->update([
                'data'  => $update_temp_data,
            ]);
            $temp_data = $temp_data->toArray();
            $instance = HelpersPaymentGateway::init($temp_data)->type(PaymentGatewayConst::TYPESERVICEORDER)->responseReceive($temp_data['type']);

            // return $instance;
        }catch(Exception $e) {
            $message = ['error' => [$e->getMessage()]];
            return ApiResponse::error($message);
        }
        $message = ['success' => [__('Successfully Service Order')]];
        return ApiResponse::onlysuccess($message);
    }
    public function cancelGlobal(Request $request,$gateway) {
        $token = HelpersPaymentGateway::getToken($request->all(),$gateway);
        $temp_data = TemporaryData::where("identifier",$token)->first();
        try{
            if($temp_data != null) {
                $temp_data->delete();
            }
        }catch(Exception $e) {
            // Handel error
        }
        $message = ['success' => [__('Service Order Canceled Successfully')]];
        return ApiResponse::error($message);
    }
    public function postSuccess(Request $request, $gateway)
    {

        try{
            $token = HelpersPaymentGateway::getToken($request->all(),$gateway);
            $temp_data = TemporaryData::where("identifier",$token)->first();
            if($temp_data && $temp_data->data->creator_guard != 'api') {
                Auth::guard($temp_data->data->creator_guard)->loginUsingId($temp_data->data->creator_id);
            }
        }catch(Exception $e) {
            $message = ['error' => [$e->getMessage()]];
            return ApiResponse::error($message);
        }

        return $this->successGlobal($request, $gateway);
    }
    public function postCancel(Request $request, $gateway)
    {
        try{
            $token = HelpersPaymentGateway::getToken($request->all(),$gateway);
            $temp_data = TemporaryData::where("identifier",$token)->first();
            if($temp_data && $temp_data->data->creator_guard != 'api') {
                Auth::guard($temp_data->data->creator_guard)->loginUsingId($temp_data->data->creator_id);
            }
        }catch(Exception $e) {
            $message = ['error' => [$e->getMessage()]];
            return ApiResponse::error($message);
        }

        return $this->cancelGlobal($request, $gateway);
    }



    public function paystackCallback(Request $request){
        $request_data = $request->all();
        $reference =  $request_data['reference'];
        $temp_data = TemporaryData::where("identifier",$reference)->first();
        if(!$temp_data){
            $message = ['error' => [__("Transaction Failed. The record didn't save properly. Please try again")]];
            return ApiResponse::error($message);
        }

        $secret_key = $temp_data->data->credentials->secret_key??"";
        $gateway = PaymentGateway::where('id',$temp_data->data->gateway)->first();

        $curl = curl_init();

        curl_setopt_array($curl, array(
            CURLOPT_URL => "https://api.paystack.co/transaction/verify/".$reference,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => "",
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => "GET",
            CURLOPT_HTTPHEADER => array(
            "Authorization: Bearer $secret_key",
            "Cache-Control: no-cache",
            ),
        ));

        $response = curl_exec($curl);
        curl_close($curl);
        $response   = json_decode($response,true);
        return $this->successPaystack($request,$response,$gateway);
    }

    public function successPaystack(Request $request,$response,$gateway){

        try{
            $token = HelpersPaymentGateway::getToken($request->all(),$gateway->alias);
            $temp_data = TemporaryData::where("identifier",$token)->first();
            if(!$temp_data) {
                if(Transaction::where('callback_ref',$token)->exists()) {
                    $message = ['error' => [__('Transaction request sended successfully!')]];
                    return ApiResponse::error($message);
                }else {
                    $message = ['error' => [__("Transaction Failed. The record didn't save properly. Please try again")]];
                    return ApiResponse::error($message);
                }
            }

            $update_temp_data = json_decode(json_encode($temp_data->data),true);
            $update_temp_data['callback_data']  = $response;
            $temp_data->update([
                'data'  => $update_temp_data,
            ]);
            $temp_data = $temp_data->toArray();
            $instance = HelpersPaymentGateway::init($temp_data)->type(PaymentGatewayConst::TYPESERVICEORDER)->responseReceive($temp_data['type']);
            // return $instance;
        }catch(Exception $e) {
            $message = ['error' => [$e->getMessage()]];
            return ApiResponse::error($message);
        }
        $message = ['success' => [__('Successfully Service Order')]];
        return ApiResponse::onlysuccess($message);
    }





    /**
     * Method function authorize payment submit
     * @param Illuminate\Http\Request $request
     */

    public function authorizePaymentSubmit(Request $request){

        $validator          = Validator::make($request->all(),[
            'identifier'    => 'required',
            'card_number'   => 'required',
            'date'          => 'required',
            'code'          => 'required'
        ]);

        if($validator->fails()){
            return ApiResponse::error($validator->errors()->all(),[],400);
        }
        $validated          = $validator->validate();

        $temp_data          = TemporaryData::where('identifier',$validated['identifier'])->first();
        if(!$temp_data){
            return ApiResponse::error([__('Sorry ! Data not found.')],[],400);
        }

        $request->merge([
            'token' => $validated['identifier']
        ]);

        $request_data = $request->all();


        $gateway_credentials          = $this->authorizeCredentials($temp_data);
        $basic_settings               = BasicSettings::first();

        $validated['card_number']     = str_replace(' ', '', $validated['card_number']);

        $convert_date   = explode('/', $validated['date']);
        $month          = $convert_date[1];
        $year           = $convert_date[0];

        $current_year   = substr(date('Y'), 0, 2);
        $full_year      = $current_year . $year;

        $validated['date'] = $full_year . '-' . $month;
        $merchantAuthentication = new AnetAPI\MerchantAuthenticationType();
        $merchantAuthentication->setName($gateway_credentials->app_login_id);
        $merchantAuthentication->setTransactionKey($gateway_credentials->transaction_key);
        $amount = $temp_data->data->amount->total_amount;


        // Set the transaction's refId
        $refId = 'ref' . time();

        // Create the payment data for a credit card
        $creditCard = new AnetAPI\CreditCardType();
        $creditCard->setCardNumber($validated['card_number']);
        $creditCard->setExpirationDate($validated['date']);
        $creditCard->setCardCode($validated['code']);


        // Add the payment data to a paymentType object
        $paymentOne = new AnetAPI\PaymentType();
        $paymentOne->setCreditCard($creditCard);

        $generate_invoice_number        = generate_random_string_number(10) . time();

        // Create order information
        $order = new AnetAPI\OrderType();
        $order->setInvoiceNumber($generate_invoice_number);
        $order->setDescription("Add Money");

        // Set the customer's Bill To address
        $customerAddress = new AnetAPI\CustomerAddressType();
        $customerAddress->setFirstName(auth()->user()->firstname ?? '');
        $customerAddress->setLastName(auth()->user()->lastname ?? '');
        $customerAddress->setCompany($basic_settings->site_name ?? '');
        $customerAddress->setAddress(auth()->user()->address->address ?? '');
        $customerAddress->setCity(auth()->user()->address->city ?? '');
        $customerAddress->setState(auth()->user()->address->state ?? '');
        $customerAddress->setZip(auth()->user()->address->zip ?? '');
        $customerAddress->setCountry(auth()->user()->address->country ?? '');

        $make_customer_id       = Auth::guard('api')->id() . $gateway_credentials->code;
        // Set the customer's identifying information
        $customerData = new AnetAPI\CustomerDataType();
        $customerData->setType("individual");
        $customerData->setId($make_customer_id);
        $customerData->setEmail(auth()->user()->email ?? '');

        // Add values for transaction settings
        $duplicateWindowSetting = new AnetAPI\SettingType();
        $duplicateWindowSetting->setSettingName("duplicateWindow");
        $duplicateWindowSetting->setSettingValue("60");

        // Create a TransactionRequestType object and add the previous objects to it
        $transactionRequestType = new AnetAPI\TransactionRequestType();
        $transactionRequestType->setTransactionType("authCaptureTransaction");
        $transactionRequestType->setAmount($amount);
        $transactionRequestType->setOrder($order);
        $transactionRequestType->setPayment($paymentOne);
        $transactionRequestType->setBillTo($customerAddress);
        $transactionRequestType->setCustomer($customerData);
        $transactionRequestType->addToTransactionSettings($duplicateWindowSetting);

        // Assemble the complete transaction request
        $request = new AnetAPI\CreateTransactionRequest();
        $request->setMerchantAuthentication($merchantAuthentication);
        $request->setRefId($refId);
        $request->setTransactionRequest($transactionRequestType);


        // Create the controller and get the response
        $controller = new AnetController\CreateTransactionController($request);

        if($gateway_credentials->mode == GlobalConst::ENV_SANDBOX){
            $environment = \net\authorize\api\constants\ANetEnvironment::SANDBOX;
        }else{
            $environment = \net\authorize\api\constants\ANetEnvironment::PRODUCTION;
        }
        $response   = $controller->executeWithApiResponse($environment);
        if ($response != null) {
            // Check to see if the API request was successfully received and acted upon
            if ($response->getMessages()->getResultCode() == "Ok") {
                // Since the API request was successful, look for a transaction response
                // and parse it to display the results of authorizing the card
                $tresponse = $response->getTransactionResponse();

                if ($tresponse != null && $tresponse->getMessages() != null) {

                    $request_data = new Request($request_data);
                    return $this->authorizeSuccess($request_data, PaymentGatewayConst::AUTHORIZE);
                }else {
                    return ApiResponse::error([__('Transaction Failed')],[],400);
                    if ($tresponse->getErrors() != null) {
                        return ApiResponse::error([__($tresponse->getErrors()[0]->getErrorText())],[],400);
                    }
                }
            }else {
                return ApiResponse::error([__('Transaction Failed')],[],400);

                $tresponse = $response->getTransactionResponse();

                if ($tresponse != null && $tresponse->getErrors() != null) {
                    return ApiResponse::error([__($tresponse->getErrors()[0]->getErrorText())],[],400);
                } else {
                    return ApiResponse::error([__($response->getMessages()->getMessage()[0]->getText())],[],400);
                }
            }
        }else {
            return ApiResponse::error([__('No response returned')],[],400);
        }
    }



    public function authorizeSuccess(Request $request, $gateway)
       {
           $requestData = $request->all();
           $token = $requestData['token'] ?? "";
           $checkTempData = TemporaryData::where("type", $gateway)->where("identifier", $token)->first();
           if (!$checkTempData){
            $message = ['error' => [__("Transaction failed. Record didn\'t saved properly. Please try again")]];
            return ApiResponse::error($message);
           }
        //    return 'no';
           $checkTempData = $checkTempData->toArray();
           try {
                HelpersPaymentGateway::init($checkTempData)->type(PaymentGatewayConst::TYPESERVICEORDER)->responseReceive(PaymentGatewayConst::AUTHORIZE);
           } catch (Exception $e) {
               $message = ['error' => [$e->getMessage()]];
               return ApiResponse::error($message);
           }
           $message = ['success' => ["Payment successful"]];
           return ApiResponse::onlySuccess($message);
       }






}
