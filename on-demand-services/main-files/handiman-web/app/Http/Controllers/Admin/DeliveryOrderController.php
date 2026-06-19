<?php

namespace App\Http\Controllers\Admin;

use Exception;
use App\Models\UserWallet;
use App\Models\Transaction;
use Illuminate\Http\Request;
use App\Models\UserNotification;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;

class DeliveryOrderController extends Controller
{
    public function index()
    {
        $page_title = __("All Logs");
        $transactions = Transaction::where('type', 'DELIVERY-ORDER')->orderBy('id','desc')->paginate(20);
        return view('admin.sections.delivery-order.index', compact(
            'page_title',
            'transactions'
        ));

    }

    public function processing()
    {
        $page_title = __("Processing logs");
        $transactions = Transaction::with(
            'user:id,username',
            'currency:id,name',
        )->where('type', 'DELIVERY-ORDER')->orderBy('id','desc')->where('status', 5)->paginate(20);

        return view('admin.sections.delivery-order.index', compact(
            'page_title',
            'transactions'
        ));

    }

    public function pending()
    {
        $page_title = __("Pending Logs");
        $transactions = Transaction::with(
            'user:id,username',
            'currency:id,name',
        )->where('type', 'DELIVERY-ORDER')->orderBy('id','desc')->where('status', 2)->paginate(20);

        return view('admin.sections.delivery-order.index', compact(
            'page_title',
            'transactions'
        ));
    }

    public function complete()
    {
        $page_title = __("Completed Logs");

        $transactions = Transaction::with(
            'user:id,username',
            'currency:id,name',
        )->where('type', 'DELIVERY-ORDER')->orderBy('id','desc')->where('status', 1)->paginate(20);

        return view('admin.sections.delivery-order.index', compact(
            'page_title',
            'transactions'
        ));

    }

    public function canceled()
    {
        $page_title = __("Rejected Logs");
        $transactions = Transaction::with(
                    'user:id,username',
                    'currency:id,name',
                )->where('type', 'DELIVERY-ORDER')->orderBy('id','desc')->where('status', 3)->paginate(20);

        return view('admin.sections.delivery-order.index', compact(
            'page_title',
            'transactions'
        ));
    }

    public function deliveryOrderDetails($id){
        $data = Transaction::where('id',$id)->with('user','currency','orderDetailsInfo')->where('type', 'DELIVERY-ORDER')->first();

        $page_title = __("Delivery Order details for").'  '.$data->trx_id;
        return view('admin.sections.delivery-order.order-details', compact(
            'page_title',
            'data',
        ));
    }

    public function approved(Request $request){
        $validator = Validator::make($request->all(),[
            'id' => 'required|integer',
        ]);
        if($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }
        $data = Transaction::where('id', $request->id)->first();
        $up['status'] = 5;
        try{
            $data->fill($up)->save();
            return redirect()->back()->with(['success' => [__('Order Request Approved Successfully')]]);
        }catch(Exception $e){
            return back()->with(['error' => [__('Something went wrong')]]);
        }
    }


    public function rejected(Request $request){
        $validator = Validator::make($request->all(),[
            'id' => 'required|integer',
            'reject_reason' => 'required',
        ]);
        if($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }
        $data = Transaction::where('id', $request->id)->first();
        $up['status'] = 3;
        $up['reject_reason'] = $request->reject_reason;
        $approved = $data->fill($up)->save();

        $user_wallet = UserWallet::where('user_id', $data->user_id)->first();
        if ($data->details->payment_type == 'online_payment') {
            $user_wallet->balance += $data->request_amount + $data->total_charge;
            $user_wallet->save();
        }elseif($data->details->my_wallet == true){
            $user_wallet->balance += $data->request_amount + $data->total_charge;
            $user_wallet->save();
        }else {

        }

        try{
            if($approved){
             $user_notification_content = [
                 'title'         => "Delivery Order",
                 'message'       => __("Your Delivery request Reject by admin, Your Transaction id:'$data->trx_id' "),
                 'image'         => files_asset_path('profile-default'),
             ];
             UserNotification::create([
                 'type'      => "Delivery Order",
                 'user_id'  =>  $data->user_id,
                 'message'   => $user_notification_content,
             ]);

             DB::commit();

            }
             return redirect()->back()->with(['success' => [__('Order Request Rejected Successfully')]]);
         }catch(Exception $e){
             return back()->with(['error' => [__('Somethings went wrong')]]);
         }
    }


    public function sureComplete($id) {
        $data = Transaction::where('id',$id)->first();
        $up['status'] = 1;
        $approved = $data->fill($up)->save();

        try{
            if($approved){
             $user_notification_content = [
                 'title'         => "Delivery Order",
                 'message'       => __("Your Delivery request Completed by admin, Your Transaction id:'$data->trx_id' "),
                 'image'         => files_asset_path('profile-default'),
             ];
             UserNotification::create([
                 'type'      => "Delivery Order",
                 'user_id'  =>  $data->user_id,
                 'message'   => $user_notification_content,
             ]);

             DB::commit();

            }
             return redirect()->back()->with(['success' => [__('Order Complete Successfully')]]);
         }catch(Exception $e){
             return back()->with(['error' => [$e->getMessage()]]);
         }
    }





}
