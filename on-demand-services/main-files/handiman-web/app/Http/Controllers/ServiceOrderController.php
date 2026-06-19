<?php

namespace App\Http\Controllers;

use Exception;
use App\Models\MyAddress;
use App\Models\UserWallet;
use App\Models\Transaction;
use Illuminate\Http\Request;
use App\Models\TemporaryData;
use App\Constants\GlobalConst;
use Illuminate\Support\Facades\DB;
use App\Models\Admin\BasicSettings;
use App\Http\Controllers\Controller;
use App\Http\Helpers\PaymentGateway;
use Illuminate\Support\Facades\Auth;
use App\Traits\PaymentGateway\Stripe;
use Illuminate\Http\RedirectResponse;
use App\Constants\PaymentGatewayConst;
use Illuminate\Support\Facades\Session;
use App\Traits\PaymentGateway\Authorize;
use App\Models\Admin\ServiceOrderDetails;
use Gloudemans\Shoppingcart\Facades\Cart;
use Illuminate\Support\Facades\Validator;
use net\authorize\api\contract\v1 as AnetAPI;
use KingFlamez\Rave\Facades\Rave as Flutterwave;
use net\authorize\api\controller as AnetController;
use App\Models\Admin\PaymentGateway as PaymentGatewayModel;
use App\Http\Helpers\PaymentGateway as PaymentGatewayHelper;

class ServiceOrderController extends Controller
{
    use Stripe,Authorize;

    public function submit(Request $request) {

        $validator = Validator::make($request->all(), [
            'schedule_time' => 'required|string',
            'schedule_date' => 'required|string',
            'address'       => 'required|string',
            'payment_type'  => 'required|string',
            'currency'      => 'required|string',
        ]);
        $validated = $validator->validate();
        $cart = Cart::content();

        $address = MyAddress::where('id',$validated['address'])->first();
        if (!$address) {
            return back()->with(['error' => [__('Select my address')]]);
        }

        // Prepare order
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
            'service_type'     => PaymentGatewayConst::SERVICE

        ];


