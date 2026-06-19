<?php

namespace App\Http\Controllers\Api\V1;

use Exception;
use App\Models\User;
use App\Models\MyAddress;
use App\Models\UserWallet;
use App\Models\Transaction;
use Illuminate\Http\Request;
use App\Models\TemporaryData;
use App\Constants\GlobalConst;
use Illuminate\Support\Carbon;
use App\Models\UserNotification;
use App\Http\Helpers\Api\Helpers;
use App\Models\Admin\ScheduleTime;
use Illuminate\Support\Facades\DB;
use App\Models\Admin\BasicSettings;
use App\Http\Controllers\Controller;
use App\Models\Admin\PaymentGateway;
use Illuminate\Support\Facades\Auth;
use App\Constants\PaymentGatewayConst;
use App\Traits\PaymentGateway\Authorize;
use Illuminate\Support\Facades\Validator;
use App\Models\Admin\PickupdeleveryCharge;
use App\Models\Admin\PaymentGatewayCurrency;
use net\authorize\api\contract\v1 as AnetAPI;
use KingFlamez\Rave\Facades\Rave as Flutterwave;
use net\authorize\api\controller as AnetController;
use App\Http\Helpers\PaymentGateway as HelpersPaymentGateway;

class DeliveryOrderController extends Controller
{
    use Authorize;

    public function deliverySave(Request $request) {

        $validator = Validator::make($request->all(),
        [
            'name' => 'required',
            'name.*' => 'required',
            'brand_name.*' => 'nullable',
            'brand_name.*' => 'nullable',
            'size.*' => 'nullable',
            'size.*' => 'nullable',
            'price.*' => 'nullable',
            'price.*' => 'nullable',
            'quantity.*' => 'required',
            'quantity.*' => 'required',
            'shop.*' => 'nullable',
            'shop.*' => 'nullable',
            'shop_address.*' => 'nullable',
            'shop_address.*' => 'nullable',
            'details'  => 'nullable|string',

        ],
        [
            'name.*.required' => 'Name fields required',
            'brand_name.*.nullable' => 'Brand Name fields required',
            'size.*.nullable' => 'Size Name fields required',
            'price.*.nullable' => 'Price name fields required',
            'quantity.*.required' => 'Quantity fields required',
            'shop.*.nullable' => 'Shop fields required',
            'shop_address.*.nullable' => 'Shop Address fields required',

        ]
        );

        if($validator->fails()){
            $error = ['error' => [$validator->errors()->all()]];
            return Helpers::onlyValidation($error);
        }
        $validator = $validator->validate();
        $orders = [];
        foreach ($validator['name'] as $key => $value) {
            $item = [
                'name'     => $value,
                'brand_name' => $validator['brand_name'][$key],
                'size' => $validator['size'][$key],
                'price' => $validator['price'][$key],
                'quantity' => $validator['quantity'][$key],
                'shop' => $validator['shop'][$key],
                'shop_address' => $validator['shop_address'][$key],
            ];

            $orders[] = $item;
        }

        $detailsJson = [
            'details' => $validator['details'],
            'order'   => $orders,
        ];

        try {
            $temp_data = TemporaryData::create([
                'data' => $detailsJson,
                'type' => PaymentGatewayConst::DELIVERY,
                'identifier' => 'DO'.getTrxNum(),
            ]);

        } catch (Exception $e) {
            $error = ['error'=>[__('Something went wrong! Please try again')]];
            return Helpers::error($error);
        }

        $data =[
            'identifier'=>$temp_data->identifier,
            'order_info'=>$temp_data->data,
        ];

        $message = ['success'=>[__('Data Inserted Successful')]];
        return Helpers::success($message,$data);
    }




    public function deliveryPreview() {
        $validator = Validator::make(request()->all(),[
            'identifier'   => "required|string",
        ]);

        if($validator->fails()) {
            $error = ['error' => [$validator->errors()->all()]];
            return Helpers::onlyValidation($error);
        }

        $validated = $validator->validate();

        $delivery_info = TemporaryData::where('type',PaymentGatewayConst::DELIVERY)->where('identifier',$validated['identifier'])->first();

        if (!$delivery_info) {
            $error = ['error'=>[__('Something went wrong! Please try again')]];
            return Helpers::error($error);
        }

        // schedule date time
        $currentDate = Carbon::now();
        $schedule_date = BasicSettings::first();
        $dates = [];
        for ($i = 0; $i < $schedule_date->schedule_date; $i++) {
            $dates[] = $currentDate->format('d-m-Y');
            $currentDate->addDay();
        }

        $scheduleTime = ScheduleTime::get();
        // my address
        $address = MyAddress::where("user_id",auth()->user()->id)->get();
        $deliveryCharge = PickupdeleveryCharge::first();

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



        $data=[
            'fixed_charge'=>$deliveryCharge->delivery_fixed_charge,
            'percent_charge'=>$deliveryCharge->delivery_percent_charge,
            'delivery_info' => $delivery_info,
            'dates' => $dates,
            'scheduleTime' => $scheduleTime,
            'address' => $address,
            'gateways'=> $gateways,
            'paymentType'=> $paymentType
        ];

        $message = ['success'=>[__('Review Page data fetch Successful')]];
        return Helpers::success($message,$data);
    }



