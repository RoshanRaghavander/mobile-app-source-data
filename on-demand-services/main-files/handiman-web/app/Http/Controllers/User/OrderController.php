<?php

namespace App\Http\Controllers\User;

use App\Constants\PaymentGatewayConst;
use App\Http\Controllers\Controller;
use App\Models\Transaction;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function pickup() {
        $page_title = __("Pickup Log");
        $pickup_orders = Transaction::where('type',PaymentGatewayConst::TYPEPICKUPORDER)->auth()->orderByDesc("id")->paginate(15);
        return view('user.sections.orders.pickup',compact("page_title","pickup_orders"));
    }

    public function delivery() {
        $page_title = __("Delivery Log");
        $pickup_orders = Transaction::where('type',PaymentGatewayConst::TYPEDELIVERYORDER)->auth()->orderByDesc("id")->paginate(15);
        return view('user.sections.orders.delivery',compact("page_title","pickup_orders"));
    }



}