        if ($request->payment_type == "cash_on_delivery") {
            try {
                $mainBalance = Cart::subtotal()+getServiceFixedCharge($cart)+getServicePercentCharge($cart);
                $coupon = Session::get('coupon')['amount'] ?? 0;
                $total = $mainBalance-$coupon;
                $id = DB::table("transactions")->insertGetId([
                    'details'                     => json_encode($order),
                    'user_id'                     => auth()->user()->id,
                    'vendor_id'                   => vendorIdGetInCart($cart),
                    'request_amount'              => Cart::subtotal(),
                    'fixed_charge'                => getServiceFixedCharge($cart),
                    'percent_charge'              => getServicePercentCharge($cart),
                    'total_charge'                => getServiceFixedCharge($cart)+getServicePercentCharge($cart),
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
                foreach ($cart as $detail) {
                    $serviceOrderDetailsData[] = [
                        'transaction_id' => $id,
                        'trx_id'         => $trx_id,
                        'vendor_id'      => $detail->options->vendor_id,
                        'user_id'        => $detail->options->user_id,
                        'category_id'    => $detail->options->cat_id,
                        'service_id'     => $detail->id,
                        'service_name'   => $detail->name,
                        'quantity'       => $detail->qty,
                        'single_price'   => $detail->price,
                        'item'           => $detail->options->item,
                        'fixed_charge'   => getServiceFixedChargeSingle($detail),
                        'percent_charge' => getServicePercentChargeSingle($detail),
                        'discount'       => getAmountWithDiscount(),
                        'status'         => PaymentGatewayConst::STATUSPENDING,
                        'created_at'     => now(),
                    ];
                }

                ServiceOrderDetails::insert($serviceOrderDetailsData);
            } catch (Exception $e) {

                return back()->with(['error' => [__('Something went wrong! Please try again')]]);
            }

        }elseif($request->payment_type == "online_payment" && $request->currency=="my_wallet"){
            try {
                $mainBalance = Cart::subtotal()+getServiceFixedCharge($cart)+getServicePercentCharge($cart);
                $coupon = Session::get('coupon')['amount'] ?? 0;
                $total = $mainBalance-$coupon;
                $cart = Cart::content();
                $user_wallet = UserWallet::where('user_id',auth()->user()->id)->first();
                if ($user_wallet->balance<$total) {
                    return back()->with(['error' => [__('Sorry, Insufficient Balance')]]);
                }
                $id = DB::table("transactions")->insertGetId([
                    'details'                     => json_encode($order),
                    'user_id'                     => auth()->user()->id,
                    'vendor_id'                   => vendorIdGetInCart($cart),
                    'request_amount'              => Cart::subtotal(),
                    'fixed_charge'                => getServiceFixedCharge($cart),
                    'percent_charge'              => getServicePercentCharge($cart),
                    'total_charge'                => getServiceFixedCharge($cart)+getServicePercentCharge($cart),
                    'payable'                     => $total,
                    'discount'                    => $coupon,
                    'type'                        => PaymentGatewayConst::TYPESERVICEORDER,
                    'trx_id'                      => 'SO'.getTrxNum(),
                    'attribute'                   => PaymentGatewayConst::SERVICE,
                    'status'                      => PaymentGatewayConst::STATUSPENDING,
                    'created_at'                  => now(),

                ]);

                $serviceOrderDetailsData = [];
                foreach ($cart as $detail) {
                    $serviceOrderDetailsData[] = [
                        'transaction_id' => $id,
                        'trx_id'         => 'SO'.getTrxNum(),
                        'vendor_id'      => $detail->options->vendor_id,
                        'user_id'        => $detail->options->user_id,
                        'category_id'    => $detail->options->cat_id,
                        'service_id'     => $detail->id,
                        'service_name'   => $detail->name,
                        'quantity'       => $detail->qty,
                        'single_price'   => $detail->price,
                        'item'           => $detail->options->item,
                        'fixed_charge'   => getServiceFixedChargeSingle($detail),
                        'percent_charge' => getServicePercentChargeSingle($detail),
                        'discount'       => getAmountWithDiscount(),
                        'status'         => PaymentGatewayConst::STATUSPENDING,
                        'created_at'     => now(),
                    ];
                }

                ServiceOrderDetails::insert($serviceOrderDetailsData);

                $user_wallet->balance -= $total;
                $user_wallet->save();

            } catch (Exception $e) {
                return back()->with(['error' => [__('Something went wrong! Please try again')]]);
            }
        }

        elseif ($request->payment_type == "online_payment") {

            $data = Cart::content();
            $cartItems = [];

            foreach ($data as $item) {
                $cartItems[] = [
                    'rowId' => $item->rowId,
                    'id' => $item->id,
                    'name' => $item->name,
                    'qty' => $item->qty,
                    'price' => $item->price,
                    'options' => $item->options->toArray(),
                    // Add other properties as needed
                ];
            }
            $request->merge([
                'amount'=>Cart::subtotal(),
                'fixed_charge'=> getServiceFixedCharge($cart),
                'percent_charge'=> getServicePercentCharge($cart),
                'order'=> $order,
                'carts'=> $cartItems,

            ]);
            try{
                $instance = PaymentGateway::init($request->all())->gateway()->render();

            }catch(Exception $e) {
                return back()->with(['error' => [$e->getMessage()]]);
            }
            return $instance;

        }

        Cart::destroy();
        if (Session::has('coupon')) {
            Session::forget('coupon');
        }
        return redirect()->route("service")->with(['success' => [__('Order Place Successfully')]]);
    }

    //return success methods
     //stripe success
     public function stripePaymentSuccess($trx){
        $token = $trx;
        $checkTempData = TemporaryData::where("type",PaymentGatewayConst::STRIPE)->where("identifier",$token)->first();
        if(!$checkTempData) return redirect()->route('service')->with(['error' => [__('Transaction Failed. Record didn\'t saved properly. Please try again')]]);
        $checkTempData = $checkTempData->toArray();

        try{
            PaymentGateway::init($checkTempData)->type(PaymentGatewayConst::TYPESERVICEORDER)->responseReceive('stripe');
        }catch(Exception $e) {

            return back()->with(['error' => ["Something Is Wrong..."]]);
        }
        return redirect()->route("service")->with(['success' => [__('Order Place Successfully')]]);

    }


    //paypal success
    public function paypalPaymentSuccess(Request $request, $gateway){
        $requestData = $request->all();
        $token = $requestData['token'] ?? "";
        $checkTempData = TemporaryData::where("type",$gateway)->where("identifier",$token)->first();
        if(!$checkTempData) return redirect()->route('service')->with(['error' => [__('Transaction Failed. Record didn\'t saved properly. Please try again')]]);
        $checkTempData = $checkTempData->toArray();
        try{
            PaymentGateway::init($checkTempData)->type(PaymentGatewayConst::TYPESERVICEORDER)->responseReceive('paypal');
        }catch(Exception $e) {
            return back()->with(['error' => ["Something Is Wrong..."]]);
        }
        return redirect()->route("service")->with(['success' => [__('Order Place Successfully')]]);

    }

    // paypal Cancel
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
            if(!$checkTempData) return redirect()->route('service')->with(['error' => ['Transaction Failed. Record didn\'t saved properly. Please try again']]);
            $checkTempData = $checkTempData->toArray();
            try{
                PaymentGateway::init($checkTempData)->type(PaymentGatewayConst::TYPESERVICEORDER)->responseReceive('flutterWave');
            }catch(Exception $e) {
                return back()->with(['error' => [$e->getMessage()]]);
            }
            return redirect()->route("service")->with(['success' => [__('Order Successfully')]]);

        }
        elseif ($status ==  'cancelled'){
            return redirect()->route('service')->with(['error' => [__('Order cancelled')]]);
        }
        else{
            return redirect()->route('service')->with(['error' => [__('Order failed')]]);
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
            return redirect()->route("service")->with(['error' => [__('Service Order Failed')]]);
        }
        try{
            PaymentGateway::init($checkTempData)->type(PaymentGatewayConst::TYPESERVICEORDER)->responseReceive('sslcommerz');
        }catch(Exception $e) {
            return back()->with(['error' => ["Something Is Wrong"]]);
        }
        return redirect()->route("service")->with(['success' => [__('Order Successfully')]]);
    }

    public function sslcommerzPaymentFail(Request $request){
        $data = $request->all();
        $token = $data['tran_id'];
        $checkTempData = TemporaryData::where("type",PaymentGatewayConst::SSLCOMMERZ)->where("identifier",$token)->first();
        if(!$checkTempData) return redirect()->route('index')->with(['error' => ['Transaction Failed. Record didn\'t saved properly. Please try again']]);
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
            $instance = PaymentGateway::init($temp_data)->type(PaymentGatewayConst::TYPESERVICEORDER)->responseReceive($temp_data['type']);
            if($instance instanceof RedirectResponse) return $instance;
        }catch(Exception $e) {
            return back()->with(['error' => [$e->getMessage()]]);
        }
        return redirect()->route("index")->with(['success' => [__('Successfully Service Order')]]);
    }

    public function cancelGlobal(Request $request, $gateway) {
        $token = PaymentGateway::getToken($request->all(),$gateway);
        if($temp_data = TemporaryData::where("identifier",$token)->first()) {
            $temp_data->delete();
        }
        return redirect()->route('user.add.money.index');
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
            PaymentGateway::init([])->type(PaymentGatewayConst::TYPESERVICEORDER)->handleCallback($callback_token,$callback_data,$gateway);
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

            $instance = PaymentGatewayHelper::init($temp_data)->type(PaymentGatewayConst::TYPESERVICEORDER)->responseReceive('paystack');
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

        return view('payment-gateway.service-order.authorize',compact(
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
            PaymentGatewayHelper::init($checkTempData)->type(PaymentGatewayConst::TYPESERVICEORDER)->responseReceive(PaymentGatewayConst::AUTHORIZE);
        }catch(Exception $e) {
            return back()->with(['error' => [$e->getMessage()]]);
        }
        return redirect()->route('index')->with(['success' => [__('Transaction Successful')]]);
    }





}
