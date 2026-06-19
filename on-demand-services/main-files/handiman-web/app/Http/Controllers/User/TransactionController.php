<?php

namespace App\Http\Controllers\User;

use Exception;
use App\Models\Transaction;
use Illuminate\Http\Request;
use App\Http\Helpers\Response;
use App\Http\Controllers\Controller;
use App\Constants\PaymentGatewayConst;
use Illuminate\Support\Facades\Validator;



class TransactionController extends Controller
{

    public function serviceOrderStatus(){
        $page_title = __("Order List");
        $transactions = Transaction::where('type',PaymentGatewayConst::TYPESERVICEORDER)->auth()->latest()->get();
        return view('user.service-order',compact('page_title','transactions'));
    }

    public function serviceOrderManage($id){
        $transactions = Transaction::with('orderDetailsInfo')->where('id',$id)->first();

        return view('user.service-order-manage',compact('transactions'));
    }

    public function transaction()
    {
        $page_title = __("Transaction Log");
        $transactions = Transaction::with('orderDetailsInfo')->auth()->orderByDesc("id")->paginate(12);
        return view('user.transaction',compact("page_title","transactions"));
    }

    public function search(Request $request) {
        $validator = Validator::make($request->all(),[
            'text'  => 'required|string',
        ]);
        if($validator->fails()) {
            return Response::error($validator->errors(),null,400);
        }
        $validated = $validator->validate();

        try{
            $transactions = Transaction::auth()->search($validated['text'])->take(10)->get();

        }catch(Exception $e){
            $error = ['error' => [__('Something went wrong!. Please try again')]];
            return Response::error($error,null,500);
        }

        return view('user.components.transaction-log',compact('transactions'));
    }








}
