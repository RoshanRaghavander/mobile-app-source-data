<?php

namespace App\Http\Controllers\Admin;

use Exception;
use App\Models\Transaction;
use Illuminate\Http\Request;
use App\Models\Admin\Currency;
use Illuminate\Support\Facades\DB;
use App\Constants\NotificationConst;
use App\Http\Controllers\Controller;
use App\Constants\PaymentGatewayConst;
use App\Models\Vendor\VendorNotification;
use Illuminate\Support\Facades\Validator;
use App\Models\Admin\PaymentGatewayCurrency;
use App\Models\Vendor\VendorWallet;

class MoneyOutController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $page_title = __("All Logs");
        $transactions = Transaction::Where('type', PaymentGatewayConst::TYPEMONEYOUT)->orderBy('id', 'desc')->paginate(20);
        return view('admin.sections.money-out.index',compact(
            'page_title',
            'transactions'
        ));
    }

    /**
     * Display All Pending Logs
     * @return view
     */
    public function pending() {
        $page_title = __("Pending Logs");
        $transactions = Transaction::Where('type', PaymentGatewayConst::TYPEMONEYOUT)->where('status',2)->orderBy('id', 'desc')->paginate(20);
        return view('admin.sections.money-out.index',compact(
            'page_title',
            'transactions'
        ));
    }


    /**
     * Display All Complete Logs
     * @return view
     */
    public function complete() {
        $page_title = __("Completed Logs");
        $transactions = Transaction::Where('type', PaymentGatewayConst::TYPEMONEYOUT)->where('status',1)->orderBy('id', 'desc')->paginate(20);
        return view('admin.sections.money-out.index',compact(
            'page_title',
            'transactions'
        ));
    }


    /**
     * Display All Canceled Logs
     * @return view
     */
    public function canceled() {
        $page_title = __("Canceled Logs");
        $transactions = Transaction::Where('type', PaymentGatewayConst::TYPEMONEYOUT)->where('status',3)->orderBy('id', 'desc')->paginate(20);
        return view('admin.sections.money-out.index',compact(
            'page_title',
            'transactions'
        ));
    }


    /**
     * This method for show details of add money
     * @return view $details-add-money-logs
     */
    public function moneyOutDetails($id)
    {
        $data = Transaction::where('id', $id)->with(
            'vendor:id,firstname,email,username,full_mobile',
            'currency:id,name,alias,payment_gateway_id,currency_code,rate',
        )->first();
        $page_title = __("Money Out details for") . '  ' . $data->trx_id;
        return view('admin.sections.money-out.details', compact(
            'page_title',
            'data'
        ));
    }


    public function approved(Request $request){
        $validator = Validator::make($request->all(),[
            'id' => 'required|integer',
        ]);
        if($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }
        $data = Transaction::where('id',$request->id)->where('status',2)->where('type', PaymentGatewayConst::TYPEMONEYOUT)->first();
        $up['status'] = 1;
        try{
           $approved = $data->fill($up)->save();
           if($approved){
            $notification_content = [
                'title'         => "Money Out",
                'message'       => "Your Money Out request approved by admin " .getAmount($data->request_amount,2).' '.get_default_currency_code()." successful.",
                'image'         => files_asset_path('profile-default'),
            ];

            VendorNotification::create([
                'type'      => NotificationConst::TYPEMONEYOUT,
                'vendor_id'  =>  $data->vendor_id,
                'message'   => $notification_content,
            ]);
            DB::commit();

           }
            return redirect()->back()->with(['success' => ['Withdraw Money Request Approved Successfully']]);
        }catch(Exception $e){
            return back()->with(['error' => [$e->getMessage()]]);
        }
    }

    public function rejected(Request $request){

        $validator = Validator::make($request->all(),[
            'id' => 'required|integer',
            'reject_reason' => 'required|string|max:255',
        ]);
        if($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }
        $data = Transaction::where('id',$request->id)->where('status',2)->where('type', PaymentGatewayConst::TYPEMONEYOUT)->first();
        $up['status'] = 3;
        $up['reject_reason'] = $request->reject_reason;
        try{
            $rejected =  $data->fill($up)->save();
            if($rejected){
                //base_cur_charge
                $baseCurrency = Currency::default();
                $gate =PaymentGatewayCurrency::whereHas('gateway', function ($gateway) {
                    $gateway->where('slug', PaymentGatewayConst::money_out_slug());
                    $gateway->where('status', 1);
                })->where('id',$data->payment_gateway_currency_id)->first();

                $baseFixedCharge = $gate->fixed_charge /  $gate->rate;
                $basePercent_charge = (($data->request_amount / 100) * $gate->percent_charge) / $gate->rate;
                $base_total_charge = $baseFixedCharge + $basePercent_charge;
                $returnAmount =$data->request_amount + $base_total_charge;

                $vendorWallet = VendorWallet::where('vendor_id',$data->vendor_id)->first();
                $vendorWallet->balance +=  $returnAmount;
                $vendorWallet->save();

                //notification
                $notification_content = [
                    'title'         => "Money Out",
                    'message'       => "Your Money Out request rejected by admin " .getAmount($data->request_amount,2).' '.get_default_currency_code(),
                    'image'         => files_asset_path('profile-default'),
                ];
                VendorNotification::create([
                    'type'      => NotificationConst::TYPEMONEYOUT,
                    'vendor_id'  =>  $data->vendor_id,
                    'message'   => $notification_content,
                ]);
                DB::commit();

            }
            return redirect()->back()->with(['success' => ['Money Out Request Rejected Successfully']]);
        }catch(Exception $e){
            return back()->with(['error' => [$e->getMessage()]]);
        }
    }

}
