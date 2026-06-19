<?php

namespace App\Traits\PaymentGateway;

use Exception;
use App\Models\Campaign;
use App\Traits\Transaction;
use Illuminate\Support\Str;
use Jenssegers\Agent\Agent;
use App\Models\User\Invoice;
use App\Models\TemporaryData;
use Illuminate\Support\Carbon;
use App\Models\UserNotification;
use App\Traits\TransactionAgent;
use Illuminate\Support\Facades\DB;
use App\Models\Admin\BasicSettings;
use App\Constants\NotificationConst;
use Illuminate\Support\Facades\Auth;
use App\Constants\PaymentGatewayConst;
use App\Traits\PayLink\TransactionTrait;
use App\Http\Helpers\PushNotificationHelper;
use App\Models\Admin\PaymentGatewayCurrency;
use Illuminate\Support\Facades\Notification;
use App\Providers\Admin\BasicSettingsProvider;
use App\Notifications\PaymentLink\Gateway\BuyerNotification;
use App\Notifications\User\Donation\GuestDonationSuccessMail;
use App\Notifications\PaymentLink\Gateway\UserNotification as GatewayUserNotification;


trait PaystackTrait
{

    public function paystackInit($output = null) {
        if(!$output) $output = $this->output;
        $credentials = $this->getPaystackCredentials($output);
        return  $this->setupPaystackInitAddMoney($output,$credentials);
    }

    public function setupPaystackInitAddMoney($output,$credentials){
        $basic_settings = BasicSettingsProvider::get();
        $amount = $output['amount']->total_amount ? number_format($output['amount']->total_amount,2,'.','') : 0;

        $currency = $output['currency']['currency_code']??"USD";

        if(auth()->guard(get_auth_guard())->check()){
            $user = auth()->guard(get_auth_guard())->user();
            $user_email = $user->email;
            $user_phone = $user->full_mobile ?? '';
            $user_name = $user->firstname.' '.$user->lastname ?? '';
        }

        if ($output['order']['service_type'] == PaymentGatewayConst::SERVICE) {
            $return_url = route('service.order.paystack.callback.response');
        }elseif ($output['order']['service_type'] == PaymentGatewayConst::PICKUP) {
            $return_url = route('pickup.order.paystack.callback.response');
        }else {
            $return_url = route('delivery.order.paystack.callback.response');
        }



        $url = "https://api.paystack.co/transaction/initialize";

        $fields             = [
            'email'        => $user_email,
            'amount'       => get_amount($amount, null, 2) * 100,
            'currency'     => $currency,
            'callback_url' => $return_url
        ];

        $fields_string = http_build_query($fields);
        //open connection
        $ch = curl_init();

        //set the url, number of POST vars, POST data
        curl_setopt($ch,CURLOPT_URL, $url);
        curl_setopt($ch,CURLOPT_POST, true);
        curl_setopt($ch,CURLOPT_POSTFIELDS, $fields_string);
        curl_setopt($ch, CURLOPT_HTTPHEADER, array(
            "Authorization: Bearer $credentials->secret_key",
            "Cache-Control: no-cache",
        ));

        //So that curl_exec returns the contents of the cURL; rather than echoing it
        curl_setopt($ch,CURLOPT_RETURNTRANSFER, true);

        //execute post
        $result = curl_exec($ch);
        $response   = json_decode($result);
        if($response->status == true) {
            $this->paystackJunkInsert($response,$response->data->reference,$credentials);
            return redirect($response->data->authorization_url)->with('output',$output);
        }else{
            throw new Exception($response->message??" "."Something Is Wrong, Please Contact With Owner");
        }

    }


    public function getPaystackCredentials($output) {
        $gateway = $output['gateway'] ?? null;
        if(!$gateway) throw new Exception(__("Payment gateway not available"));
        $public_key_sample = ['public_key','Public Key','public-key'];
        $secret_key_sample = ['secret_key','Secret Key','secret-key'];

        $public_key = '';
        $outer_break = false;
        foreach($public_key_sample as $item) {
            if($outer_break == true) {
                break;
            }
            $modify_item = $this->paystackPlainText($item);
            foreach($gateway->credentials ?? [] as $gatewayInput) {
                $label = $gatewayInput->label ?? "";
                $label = $this->paystackPlainText($label);

                if($label == $modify_item) {
                    $public_key = $gatewayInput->value ?? "";
                    $outer_break = true;
                    break;
                }
            }
        }


        $secret_key = '';
        $outer_break = false;
        foreach($secret_key_sample as $item) {
            if($outer_break == true) {
                break;
            }
            $modify_item = $this->paystackPlainText($item);
            foreach($gateway->credentials ?? [] as $gatewayInput) {
                $label = $gatewayInput->label ?? "";
                $label = $this->paystackPlainText($label);

                if($label == $modify_item) {
                    $secret_key = $gatewayInput->value ?? "";
                    $outer_break = true;
                    break;
                }
            }
        }



        $mode = $gateway->env;

        $paypal_register_mode = [
            PaymentGatewayConst::ENV_SANDBOX => "sandbox",
            PaymentGatewayConst::ENV_PRODUCTION => "live",
        ];
        if(array_key_exists($mode,$paypal_register_mode)) {
            $mode = $paypal_register_mode[$mode];
        }else {
            $mode = "sandbox";
        }

        return (object) [
            'public_key'     => $public_key,
            'secret_key' => $secret_key,
            'mode'          => $mode,

        ];

    }