    public function myAddressSave(Request $request) {

        $validator = Validator::make($request->all(),[
            'address'      => "required|string|max:100",
            'landmark'     => "nullable|string|max:100",
            'mobile'       => "required|string|max:15",
            'address_type' => "required|string|max:10",
            'google_map'   => "nullable|string|max:255",
        ]);

        if($validator->fails()) {
            $error = ['error' => [$validator->errors()->all()]];
            return Helpers::onlyValidation($error);
        }

        $validated               = $validator->validate();
        $validated['user_id']    = Auth::user()->id;
        $validated['created_at'] = now();

        try{
             MyAddress::create($validated);
        }catch(Exception $e) {

            $error = ['error'=>[__('Something went wrong! Please try again')]];
            return Helpers::error($error);
        }

        $message =  ['success'=>[__('Address Added successfully')]];
        return Helpers::onlySuccess($message);
    }


    public function checkout(Request $request) {

        $validator = Validator::make($request->all(), [
            'schedule_time' => 'required|string',
            'schedule_date' => 'required|string',
            'address'       => 'required|string',
            'shortaddress'  => 'nullable|string',
            'fulladdress'   => 'nullable|string',
            'phone'         => 'nullable|string',
            'payment_type'  => 'required|string',
            'currency'      => 'required|string',
        ]);

        $validated = $validator->validate();


        $address = MyAddress::where('id',$validated['address'])->first();
        if (!$address) {
            $error = ['error'=>[__('Address Field Is required')]];
            return Helpers::error($error);
        }

        $order = [
            'name'             => auth()->user()->firstname,
            'address'           => $address->address,
            'landmark'         => $address->landmark,
            'address_type'     => $address->address_type,
            'phone'            => $address->mobile,
            'google_map'       => $address->google_map,
            'schedule_time'    => $validated['schedule_time'],
            'schedule_date'    => $validated['schedule_date'],
            'shortaddress'     => $validated['shortaddress'],
            'fulladdress'     => $validated['fulladdress'],
            'delivery_phone'  => $validated['phone'],
            'my_wallet'         => $request->payment_type == "online_payment" && $request->currency=="my_wallet"  ? true : false,
            'payment_type'     => $validated['payment_type'],
            'service_type'  => PaymentGatewayConst::DELIVERY,

        ];


        $delivery_info = TemporaryData::where('type',PaymentGatewayConst::DELIVERY)->where('identifier',$request->identifier)->first();

        if (!$delivery_info) {
            $error = ['error'=>[__('Something went wrong! Please try again')]];
            return Helpers::error($error);
        }

        $order_details = [];
        foreach ($delivery_info->data->order as $row) {
            $item = [
                'name'         => $row->name,
                'brand_name'   => $row->brand_name,
                'size'         => $row->size,
                'price'        => $row->price,
                'quantity'     => $row->quantity,
                'shop'         => $row->shop,
                'shop_address' => $row->shop_address,
            ];

            $order_details[] = $item;
        }

        $order['order_details'] = $order_details;
        $order['details'] =  $delivery_info->data->details;


        $identifier = $request->identifier;
        $deliveryOrderCharge = PickupdeleveryCharge::first();

        $totalBalance = getTempDeliveryPrice($identifier)+apiGetDeliveryTotalCharge($identifier);
        $percentCharge = apiGetTempDeliveryPercentCharge($identifier);
        $total_charge = $deliveryOrderCharge->delivery_fixed_charge+$percentCharge; // total charge for cash on Delivery

        if ($request->payment_type == "cash_on_delivery") {

            $user_notification_content = [
                'title'         => "Delivery Order",
                'message'       => "Your order request successfully Send",
                'image'         => files_asset_path('profile-default'),
            ];

            UserNotification::create([
                'type'      => "Delivery Order",
                'user_id'  =>  auth()->user()->id,
                'message'   => $user_notification_content,
            ]);

            try {
                $pickupCharge = PickupdeleveryCharge::first();
                Transaction::insertGetId([
                    'details'      => json_encode($order),
                    'user_id'      => Auth()->user()->id,
                    'trx_id'       => 'PO'.getTrxNum(),
                    'request_amount' =>getTempDeliveryPrice($identifier),
                    'fixed_charge' => $deliveryOrderCharge->delivery_fixed_charge,
                    'percent_charge' => getTempDeliveryPercentCharge($identifier),
                    'total_charge' => $total_charge,
                    'payable'      => $totalBalance,
                    'type'         => PaymentGatewayConst::TYPEDELIVERYORDER,
                    'attribute'    => PaymentGatewayConst::DELIVERY,
                    'status'       => PaymentGatewayConst::STATUSPENDING,
                    'created_at'   => now(),
                ]);


            } catch (Exception $e) {
                $error = ['error'=>[$e->getMessage()]];
                return Helpers::error($error);
            }

        }elseif($request->payment_type == "online_payment" && $request->currency=="my_wallet"){

            $user_wallet = UserWallet::where('user_id',auth()->user()->id)->first();
            if ($user_wallet->balance<$totalBalance) {
                $message = ['error'=>[__('Sorry, Insufficient Balance')]];
                return Helpers::onlyError($message);
            }
            $user_notification_content = [
                'title'         => "Delivery Order",
                'message'       => "Your order request successfully Send",
                'image'         => files_asset_path('profile-default'),
            ];

            UserNotification::create([
                'type'      => "Delivery Order",
                'user_id'  =>  auth()->user()->id,
                'message'   => $user_notification_content,
            ]);

            try {
                $pickupCharge = PickupdeleveryCharge::first();
                Transaction::insertGetId([
                    'details'      => json_encode($order),
                    'user_id'      => Auth()->user()->id,
                    'trx_id'       => 'DO'.getTrxNum(),
                    'request_amount' =>getTempDeliveryPrice($identifier),
                    'fixed_charge' => $deliveryOrderCharge->delivery_fixed_charge,
                    'percent_charge' => getTempDeliveryPercentCharge(),
                    'total_charge' => $total_charge,
                    'payable'      => $totalBalance,
                    'type'         => PaymentGatewayConst::TYPEDELIVERYORDER,
                    'attribute'    => PaymentGatewayConst::DELIVERY,
                    'status'       => PaymentGatewayConst::STATUSPENDING,
                    'created_at'   => now(),
                ]);

                $user_wallet->balance -= $totalBalance;
                $user_wallet->save();

            } catch (Exception $e) {
                $error = ['error'=>[__("Something is Wrong")]];
                return Helpers::error($error);
            }

        }


        elseif ($request->payment_type == "online_payment") {

            $validator = Validator::make($request->all(), [
                'currency'  => "required|exists:payment_gateway_currencies,alias",
            ]);
            if($validator->fails()){
                $error =  ['error'=>$validator->errors()->all()];
                return Helpers::validation($error);
            }
            $user = auth()->user();

            $request->merge([
                'amount'=>getTempDeliveryPrice($identifier),
                'fixed_charge'=> $deliveryOrderCharge->delivery_fixed_charge,
                'percent_charge'=> $percentCharge,
                'order'=> $order,
            ]);

            $alias = $request->currency;
            $amount = $deliveryOrderCharge->delivery_fixed_charge;
            $payment_gateways_currencies = PaymentGatewayCurrency::where('alias',$alias)->whereHas('gateway', function ($gateway) {
                $gateway->where('slug', PaymentGatewayConst::add_money_slug());
                $gateway->where('status', 1);
                 })->first();
            if( !$payment_gateways_currencies){
            $error = ['error'=>[__('Gateway Information is not available. Please provide payment gateway currency alias')]];
            return Helpers::error($error);
            }

            if($amount < ($payment_gateways_currencies->min_limit/$payment_gateways_currencies->rate) || $amount > ($payment_gateways_currencies->max_limit/$payment_gateways_currencies->rate)) {
                $error = ['error'=>[__("Please follow the transaction limit")]];
                return Helpers::error($error);
            }



            try{
                $instance = HelpersPaymentGateway::init($request->all())->gateway()->api()->get();

                $trx = $instance['response']['id']??$instance['response']['trx']??$instance['response']['reference_id']??$instance['response']['order_id']?? $instance['response']['temp_identifier']??$instance['response'] ?? '';
                $temData = TemporaryData::where('identifier',$trx)->first();
                if(!$temData){
                    $error = ['error'=>["Invalid Request"]];
                    return Helpers::error($error);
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

                        $delivery_info->delete();
                        $message =  ['success'=>[__('Delivery Order Insert Successfully')]];
                        return Helpers::success($message,$data);
                    }elseif($temData->type == PaymentGatewayConst::PAYPAL) {
                        $data =[
                            'gateway_type' => $payment_gateway->type,
                            'gateway_currency_name' => $payment_gateway_currency->name,
                            'alias' => $payment_gateway_currency->alias,
                            'identify' => $temData->type,
                            'url' => @$temData->data->response->links,
                            'method' => "get",
                        ];
                        $delivery_info->delete();
                        $message =  ['success'=>[__('Delivery Order Insert Successfully')]];
                        return Helpers::success($message,$data);
                    }elseif($temData->type == PaymentGatewayConst::FLUTTER_WAVE) {
                        $data =[
                            'gateway_type' => $payment_gateway->type,
                            'gateway_currency_name' => $payment_gateway_currency->name,
                            'alias' => $payment_gateway_currency->alias,
                            'identify' => $temData->type,
                            'url' => @$temData->data->response->link,
                            'method' => "get",
                        ];
                        $delivery_info->delete();
                        $message =  ['success'=>[__('Delivery Order Insert Successfully')]];
                        return Helpers::success($message,$data);
                    }elseif($temData->type == PaymentGatewayConst::SSLCOMMERZ) {

                        $data =[
                            'gateway_type' => $payment_gateway->type,
                            'gateway_currency_name' => $payment_gateway_currency->name,
                            'alias' => $payment_gateway_currency->alias,
                            'identify' => $temData->type,
                            'url' => $instance['response']['link'],
                            'method' => "get",
                        ];
                        $delivery_info->delete();
                        $message =  ['success'=>['Delivery Order Insert Successfully']];
                        return Helpers::success($message,$data);
                    }else if($temData->type == PaymentGatewayConst::RAZORPAY){

                        $data =[
                            'gateway_type'          => $payment_gateway->type,
                            'gateway_currency_name' => $payment_gateway_currency->name,
                            'alias'                 => $payment_gateway_currency->alias,
                            'identify'              => $temData->type,
                            'url'                   => $instance['response']['redirect_url'],
                            'method'                => "get",
                        ];
                        $message =  ['success'=>[__('Delivery Order Insert Successfully')]];
                        return Helpers::success($message,$data);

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
                        $message =  ['success'=>[__('Delivery Order Insert Successfully')]];
                        return Helpers::success($message, $data);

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
                        $message =  ['success'=>[__('Delivery Order Insert Successfully')]];
                        return Helpers::success($message, $data);
                    }


                }
            }catch(Exception $e) {
                return back()->with(['error' => [$e->getMessage()]]);
            }
            return $instance;
        }

