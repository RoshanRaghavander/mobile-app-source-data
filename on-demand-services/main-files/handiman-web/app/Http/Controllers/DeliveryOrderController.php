<?php

namespace App\Http\Controllers;

use Exception;
use App\Models\MyAddress;
use App\Models\UserWallet;
use App\Models\Transaction;
use Illuminate\Http\Request;
use App\Models\TemporaryData;
use App\Constants\GlobalConst;
use App\Models\UserNotification;
use App\Models\Admin\ScheduleTime;
use App\Models\Admin\BasicSettings;
use App\Http\Helpers\PaymentGateway;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\RedirectResponse;
use App\Constants\PaymentGatewayConst;
use Illuminate\Support\Facades\Session;
use App\Traits\PaymentGateway\Authorize;
use Illuminate\Support\Facades\Validator;
use App\Models\Admin\PickupdeleveryCharge;
use App\Models\Admin\PaymentGatewayCurrency;
use net\authorize\api\contract\v1 as AnetAPI;
use KingFlamez\Rave\Facades\Rave as Flutterwave;
use net\authorize\api\controller as AnetController;
use App\Models\Admin\PaymentGateway as PaymentGatewayModel;
use App\Http\Helpers\PaymentGateway as PaymentGatewayHelper;

class DeliveryOrderController extends Controller
{
    use Authorize;

    public function delivery() {
        $page_title = __("Delivery");
        return view('frontend.pages.delivery.delivery',compact("page_title"));
    }