    public function paystackPlainText($string) {
        $string = Str::lower($string);
        return preg_replace("/[^A-Za-z0-9]/","",$string);
    }

    public function paystackJunkInsert($response,$temp_record_token,$credentials) {
        $output = $this->output;
        $wallet_table = $output['wallet']->getTable();
        $wallet_id    = $output['wallet']->id;
        $creator_table = auth()->guard(get_auth_guard())->user()->getTable();
        $creator_id = auth()->guard(get_auth_guard())->user()->id;


            $data = [
                'gateway'            => $output['gateway']->id,
                'currency'           => $output['currency']->id,
                'amount'             => json_decode(json_encode($output['amount']),true),
                'order'              => $output['order'],
                'carts'              => $output['carts'],
                'response'           => $response,
                // 'validated'          => $output['validated'],
                'creator_table'      => $creator_table,
                'credentials'        => $credentials,
                'wallet_table'       => $wallet_table,
                'wallet_id'          => $wallet_id,
                'creator_id'    => $creator_id,
                'creator_guard'      => get_auth_guard(),
            ];

        return TemporaryData::create([
            'user_id'       => $output['wallet']->user_id,
            'type'          => PaymentGatewayConst::PAYSTACK,
            'identifier'    => $temp_record_token,
            'data'          => $data,
        ]);
    }

    public function paystackSuccess($output = null) {


        $reference              = $output['tempData']['identifier'];
        $output['callback_ref'] = $reference;

        if(!$output) $output = $this->output;



        $token = $this->output['tempData']['identifier'] ?? "";

        if(empty($token)) throw new Exception(__("Transaction Failed. The record didn't save properly. Please try again"));
        $callback_status = $output['tempData']['data']->callback_data->data->status;
        if($callback_status == 'success'){
            $status = PaymentGatewayConst::STATUSSUCCESS;
        }else{
            $status = PaymentGatewayConst::STATUSPENDING;
        }

        return $this->createTransactionPaystack($output,$status);

    }

    public function createTransactionPaystack($output,$status) {
        $basic_setting = BasicSettings::first();
        $user = auth()->user();
        if ($output['order']['service_type'] == PaymentGatewayConst::SERVICE) {
            $trx_id = 'SO'.getTrxNum();
        }elseif ($output['order']['service_type'] == PaymentGatewayConst::PICKUP) {
            $trx_id = 'PO'.getTrxNum();
        }else {
            $trx_id = 'DO'.getTrxNum();
        }

        $inserted_id = $this->insertRecord($output,$trx_id,$status);
        $this->removeTempData($output);

        if($this->requestIsApiUser()) {
            // logout user
            $api_user_login_guard = $this->output['api_login_guard'] ?? null;
            if($api_user_login_guard != null) {
                auth()->guard($api_user_login_guard)->logout();
            }
        }

        try{
            // if( $basic_setting->email_notification == true){
            //     $user = $output[$type]->user;
            //     $user->notify(new GatewayUserNotification($user, $output, $trx_id));
            //     Notification::route('mail', $buyer['email'])->notify(new BuyerNotification($buyer, $output, $trx_id));
            // }
        }catch(Exception $e){}
    }



    public function isPayStack($gateway)
    {
        $search_keyword = ['Paystack','paystack','payStack','pay-stack','paystack gateway', 'paystack payment gateway'];
        $gateway_name = $gateway->name;

        $search_text = Str::lower($gateway_name);
        $search_text = preg_replace("/[^A-Za-z0-9]/","",$search_text);
        foreach($search_keyword as $keyword) {
            $keyword = Str::lower($keyword);
            $keyword = preg_replace("/[^A-Za-z0-9]/","",$keyword);
            if($keyword == $search_text) {
                return true;
                break;
            }
        }
        return false;
    }

    //for api
    public function paystackInitApi($output = null) {
        if(!$output) $output = $this->output;
        $credentials = $this->getPaystackCredentials($output);
        return  $this->setupPaystackInitApiAddMoney($output,$credentials);


    }