        $delivery_info->delete();
        $message = ['success'=>[(__('Order Place Successfully'))]];
        return Helpers::onlySuccess($message);

    }

    public function stripePaymentSuccess($trx){
        $token = $trx;
        $checkTempData = TemporaryData::where("type",PaymentGatewayConst::STRIPE)->where("identifier",$token)->first();
        $message = ['error' => [__('Transaction failed. Record didn\'t saved properly. Please try again')]];

        if(!$checkTempData) return Helpers::error($message);
        $checkTempData = $checkTempData->toArray();

        try{
            HelpersPaymentGateway::init($checkTempData)->type(PaymentGatewayConst::TYPEDELIVERYORDER)->responseReceive('stripe');
        }catch(Exception $e) {
            $message = ['error' => [__("Something went wrong! Please try again")]];
            return Helpers::error($message);
        }
        $message = ['success' => [__("Payment Successful, Please Go Back Your App")]];
        return Helpers::onlysuccess($message);
    }

    public function stripePaymentCancel(Request $request, $gateway)
    {
        $message = ['error' => ["Something is Wrong"]];
        return Helpers::error($message);
    }


    //paypal success
    public function paypalPaymentSuccess(Request $request, $gateway){
        $requestData = $request->all();
        $token = $requestData['token'] ?? "";
        $checkTempData = TemporaryData::where("type",$gateway)->where("identifier",$token)->first();
        if(!$checkTempData) return redirect()->route('delivery')->with(['error' => ['Transaction Failed. Record didn\'t saved properly. Please try again.']]);
        $checkTempData = $checkTempData->toArray();
        try{
            HelpersPaymentGateway::init($checkTempData)->type(PaymentGatewayConst::TYPEDELIVERYORDER)->responseReceive('paypal');
        }catch(Exception $e) {
            $message = ['error' => [__("Something went wrong! Please try again")]];
            return Helpers::error($message);
        }
        $message = ['success' => [__("Payment Successful, Please Go Back Your App")]];
        return Helpers::onlysuccess($message);

    }

    public function paypalPaymentCancel(Request $request, $gateway)
    {
        $message = ['error' => ["Something is Wrong"]];
        return Helpers::error($message);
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
               $message = ['error' => ['Transaction Failed. Record didn\'t saved properly. Please try again.']];
               if(!$checkTempData) return Helpers::error($message);
               $checkTempData = $checkTempData->toArray();
               try{
                HelpersPaymentGateway::init($checkTempData)->type(PaymentGatewayConst::TYPEDELIVERYORDER)->responseReceive('flutterWave');
               }catch(Exception $e) {
                    $message = ['error' => [$e->getMessage()]];
                    Helpers::error($message);
               }
                $message = ['success' => ["Payment Successful, Please Go Back Your App"]];
                return Helpers::onlysuccess($message);
           }
           elseif ($status ==  'cancelled'){
                $message = ['error' => ['Payment Cancelled']];
                Helpers::error($message);
           }
           else{
                $message = ['error' => ['Payment Failed']];
                Helpers::error($message);
           }
       }


     //sslcommerz success
     public function sslcommerzPaymentSuccess(Request $request){

        $data = $request->all();
        $token = $data['tran_id'];
        $checkTempData = TemporaryData::where("type",PaymentGatewayConst::SSLCOMMERZ)->where("identifier",$token)->first();
        $message = ['error' => [__('Transaction Failed. Record didn\'t saved properly. Please try again')]];
        if(!$checkTempData) return Helpers::error($message);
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
            $message = ['error' => [__("Delivery Order Failed")]];
            return Helpers::error($message);
        }
        try{
            HelpersPaymentGateway::init($checkTempData)->type(PaymentGatewayConst::TYPEDELIVERYORDER)->responseReceive('sslcommerz');
        }catch(Exception $e) {
            $message = ['error' => [__("Something Is Wrong...")]];
            return Helpers::error($message);
        }
        $message = ['success' => [__("Payment Successful, Please Go Back Your App")]];
        return Helpers::onlysuccess($message);
    }

     //sslCommerz fails
     public function sslcommerzPaymentFails(Request $request){
        $data = $request->all();

        $token = $data['tran_id'];
        $checkTempData = TemporaryData::where("type",PaymentGatewayConst::SSLCOMMERZ)->where("identifier",$token)->first();
        $message = ['error' => [__('Transaction Failed. Record didn\'t saved properly. Please try again')]];
        if(!$checkTempData) return Helpers::error($message);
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
        if( $data['status'] == "FAILED"){
            TemporaryData::destroy($checkTempData['id']);
            $message = ['error' => [__("Delivery Order Failed")]];
            return Helpers::error($message);
        }

    }


    //sslCommerz canceled
    public function sslcommerzPaymentCancel(Request $request){
        $data = $request->all();
        $token = $data['tran_id'];
        $checkTempData = TemporaryData::where("type",PaymentGatewayConst::SSLCOMMERZ)->where("identifier",$token)->first();
        $message = ['error' => [__('Transaction Failed. Record didn\'t saved properly. Please try again')]];
        if(!$checkTempData) return Helpers::error($message);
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
            $message = ['error' => [__("Delivery Order Canceled")]];
            return Helpers::error($message);
        }
    }


    public function redirectBtnPay(Request $request, $gateway)
    {
        try{
            return HelpersPaymentGateway::init([])->handleBtnPay($gateway, $request->all());
        }catch(Exception $e) {
            $message = ['error' => [$e->getMessage()]];
            return Helpers::error($message);
        }
    }
    public function successGlobal(Request $request, $gateway){

        try{
            $token = HelpersPaymentGateway::getToken($request->all(),$gateway);
            $temp_data = TemporaryData::where("identifier",$token)->first();

            if(!$temp_data) {
                if(Transaction::where('callback_ref',$token)->exists()) {
                    $message = ['error' => [__('Transaction request sended successfully!')]];
                    return Helpers::error($message);
                }else {
                    $message = ['error' => [__('Transaction failed. Record didn\'t saved properly. Please try again')]];
                    return Helpers::error($message);
                }
            }

            $update_temp_data = json_decode(json_encode($temp_data->data),true);
            $update_temp_data['callback_data']  = $request->all();
            $temp_data->update([
                'data'  => $update_temp_data,
            ]);
            $temp_data = $temp_data->toArray();
            $instance = HelpersPaymentGateway::init($temp_data)->type(PaymentGatewayConst::TYPEDELIVERYORDER)->responseReceive($temp_data['type']);

            // return $instance;
        }catch(Exception $e) {
            $message = ['error' => [$e->getMessage()]];
            return Helpers::error($message);
        }
        $message = ['success' => [__('Successfully Delivery Order')]];
        return Helpers::onlysuccess($message);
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
        $message = ['success' => [__('Delivery Order Canceled Successfully')]];
        return Helpers::error($message);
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
            return Helpers::error($message);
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
            return Helpers::error($message);
        }

        return $this->cancelGlobal($request, $gateway);
    }




    public function paystackCallback(Request $request){
        $request_data = $request->all();
        $reference =  $request_data['reference'];
        $temp_data = TemporaryData::where("identifier",$reference)->first();
        if(!$temp_data){
            $message = ['error' => [__("Transaction Failed. The record didn't save properly. Please try again")]];
            return Helpers::error($message);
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
                    return Helpers::error($message);
                }else {
                    $message = ['error' => [__("Transaction Failed. The record didn't save properly. Please try again")]];
                    return Helpers::error($message);
                }
            }

            $update_temp_data = json_decode(json_encode($temp_data->data),true);
            $update_temp_data['callback_data']  = $response;
            $temp_data->update([
                'data'  => $update_temp_data,
            ]);
            $temp_data = $temp_data->toArray();
            $instance = HelpersPaymentGateway::init($temp_data)->type(PaymentGatewayConst::TYPEDELIVERYORDER)->responseReceive($temp_data['type']);
            // return $instance;
        }catch(Exception $e) {
            $message = ['error' => [$e->getMessage()]];
            return Helpers::error($message);
        }
        $message = ['success' => [__('Successfully Delivery Order')]];
        return Helpers::onlysuccess($message);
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
            return Helpers::error($validator->errors()->all(),[],400);
        }
        $validated          = $validator->validate();

        $temp_data          = TemporaryData::where('identifier',$validated['identifier'])->first();
        if(!$temp_data){
            return Helpers::error([__('Sorry ! Data not found.')],[],400);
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
                $tresponse = $response->getTransactionResponse();

                if ($tresponse != null && $tresponse->getMessages() != null) {

                    $request_data = new Request($request_data);
                    return $this->authorizeSuccess($request_data, PaymentGatewayConst::AUTHORIZE);
                }else {
                    return Helpers::error([__('Transaction Failed')],[],400);
                    if ($tresponse->getErrors() != null) {
                        return Helpers::error([__($tresponse->getErrors()[0]->getErrorText())],[],400);
                    }
                }
            }else {
                return Helpers::error([__('Transaction Failed')],[],400);

                $tresponse = $response->getTransactionResponse();

                if ($tresponse != null && $tresponse->getErrors() != null) {
                    return Helpers::error([__($tresponse->getErrors()[0]->getErrorText())],[],400);
                } else {
                    return Helpers::error([__($response->getMessages()->getMessage()[0]->getText())],[],400);
                }
            }
        }else {
            return Helpers::error([__('No response returned')],[],400);
        }
    }



    public function authorizeSuccess(Request $request, $gateway)
       {
           $requestData = $request->all();
           $token = $requestData['token'] ?? "";
           $checkTempData = TemporaryData::where("type", $gateway)->where("identifier", $token)->first();
           if (!$checkTempData){
            $message = ['error' => [__("Transaction failed. Record didn\'t saved properly. Please try again")]];
            return Helpers::error($message);
           }
        //    return 'no';
           $checkTempData = $checkTempData->toArray();
           try {
                HelpersPaymentGateway::init($checkTempData)->type(PaymentGatewayConst::TYPEDELIVERYORDER)->responseReceive(PaymentGatewayConst::AUTHORIZE);
           } catch (Exception $e) {
               $message = ['error' => [$e->getMessage()]];
               return Helpers::error($message);
           }
           $message = ['success' => ["Payment successful"]];
           return Helpers::onlySuccess($message);
       }






}
