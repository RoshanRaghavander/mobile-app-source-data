<?php

namespace App\Http\Controllers\Api\V1;

use App\Models\UserWallet;
use App\Models\Transaction;
use App\Models\UserSupportTicket;
use App\Http\Controllers\Controller;
use App\Constants\SupportTicketConst;
use App\Constants\PaymentGatewayConst;
use App\Http\Helpers\Api\Helpers as ApiResponse;

class DashboardController extends Controller
{

    public function cart_count() {
        $complete_order = Transaction::auth()->where('type', PaymentGatewayConst::TYPESERVICEORDER)->where('status',1)->count();
        $user_wallet = UserWallet::auth()->first();
        $active_ticket = UserSupportTicket::where('user_id',auth()->user()->id)->where("status",SupportTicketConst::ACTIVE)->count();
        $pending_ticket = UserSupportTicket::where('user_id',auth()->user()->id)->where("status",SupportTicketConst::PENDING)->count();


        $data=[
            'user_wallet'=>$user_wallet,
            'complete_order'=>$complete_order,
            'active_ticket'=>$active_ticket,
            'pending_ticket'=>$pending_ticket,
        ];


        $message = ['success' =>  [__('Data fetch Successfully')]];
        return ApiResponse::success($message, $data);
    }



}
