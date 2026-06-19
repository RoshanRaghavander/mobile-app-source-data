<?php

namespace App\Http\Controllers\Api\V1;



use App\Models\Transaction;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Constants\PaymentGatewayConst;
use App\Http\Helpers\Api\Helpers as ApiResponse;

class TransactionController extends Controller
{
    public function transaction()
    {
        $service_orders = Transaction::with('orderDetailsInfo')->auth()->where('type',PaymentGatewayConst::TYPESERVICEORDER)->latest()->get()->map(function($item){
            return[
                'trx'=>$item->trx_id,
                'type'=>$item->type,
                'payment_type'=>$item->details->payment_type,
                'gateway_name'=>$item->currency->name ?? '',
                'request_amount'=> get_amount($item->request_amount,null,4),
                'payable'=> get_amount($item->payable,null,4),
                'currency'=> get_default_currency_code(),
                'payable_currency'=> $item->currency->currency_code ?? get_default_currency_code(),
                'service_orders'=> $item->details,
                'status'=> $item->stringStatus->value,
                'date_time'=> $item->created_at,
                'service_info'=> $item->orderDetailsInfo,
            ];
        });

        $pickup_orders = Transaction::where('type',PaymentGatewayConst::TYPEPICKUPORDER)->auth()->orderByDesc("id")->get()->map(function($item){

            return[
                'trx'=>$item->trx_id,
                'type'=>$item->type,
                'payment_type'=>$item->details->payment_type,
                'gateway_name'=>$item->currency->name ?? '',
                'request_amount'=> get_amount($item->request_amount,null,4),
                'payable'=> get_amount($item->payable,null,4),
                'currency'=> get_default_currency_code(),
                'payable_currency'=> $item->currency->currency_code ?? get_default_currency_code(),
                'pickup_info'=> $item->details->order_details,
                'name'=> $item->details->name,
                'phone'=> $item->details->phone,
                'schedule_time'=> $item->details->schedule_time,
                'schedule_date'=> $item->details->schedule_date,
                'address_type'=> $item->details->address_type,
                'address'=> $item->details->address,
                'landmark'=> $item->details->landmark,
                'shortaddress'=> $item->details->shortaddress,
                'fulladdress'=> $item->details->fulladdress,
                'delivery_phone'=> $item->details->delivery_phone,
                'status'=> $item->stringStatus->value,
                'date_time'=> $item->created_at,
            ];
        });


        $delivery_orders = Transaction::where('type',PaymentGatewayConst::TYPEDELIVERYORDER)->auth()->orderByDesc("id")->get()->map(function($item){
            return[
                'trx'=>$item->trx_id,
                'type'=>$item->type,
                'payment_type'=>$item->details->payment_type,
                'gateway_name'=>$item->currency->name ?? '',
                'request_amount'=> get_amount($item->request_amount,null,4),
                'charge'=> $item->total_charge,
                'payable'=> get_amount($item->payable,null,4),
                'currency'=> get_default_currency_code(),
                'payable_currency'=> $item->currency->currency_code ?? get_default_currency_code(),
                'pickup_info'=> $item->details->order_details,
                'name'=> $item->details->name,
                'phone'=> $item->details->phone,
                'schedule_time'=> $item->details->schedule_time,
                'schedule_date'=> $item->details->schedule_date,
                'address'=> $item->details->address,
                'landmark'=> $item->details->landmark,
                'shortaddress'=> $item->details->shortaddress,
                'fulladdress'=> $item->details->fulladdress,
                'delivery_phone'=> $item->details->delivery_phone,
                'status'=> $item->stringStatus->value,
                'date_time'=> $item->created_at,
            ];
        });


        $data=[
            'service_orders' => $service_orders,
            'pickup_orders' => $pickup_orders,
            'delivery_orders' => $delivery_orders,

        ];

        $message = ['success' =>  [__('Data fetch Successfully')]];
        return ApiResponse::success($message, $data);
    }


    public function orderManage(Request $request) {
        $order_manage = Transaction::with('orderDetailsInfo')->where('id',$request->target)->where('type',PaymentGatewayConst::TYPESERVICEORDER)->latest()->get();
        if(!$order_manage){
            $error = ['error'=>[__('Request Invalid')]];
            return ApiResponse::error($error);
        }

        $data=[
            'order_manage'=> $order_manage,
        ];

        $message = ['success' =>  [__('Data fetch Successfully')]];
        return ApiResponse::success($message, $data);
    }

}
