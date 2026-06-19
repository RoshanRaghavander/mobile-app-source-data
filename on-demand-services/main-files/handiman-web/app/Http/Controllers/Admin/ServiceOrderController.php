<?php

namespace App\Http\Controllers\Admin;

use Exception;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\Admin\ServiceOrderDetails;
use App\Models\UserNotification;
use App\Models\UserWallet;
use App\Models\Vendor\VendorNotification;
use App\Models\Vendor\VendorService;
use App\Models\Vendor\VendorWallet;
use Illuminate\Support\Facades\Validator;

class ServiceOrderController extends Controller
{
    public function index()
    {
        $page_title = __("Service Order Logs");
        $transactions = Transaction::with(
            'user:id,username',
            'currency:id,name',
        )->where('type', 'SERVICE-ORDER')->orderBy('id','desc')->paginate(20);

        return view('admin.sections.service-order.index', compact(
            'page_title',
            'transactions'
        ));

    }

    public function serviceOrderDetails($id){

        $data = Transaction::where('id',$id)->with('user','currency','orderDetailsInfo')->where('type', 'SERVICE-ORDER')->first();
        $page_title = __("Service Order details for").'  '.$data->trx_id;
        return view('admin.sections.service-order.order-details', compact(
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
        $data = ServiceOrderDetails::where('id', $request->id)->first();
        $up['status'] = 1;

        try {
            $vendor_wallet = VendorWallet::where('vendor_id', $data->vendor_id)->first();
            // $vendor = VendorService::where('id', $data->service_id)->first();
            $total_charge = $data->percent_charge+$data->fixed_charge;
            if ($data->transaction->details->payment_type == 'cash_on_delivery' && $data->status == 5) {
                $vendor_wallet->balance -= $total_charge;
                $vendor_wallet->save();
            }elseif($data->transaction->details->payment_type == 'online_payment' && $data->status == 5) {
                $main_balance = $data->single_price - $total_charge;
                $vendor_wallet->balance += $main_balance;
                $vendor_wallet->save();
            }else {
                return redirect()->back()->with(['error' => ['Already you Action this order']]);
            }

            $approved = $data->fill($up)->save();

           if($approved){
            $user_notification_content = [
                'title'         => "Service Order",
                'message'       => "Your order request approved by admin successful, Your Transection id:'$data->trx_id' ",
                'image'         => files_asset_path('profile-default'),
            ];
            UserNotification::create([
                'type'      => "Service Order",
                'user_id'  =>  $data->user_id,
                'message'   => $user_notification_content,
            ]);

            $vendor_notification_content = [
                'title'         => "Service Order",
                'message'       => "A order request approved by admin successful, Your Transection id:'.$data->trx_id.'",
                'image'         => files_asset_path('profile-default'),
            ];
            VendorNotification::create([
                'type'      => "Service Order",
                'vendor_id'  =>  $data->vendor_id,
                'message'   => $vendor_notification_content,
            ]);

            $check_status = ServiceOrderDetails::where('transaction_id', $request->transaction_id)->pluck('status');

            $result = collect($check_status)->every(function ($item) {
                return $item === 1;
            });

            if ($result==true) {
                $transaction = $data->transaction;

                if ($transaction) {
                    $transaction->status = 1;
                    $transaction->save(); // Use save() instead of update() to update the existing model
                }
            }

            DB::commit();

           }
            return redirect()->back()->with(['success' => [__('Order Request Approved Successfully')]]);
        }catch(Exception $e){
            return back()->with(['error' => [$e->getMessage()]]);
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
        $data = ServiceOrderDetails::where('id', $request->id)->first();
        $up['status'] = 3;
        $up['reject_reason'] = $request->reject_reason;
        try {

            $user_wallet = UserWallet::where('user_id', $data->user_id)->first();
            $vendor_wallet = VendorWallet::where('vendor_id', $data->vendor_id)->first();
            $total_charge = $data->percent_charge+$data->fixed_charge;

            if ($data->transaction->details->payment_type == 'online_payment' && $data->status == 2) {
                $main_balance = $data->single_price + $total_charge;
                $user_wallet->balance += $main_balance;
                $user_wallet->save();

            }elseif($data->transaction->details->my_wallet == true){
                $main_balance = $data->single_price + $total_charge;
                $user_wallet->balance += $main_balance;
                $user_wallet->save();
            }else {
                return redirect()->back()->with(['error' => ['Something Went Wrong']]);
            }
            $approved = $data->fill($up)->save();

           if($approved){
            $user_notification_content = [
                'title'         => "Service Order",
                'message'       => "Your order request Rejected by admin, Your Transection id:'$data->trx_id' ",
                'image'         => files_asset_path('profile-default'),
            ];
            UserNotification::create([
                'type'      => "Service Order",
                'user_id'  =>  $data->user_id,
                'message'   => $user_notification_content,
            ]);


            $vendor_notification_content = [
                'title'         => "Service Order",
                'message'       => "A order request Rejected by admin, Transection id:'.$data->trx_id.'",
                'image'         => files_asset_path('profile-default'),
            ];
            VendorNotification::create([
                'type'      => "Service Order",
                'vendor_id'  =>  $data->vendor_id,
                'message'   => $vendor_notification_content,
            ]);

            $check_status = ServiceOrderDetails::where('transaction_id', $request->transaction_id)->pluck('status');
            $result = collect($check_status)->every(function ($item) {
                return $item === 3;
            });

            if ($result==true) {
                $transaction = $data->transaction;

                if ($transaction) {
                    $transaction->status = 3;
                    $transaction->save(); // Use save() instead of update() to update the existing model
                }
            }

            DB::commit();

           }
            return redirect()->back()->with(['success' => [__('Order Request Rejected')]]);
        }catch(Exception $e){
            return back()->with(['error' => [__('Something went wrong')]]);
        }
    }


    public function pending()
    {
        $page_title = "Pending Logs";
        $transactions = Transaction::with(
                    'user:id,username',
                    'currency:id,name',
                )->where('type', 'SERVICE-ORDER')->where('status', 2)->orderBy('id','desc')->paginate(20);

        return view('admin.sections.service-order.index', compact(
            'page_title',
            'transactions'
        ));
    }

    public function complete()
    {
        $page_title = "Completed Logs";
        $transactions = Transaction::with(
                    'user:id,username',
                    'currency:id,name',
                )->where('type', 'SERVICE-ORDER')->where('status', 1)->orderBy('id','desc')->paginate(20);

        return view('admin.sections.service-order.index', compact(
            'page_title',
            'transactions'
        ));
    }


    public function canceled()
    {
        $page_title = "Reject Logs";
        $transactions = Transaction::with(
                    'user:id,username',
                    'currency:id,name',
                )->where('type', 'SERVICE-ORDER')->where('status', 4)->orderBy('id','desc')->paginate(20);

        return view('admin.sections.service-order.index', compact(
            'page_title',
            'transactions'
        ));
    }


}