    public function deliverySave(Request $request) {
        $temporaryData = TemporaryData::where('identifier',auth()->user()->id)->first();
        if ($temporaryData) {
            return redirect()->route('delivery.checkout');
        }

        $validator = Validator::make($request->all(), [
            'name.*'         => 'required|string|max:255',
            'brand_name.*'   => 'nullable',
            'size.*'         => 'nullable|string',
            'price.*'        => 'nullable|numeric',
            'quantity.*'     => 'nullable|numeric',
            'shop.*'         => 'nullable|string',
            'shop_address.*' => 'nullable|string',
            'details'        => 'nullable|string',
        ])->validate();

        $orders = [];
        foreach ($validator['name'] as $key => $value) {
            $item = [
                'name'         => $value,
                'brand_name'   => $validator['brand_name'][$key],
                'size'         => $validator['size'][$key],
                'price'        => $validator['price'][$key],
                'quantity'     => $validator['quantity'][$key],
                'shop'         => $validator['shop'][$key],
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

            Session::put('delivery_identifier',$temp_data->identifier);
        } catch (Exception $e) {
            return back()->with(['error' => [__('Something went wrong! Please try again')]]);
        }
        return redirect()->route('delivery.checkout');
    }


    public function checkout() {
        $subtotal = getTempDeliveryPrice();
        $totalCharge = getDeliveryTotalCharge();

        $delivery_identifier= Session::get('delivery_identifier');
        $myAddress = MyAddress::where('user_id',auth()->user()->id)->latest()->get();
        $data = TemporaryData::where('type',PaymentGatewayConst::DELIVERY)->where('identifier',$delivery_identifier)->first();
        $pickupCharge = PickupdeleveryCharge::first();
        $scheduleTime = ScheduleTime::get();

        $payment_gateways_currencies = PaymentGatewayCurrency::whereHas('gateway', function ($gateway) {
            $gateway->where('slug', PaymentGatewayConst::add_money_slug());
            $gateway->where('status', 1);
        })->get();

        return view('frontend.pages.delivery.delivery-checkout', compact(
            'myAddress',
            'data',
            'pickupCharge',
            'payment_gateways_currencies',
            'subtotal',
            'scheduleTime',
            'totalCharge',
        ));
    }

    public function deliveryOrderSubmit(Request $request) {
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
            return back()->with(['error' => [__('Select my address')]]);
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
            'payment_type'     => $validated['payment_type'],
            'my_wallet'         => $request->payment_type == "online_payment" && $request->currency=="my_wallet"  ? true : false,
            'service_type'  => PaymentGatewayConst::DELIVERY,

        ];

        $delivery_identifier= Session::get('delivery_identifier');
        $temp_data = TemporaryData::where('identifier', $delivery_identifier)->first();

        if (!$temp_data) {
            return back()->with(['error' => ['Temporary data not found']]);
        }

        $order_details = [];
        foreach ($temp_data->data->order as $row) {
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
        $order['details'] =  $temp_data->data->details;

        $deliveryOrderCharge = PickupdeleveryCharge::first();
        $totalBalance = getTempDeliveryPrice()+getDeliveryTotalCharge();

        if ($request->payment_type == "cash_on_delivery") {

            $user_notification_content = [
                'title'         => "Delivery Order",
                'message'       => __("Your order request successfully Send"),
                'image'         => files_asset_path('profile-default'),
            ];

            UserNotification::create([
                'type'      => "Delivery Order",
                'user_id'  =>  auth()->user()->id,
                'message'   => $user_notification_content,
            ]);

            try {

                Transaction::insertGetId([
                    'details'      => json_encode($order),
                    'user_id'      => auth()->user()->id,
                    'trx_id'       => 'DO'.getTrxNum(),
                    'request_amount'=>getTempDeliveryPrice(),
                    'fixed_charge' => $deliveryOrderCharge->delivery_fixed_charge,
                    'percent_charge' => getTempDeliveryPercentCharge(),
                    'total_charge' => getDeliveryTotalCharge(),
                    'payable'      => $totalBalance,
                    'type'         => PaymentGatewayConst::TYPEDELIVERYORDER,
                    'attribute'    => PaymentGatewayConst::DELIVERY,
                    'status'       => PaymentGatewayConst::STATUSPENDING,
                    'created_at'   => now(),
                ]);


            } catch (Exception $e) {
                return back()->with(['error' => [__('Something went wrong! Please try again')]]);
            }

        }elseif($request->payment_type == "online_payment" && $request->currency=="my_wallet"){
            $user_notification_content = [
                'title'         => "Delivery Order",
                'message'       => __("Your order request successfully Send"),
                'image'         => files_asset_path('profile-default'),
            ];
            $user_wallet = UserWallet::where('user_id',auth()->user()->id)->first();
            if ($user_wallet->balance<$totalBalance) {
                return back()->with(['error' => [__('Sorry, Insufficient Balance')]]);
            }

            UserNotification::create([
                'type'      => "Delivery Order",
                'user_id'  =>  auth()->user()->id,
                'message'   => $user_notification_content,
            ]);

            try {

                Transaction::insertGetId([
                    'details'      => json_encode($order),
                    'user_id'      => auth()->user()->id,
                    'trx_id'       => 'DO'.getTrxNum(),
                    'request_amount'=>getTempDeliveryPrice(),
                    'fixed_charge' => $deliveryOrderCharge->delivery_fixed_charge,
                    'percent_charge' => getTempDeliveryPercentCharge(),
                    'total_charge' => getDeliveryTotalCharge(),
                    'payable'      => $totalBalance,
                    'type'         => PaymentGatewayConst::TYPEDELIVERYORDER,
                    'attribute'    => PaymentGatewayConst::DELIVERY,
                    'status'       => PaymentGatewayConst::STATUSPENDING,
                    'created_at'   => now(),
                ]);


                $user_wallet->balance -= $totalBalance;
                $user_wallet->save();

            } catch (Exception $e) {
                return back()->with(['error' => [__('Something went wrong! Please try again')]]);
            }


        }

        elseif ($request->payment_type == "online_payment") {
            // $temp_data->delete();
            $request->merge([
                'amount'=>getTempDeliveryPrice(),
                'fixed_charge'=> $deliveryOrderCharge->delivery_fixed_charge,
                'percent_charge'=> getTempDeliveryPercentCharge(),
                'order'=> $order,
            ]);

            try{
                $instance = PaymentGateway::init($request->all())->gateway()->render();
            }catch(Exception $e) {
                return back()->with(['error' => [$e->getMessage()]]);
            }
            return $instance;


        }
        TemporaryData::where("identifier",$delivery_identifier)->delete();

        return redirect()->route("delivery")->with(['success' => [__('Order Place Successfully')]]);

    }

    public function stripePaymentSuccess($trx){
        $token = $trx;
        $checkTempData = TemporaryData::where("type",PaymentGatewayConst::STRIPE)->where("identifier",$token)->first();
        if(!$checkTempData) return redirect()->route('pickup')->with(['error' => [__('Transaction Failed. Record didn\'t saved properly. Please try again')]]);
        $checkTempData = $checkTempData->toArray();

        try{
            PaymentGateway::init($checkTempData)->type(PaymentGatewayConst::TYPEDELIVERYORDER)->responseReceive('stripe');
        }catch(Exception $e) {
            return back()->with(['error' => [__("Something Is Wrong...")]]);
        }
        return redirect()->route("delivery")->with(['success' => [__('Order Place Successfully')]]);

    }


    //paypal success
    public function paypalPaymentSuccess(Request $request, $gateway){
        $requestData = $request->all();
        $token = $requestData['token'] ?? "";
        $checkTempData = TemporaryData::where("type",$gateway)->where("identifier",$token)->first();
        if(!$checkTempData) return redirect()->route('delivery')->with(['error' => ['Transaction Failed. Record didn\'t saved properly. Please try again.']]);
        $checkTempData = $checkTempData->toArray();
        try{
            PaymentGateway::init($checkTempData)->type(PaymentGatewayConst::TYPEDELIVERYORDER)->responseReceive('paypal');
        }catch(Exception $e) {
            return back()->with(['error' => ["Something Is Wrong..."]]);
        }
        return redirect()->route("delivery")->with(['success' => [__('Order Place Successfully')]]);

    }

    // Payment Cancel
    public function paypalPaymentCancel()
    {
        return redirect()->back()->with(['error' => ['Cancel']]);
    }


    // flutterwave success

    public function flutterWavePaymentSuccess()
    {
        $status = request()->status;
        //if payment is successful
        if ($status ==  'successful') {
            $transactionID = Flutterwave::getTransactionIDFromCallback();
            $data = Flutterwave::verifyTransaction($transactionID);
            $requestData = request()->tx_ref;
            $token = $requestData;
            $checkTempData = TemporaryData::where("type",'flutterwave')->where("identifier",$token)->first();
            if(!$checkTempData) return redirect()->route('delivery')->with(['error' => ['Transaction Failed. Record didn\'t saved properly. Please try again.']]);
            $checkTempData = $checkTempData->toArray();
            try{
                PaymentGateway::init($checkTempData)->type(PaymentGatewayConst::TYPEDELIVERYORDER)->responseReceive('flutterWave');
            }catch(Exception $e) {
                return back()->with(['error' => [$e->getMessage()]]);
            }
            return redirect()->route("delivery")->with(['success' => ['Successfully added money']]);

        }
        elseif ($status ==  'cancelled'){
            return redirect()->route('delivery')->with(['error' => ['Add money cancelled']]);
        }
        else{
            return redirect()->route('delivery')->with(['error' => ['Transaction failed']]);
        }
    }


    //sslcommerz success
    public function sslcommerzPaymentSuccess(Request $request){
        $data = $request->all();
        $token = $data['tran_id'];
        $checkTempData = TemporaryData::where("type",PaymentGatewayConst::SSLCOMMERZ)->where("identifier",$token)->first();
        if(!$checkTempData) return redirect()->route('service')->with(['error' => ['Transaction Failed. Record didn\'t saved properly. Please try again.']]);
        $checkTempData = $checkTempData->toArray();
        $creator_id = $checkTempData['data']->creator_id ?? null;
        $creator_guard = $checkTempData['data']->creator_guard ?? null;

        $user = Auth::guard($creator_guard)->loginUsingId($creator_id);
        if( $data['status'] != "VALID"){
            return redirect()->route("service")->with(['error' => ['Service Order Failed']]);
        }
        try{
            PaymentGateway::init($checkTempData)->type(PaymentGatewayConst::TYPESERVICEORDER)->responseReceive('sslcommerz');
        }catch(Exception $e) {
            return back()->with(['error' => ["Something Is Wrong..."]]);
        }
        return redirect()->route("service")->with(['success' => ['Successfully Service Order']]);
    }


    public function sslcommerzPaymentFail(Request $request){
        $data = $request->all();
        $token = $data['tran_id'];
        $checkTempData = TemporaryData::where("type",PaymentGatewayConst::SSLCOMMERZ)->where("identifier",$token)->first();
        if(!$checkTempData) return redirect()->route('index')->with(['error' => ['Transaction Failed. Record didn\'t saved properly. Please try again.']]);
        $checkTempData = $checkTempData->toArray();
        $creator_id = $checkTempData['data']->creator_id ?? null;
        $creator_guard = $checkTempData['data']->creator_guard ?? null;
        $user = Auth::guard($creator_guard)->loginUsingId($creator_id);
        if( $data['status'] == "FAILED"){
            TemporaryData::destroy($checkTempData['id']);
            return redirect()->route("index")->with(['error' => [__('Order Failed')]]);
        }

    }
    //sslCommerz canceled
    public function sslcommerzPaymentCancel(Request $request){
        $data = $request->all();
        $token = $data['tran_id'];
        $checkTempData = TemporaryData::where("type",PaymentGatewayConst::SSLCOMMERZ)->where("identifier",$token)->first();
        if(!$checkTempData) return redirect()->route('index')->with(['error' => ['Transaction Failed. Record didn\'t saved properly. Please try again.']]);
        $checkTempData = $checkTempData->toArray();
        $creator_id = $checkTempData['data']->creator_id ?? null;
        $creator_guard = $checkTempData['data']->creator_guard ?? null;
        $user = Auth::guard($creator_guard)->loginUsingId($creator_id);
        if( $data['status'] != "VALID"){
            TemporaryData::destroy($checkTempData['id']);
            return redirect()->route("index")->with(['error' => [__('Order Canceled')]]);
        }

    }


    public function redirectBtnPay(Request $request, $gateway)
    {

        try{
            return PaymentGateway::init([])->handleBtnPay($gateway, $request->all());
        }catch(Exception $e) {
            return redirect()->route('index')->with(['error' => [$e->getMessage()]]);
        }
    }

    public function successGlobal(Request $request, $gateway){
        try{
            $token = PaymentGateway::getToken($request->all(),$gateway);
            $temp_data = TemporaryData::where("identifier",$token)->first();
            if(Transaction::where('callback_ref', $token)->exists()) {
                if(!$temp_data) return redirect()->route('index')->with(['success' => [__('Transaction request sended successfully!')]]);
            }else {
                if(!$temp_data) return redirect()->route('index')->with(['error' => [__('Transaction failed. Record didn\'t saved properly. Please try again')]]);
            }


            $update_temp_data = json_decode(json_encode($temp_data->data),true);
            $update_temp_data['callback_data']  = $request->all();
            $temp_data->update([
                'data'  => $update_temp_data,
            ]);
            $temp_data = $temp_data->toArray();
            $instance = PaymentGateway::init($temp_data)->type(PaymentGatewayConst::TYPEDELIVERYORDER)->responseReceive($temp_data['type']);
            if($instance instanceof RedirectResponse) return $instance;
        }catch(Exception $e) {
            return back()->with(['error' => [$e->getMessage()]]);
        }
        return redirect()->route("index")->with(['success' => [__('Delivery Service Order')]]);
    }

    public function cancelGlobal(Request $request, $gateway) {
        $token = PaymentGateway::getToken($request->all(),$gateway);
        if($temp_data = TemporaryData::where("identifier",$token)->first()) {
            $temp_data->delete();
        }
        return redirect()->route('index');
    }

    public function postSuccess(Request $request, $gateway)
    {

        try{
            $token = PaymentGateway::getToken($request->all(),$gateway);
            $temp_data = TemporaryData::where("identifier",$token)->first();
            Auth::guard($temp_data->data->creator_guard)->loginUsingId($temp_data->data->creator_id);
        }catch(Exception $e) {
            return redirect()->route('index');
        }
        return $this->successGlobal($request, $gateway);
    }
    public function postCancel(Request $request, $gateway)
    {
        try{
            $token = PaymentGateway::getToken($request->all(),$gateway);
            $temp_data = TemporaryData::where("identifier",$token)->first();
            Auth::guard($temp_data->data->creator_guard)->loginUsingId($temp_data->data->creator_id);
        }catch(Exception $e) {
            return redirect()->route('index');
        }
        return $this->cancelGlobal($request, $gateway);
    }


    public function callback(Request $request,$gateway){
        $callback_token = $request->get('token');
        $callback_data = $request->all();
        try{
            PaymentGateway::init([])->type(PaymentGatewayConst::TYPEDELIVERYORDER)->handleCallback($callback_token,$callback_data,$gateway);
        }catch(Exception $e) {
            // handle Error
            logger($e);
        }
    }





    public function paystackCallback(Request $request){

        $request_data = $request->all();

        $reference =  $request_data['reference'];
        $temp_data = TemporaryData::where("identifier",$reference)->first();
        if(!$temp_data) return redirect()->route('index')->with(['error' => [__('Transaction failed. Record didn\'t saved properly. Please try again.')]]);

        $secret_key = $temp_data->data->credentials->secret_key??"";
        $gateway = PaymentGatewayModel::where('id',$temp_data->data->gateway)->first();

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
            $token =  PaymentGatewayHelper::getToken($request->all(),$gateway->alias);
            $temp_data = TemporaryData::where("identifier",$token)->first();

            if (!$temp_data) return redirect()->route('campaign')->with(['error' => [__("Transaction Failed. Record didn't saved properly. Please try again.")]]);
            $update_temp_data = json_decode(json_encode($temp_data->data),true);
            $update_temp_data['callback_data']  = $response;
            $temp_data->update([
                'data'  => $update_temp_data,
            ]);
            $temp_data = $temp_data->toArray();
            $creator_id = $temp_data['data']->creator_id ?? null;

            $creator_guard = $temp_data['data']->creator_guard ?? null;
            // $user = Auth::guard($creator_guard)->loginUsingId($creator_id);

            $instance = PaymentGatewayHelper::init($temp_data)->type(PaymentGatewayConst::TYPEDELIVERYORDER)->responseReceive('paystack');
            if($instance instanceof RedirectResponse) return $instance;
        }catch(Exception $e) {
            return back()->with(['error' => [$e->getMessage()]]);
        }
        return redirect()->route('index')->with(['success' => [__('Transaction Successful')]]);
    }