    public function setupPaystackInitApiAddMoney($output, $credentials){
        $amount = $output['amount']->total_amount ? number_format($output['amount']->total_amount,2,'.','') : 0;
        $currency = $output['currency']['currency_code']??"USD";
        // if(auth()->guard(get_auth_guard())->check()){
        //     $user = auth()->guard(get_auth_guard())->user();
        //     $user_email = $user->email;
        // }

        if(auth()->guard(get_auth_guard())->check()){
            $user = auth()->guard(get_auth_guard())->user();
            $user_email = $user->email;
        }


        if ($output['order']['service_type'] == PaymentGatewayConst::SERVICE) {
            $return_url = route('api.service.order.paystack.callback.response', "r-source=" . PaymentGatewayConst::APP);
        }elseif ($output['order']['service_type'] == PaymentGatewayConst::PICKUP) {
            $return_url = route('api.pickup.order.paystack.callback.response', "r-source=" . PaymentGatewayConst::APP);
        }else {
            $return_url = route('api.delivery.order.paystack.callback.response', "r-source=" . PaymentGatewayConst::APP);
        }

        $url = "https://api.paystack.co/transaction/initialize";

        $fields             = [
            'email'         => $user_email,
            'amount'        => get_amount($amount, null, 2) * 100,
            'currency'      => $currency,
            'callback_url'  => $return_url
        ];


        $fields_string = http_build_query($fields);
        //open connection
        $ch = curl_init();

        //set the url, number of POST vars, POST data
        curl_setopt($ch,CURLOPT_URL, $url);
        curl_setopt($ch,CURLOPT_POST, true);
        curl_setopt($ch,CURLOPT_POSTFIELDS, $fields_string);
        curl_setopt($ch, CURLOPT_HTTPHEADER, array(
            "Authorization: Bearer $credentials->secret_key",
            "Cache-Control: no-cache",
        ));

        //So that curl_exec returns the contents of the cURL; rather than echoing it
        curl_setopt($ch,CURLOPT_RETURNTRANSFER, true);

        //execute post
        $result = curl_exec($ch);
        $response   = json_decode($result);

        if($response->status == true) {
            $this->paystackJunkInsert($response,$response->data->reference,$credentials);
            $data['link'] = $response->data->authorization_url;
            $data['trx'] =  $response->data->reference;
            return $data;
        }else{
            throw new Exception($response->message??" "."Something Is Wrong, Please Contact With Owner");

        }
    }


    /**
     * Razorpay Callback Response
     */
    public function paystackCallbackResponse($response_data, $gateway)
    {

        logger("paystack callback method");

        $entity = $response_data['entity'] ?? false;
        $event  = $response_data['event'] ?? false;

        if($entity == "event" && $event == "order.paid") { // order response event data is valid
            // get the identifier
            $token = $response_data['payload']['order']['entity']['receipt'] ?? "";

            $temp_data = TemporaryData::where('identifier', $token)->first();

            // if transaction is already exists need to update status, balance & response data
            $transaction = Transaction::where('callback_ref', $token)->first();

            $status = PaymentGatewayConst::STATUSSUCCESS;

            if($temp_data) {
                $gateway_currency_id = $temp_data->data->currency ?? null;
                $gateway_currency = PaymentGatewayCurrency::find($gateway_currency_id);
                if($gateway_currency) {

                    $requested_amount = $temp_data['data']->transactoin->requested_amount ?? 0;
                    $validator_data = [
                        $this->currency_input_name  => $gateway_currency->alias,
                        $this->amount_input         => $requested_amount,
                        $this->target              => $temp_data['data']->validated->target,
                        $this->email               => $temp_data['data']->validated->email,
                        $this->full_name           => $temp_data['data']->validated->full_name,
                    ];

                    $get_wallet_model = PaymentGatewayConst::registerWallet()[$temp_data->data->creator_guard];
                    $user_wallet = $get_wallet_model::find($temp_data->data->wallet_id);
                    $this->predefined_user_wallet = $user_wallet;
                    $this->predefined_guard = $user_wallet->user->modelGuardName();
                    $this->predefined_user = $user_wallet->user;

                    $this->output['tempData'] = $temp_data;
                }

                $this->request_data = $validator_data;
                $this->gateway();
            }

            $output                     = $this->output;
            $output['callback_ref']     = $token;
            $output['capture']          = $response_data;

            if($transaction && $transaction->status != PaymentGatewayConst::STATUSSUCCESS) {

                $update_data                        = json_decode(json_encode($transaction->details), true);
                $update_data['gateway_response']    = $response_data;

                // update information
                $transaction->update([
                    'status'            => $status,
                    'available_balance' => $output['receiver_wallet']->balance + $output['charge_calculation']['conversion_payable'],
                    'details'           => $update_data
                ]);

                // if($output['type'] == PaymentGatewayConst::TYPEINVOICE){
                //     $invoice = Invoice::find($output['validated']['target']);
                //     $invoice->update(['status' => 1]);
                // }

                // update balance
                $this->updateWalletBalancePaystack($output);
            }else {
                // create new transaction with success
                $this->createTransactionPaystack($output, $status);
            }

        }

        logger("Transaction Created Successfully!");
    }

}
