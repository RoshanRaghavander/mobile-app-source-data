<?php
namespace App\Traits\PaymentGateway;

use Exception;
use Carbon\Carbon;
use App\Models\Campaign;
use Illuminate\Support\Str;
use Jenssegers\Agent\Agent;
use App\Models\TemporaryData;
use App\Models\UserNotification;
use Illuminate\Support\Facades\DB;
use App\Models\Admin\BasicSettings;
use App\Constants\NotificationConst;
use App\Models\Admin\PaymentGateway;
use Illuminate\Support\Facades\Auth;
use App\Constants\PaymentGatewayConst;

trait Authorize{



    public function authorizeInit($output = null){
        if(!$output) $output = $this->output;
        return $this->setupAuthorizeInit($output);
    }

    public function setupAuthorizeInit($output){

        $temp_record_token = generate_unique_string('temporary_datas','identifier',60);
        $junk_data = $this->authorizeJunkInsert($temp_record_token);

        $request_data = $this->request_data;
        // Payment type wise route distribute

        if ($output['order']['service_type'] == PaymentGatewayConst::SERVICE) {
            $return_url = route('service.order.authorize.card.info',$junk_data->identifier);
        }elseif ($output['order']['service_type'] == PaymentGatewayConst::PICKUP) {
            $return_url = route('pickup.order.authorize.card.info',$junk_data->identifier);
        }else {
            $return_url = route('delivery.order.authorize.card.info',$junk_data->identifier);
        }



        if(request()->expectsJson()) {
            $request_data = $this->request_data;

            if ($output['order']['service_type'] == PaymentGatewayConst::SERVICE) {
                $return_url = route('api.service.order.authorize.payment.submit',$junk_data->identifier);
            }elseif ($output['order']['service_type'] == PaymentGatewayConst::PICKUP) {
                $return_url = route('api.pickup.order.authorize.payment.submit',$junk_data->identifier);
            }else {
                $return_url = route('api.delivery.order.authorize.payment.submit',$junk_data->identifier);
            }


            $this->output['temp_identifier'] = $temp_record_token ?? '';
            $this->output['redirection_response'] = [];
            $this->output['redirect_links']       = [];
            $this->output['additional_fields']    = $output['gateway']->input_fields ?? [];
            $this->output['gateway_alias']        = "authorize";
            $this->output['identifier']           = $temp_record_token ?? '';
            $this->output['redirect_url']         = $return_url;


            return $this->get();
        }

        return redirect($return_url);
    }


    public function authorizeJunkInsert($temp_identifier) {
         $output = $this->output;
        $user = auth()->guard(get_auth_guard())->user();
        $creator_table = $creator_id = $wallet_table = $wallet_id = null;

        $creator_table = auth()->guard(get_auth_guard())->user()->getTable();
        $creator_id = auth()->guard(get_auth_guard())->user()->id;
        $wallet_table = $output['wallet']->getTable();
        $wallet_id = $output['wallet']->id;
        $data = [
            'gateway'      => $output['gateway']->id,
            'currency'     => $output['currency']->id,
            'amount'       => json_decode(json_encode($output['amount']),true),
            'order'    => $output['order'],
            'carts'    => $output['carts'],
            'response'     => [],
            'wallet_table'  => $wallet_table,
            'wallet_id'     => $wallet_id,
            'creator_table' => $creator_table,
            'creator_id'    => $creator_id,
            'creator_guard' => get_auth_guard(),
        ];

        return TemporaryData::create([
            'type'          => PaymentGatewayConst::AUTHORIZE,
            'identifier'    => $temp_identifier,
            'data'          => $data,
        ]);
    }

    // For get the gateway credentials
    function authorizeCredentials($temp_data){
        $gateway             = PaymentGateway::where('id',$temp_data->data->gateway)->first() ?? null;
        if(!$gateway) throw new Exception(__("Payment gateway not available"));
        $credentials         = $gateway->credentials;
        $app_login_id        = getPaymentCredentials($credentials,'App Login ID');
        $transaction_key     = getPaymentCredentials($credentials,'Transaction Key');
        $signature_key       = getPaymentCredentials($credentials,'Signature Key');

        $mode           = $gateway->env;

        $authorize_register_mode = [
            PaymentGatewayConst::ENV_SANDBOX => "sandbox",
            PaymentGatewayConst::ENV_PRODUCTION => "live",
        ];
        if(array_key_exists($mode,$authorize_register_mode)) {
            $mode = $authorize_register_mode[$mode];
        }else {
            $mode = "sandbox";
        }

        return (object) [
            'app_login_id'          => $app_login_id,
            'transaction_key'       => $transaction_key,
            'signature_key'         => $signature_key,
            'mode'                  => $mode,
            'code'                  => $gateway->code
        ];
    }

    public function authorizeSuccess($output) {

        $output['capture']      = $output['tempData']['data']->response ?? "";

        $basic_setting = BasicSettings::first();

         if ($output['order']['service_type'] == PaymentGatewayConst::SERVICE) {
            $trx_id = 'SO'.getTrxNum();
        }elseif ($output['order']['service_type'] == PaymentGatewayConst::PICKUP) {
            $trx_id = 'PO'.getTrxNum();
        }else {
            $trx_id = 'DO'.getTrxNum();
        }



        // need to insert new transaction in database
        try{

            $this->insertRecord($output,$trx_id);
            $this->removeTempData($output);


            if($this->requestIsApiUser()) {
                // logout user
                $api_user_login_guard = $this->output['api_login_guard'] ?? null;
                if($api_user_login_guard != null) {
                    auth()->guard($api_user_login_guard)->logout();
                }
            }



        }catch(Exception $e) {
            throw new Exception($e->getMessage());
        }
    }



    public function isAuthorize($gateway)
    {
        $search_keyword = ['authorize','authorize gateway','gateway authorize','authorize payment gateway'];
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

    public function authorizeInitApi($output = null){
        if(!$output) $output = $this->output;
        return $this->setupAuthorizeInit($output);
    }


}

?>