      /**
     * Method for view authorize card view page
     * @param Illuminate\Http\Request $request,$identifier
     */
    public function authorizeCardInfo(Request $request,$identifier){
        $page_title         = __("Authorize card Information");
        $temp_data          = TemporaryData::where('identifier',$identifier)->first();

        return view('payment-gateway.delivery-order.authorize',compact(
            'page_title',
            'temp_data'
        ));
    }

    /**
     * Method function authorize payment submit
     * @param Illuminate\Http\Request $request, $identifier
     */
    public function authorizePaymentSubmit(Request $request,$identifier){
        $temp_data          = TemporaryData::where('identifier',$identifier)->first();

        if(!$temp_data) return back()->with(['error' => ['Sorry ! Data not found.']]);

        $validator          = Validator::make($request->all(),[
            'card_number'   => 'required',
            'date'          => 'required',
            'code'          => 'required'
        ]);

        if($validator->fails()) return back()->withErrors($validator)->withInput($request->all());
        $validated          = $validator->validate();


        $request->merge([
            'token' => $identifier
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
        $order->setDescription("Transfer Money");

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


        if(auth()->check()) {
             $email = auth()->user()->email ?? '';
             $user_id = auth()->user()->id;
        }else {
            $email = $temp_data->data->email ?? '';
            $user_id = random_int(10000000, 99999999);
        }

        $make_customer_id       = $user_id . $gateway_credentials->code;
        // Set the customer's identifying information
        $customerData = new AnetAPI\CustomerDataType();
        $customerData->setType("individual");
        $customerData->setId($make_customer_id);
        $customerData->setEmail($email);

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
                    return back()->with(['error' => ['Transaction Failed']]);
                    if ($tresponse->getErrors() != null) {
                        return back()->with(['error' => [$tresponse->getErrors()[0]->getErrorText()]]);
                    }
                }
            }else {
                return back()->with(['error' => ['Transaction Failed']]);
                $tresponse = $response->getTransactionResponse();

                if ($tresponse != null && $tresponse->getErrors() != null) {
                    return back()->with(['error' => [$tresponse->getErrors()[0]->getErrorText()]]);
                } else {
                    return back()->with(['error' => [$response->getMessages()->getMessage()[0]->getText()]]);
                }
            }
        }else {
            return redirect()->back()->with(['error' => ['No response returned']]);
        }


    }




    public function authorizeSuccess(Request $request, $gateway){
        $requestData = $request->all();
        $token = $requestData['token'] ?? "";
        $checkTempData = TemporaryData::where("type",$gateway)->where("identifier",$token)->first();
        if(!$checkTempData) return redirect()->route('user.add.money.index')->with(['error' => [__('Transaction failed. Record didn\'t saved properly. Please try again')]]);
        $checkTempData = $checkTempData->toArray();
        try{
            PaymentGatewayHelper::init($checkTempData)->type(PaymentGatewayConst::TYPEDELIVERYORDER)->responseReceive(PaymentGatewayConst::AUTHORIZE);
        }catch(Exception $e) {
            return back()->with(['error' => [$e->getMessage()]]);
        }
        return redirect()->route('index')->with(['success' => [__('Transaction Successful')]]);
    }













}
