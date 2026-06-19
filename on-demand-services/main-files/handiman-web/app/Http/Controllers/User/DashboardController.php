<?php
namespace App\Http\Controllers\User;
use Exception;
use App\Models\Transaction;
use Illuminate\Http\Request;
use App\Models\UserSupportTicket;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Constants\SupportTicketConst;
use App\Constants\PaymentGatewayConst;
use App\Models\UserWallet;
use Illuminate\Support\Facades\Validator;

class DashboardController extends Controller
{
    public function index()
    {
        $page_title = __("Dashboard");
        $transactions = Transaction::auth()->latest()->take(5)->get();
        $complete_order = Transaction::auth()->where('type', PaymentGatewayConst::TYPESERVICEORDER)->where('status',1)->count();
        $user_wallet = UserWallet::auth()->first();
        $active_ticket = UserSupportTicket::where('user_id',auth()->user()->id)->where("status",SupportTicketConst::ACTIVE)->count();
        $pending_ticket = UserSupportTicket::where('user_id',auth()->user()->id)->where("status",SupportTicketConst::PENDING)->count();

        $start = strtotime(date('Y-m-01'));
        $end = strtotime(date('Y-m-31'));

        $service_pending_data  = [];
        $service_success_data  = [];
        $service_canceled_data = [];
        $service_hold_data     = [];

        $pickup_pending_data  = [];
        $pickup_success_data  = [];
        $pickup_canceled_data = [];
        $pickup_hold_data     = [];
        $month_day  = [];

        $delivery_pending_data  = [];
        $delivery_success_data  = [];
        $delivery_canceled_data = [];
        $delivery_hold_data     = [];
        $month_day  = [];

        while ($start <= $end) {
            $start_date = date('Y-m-d', $start);

            // Monthley Service Order
            $service_pending = Transaction::auth()->where('type', PaymentGatewayConst::TYPESERVICEORDER)
                                        ->whereDate('created_at',$start_date)
                                        ->where('status', 2)
                                        ->count();

            $service_processing = Transaction::auth()->where('type', PaymentGatewayConst::TYPESERVICEORDER)
                                        ->whereDate('created_at',$start_date)
                                        ->where('status', 5)
                                        ->count();

            $service_success = Transaction::auth()->where('type', PaymentGatewayConst::TYPESERVICEORDER)
                                        ->whereDate('created_at',$start_date)
                                        ->where('status', 1)
                                        ->count();

            $service_canceled = Transaction::auth()->where('type', PaymentGatewayConst::TYPESERVICEORDER)
                                        ->whereDate('created_at',$start_date)
                                        ->where('status', 3)
                                        ->count();

            $service_pending_data[]  = $service_pending;
            $service_processing_data[]  = $service_processing;
            $service_success_data[] = $service_success;
            $service_canceled_data[] = $service_canceled;

            // Monthley pickup
            $pickup_pending = Transaction::auth()->where('type', PaymentGatewayConst::TYPEPICKUPORDER)
                                ->whereDate('created_at',$start_date)
                                ->where('status', 2)
                                ->count();
            $pickup_processing = Transaction::auth()->where('type', PaymentGatewayConst::TYPEPICKUPORDER)
                                ->whereDate('created_at',$start_date)
                                ->where('status', 5)
                                ->count();
            $pickup_success = Transaction::auth()->where('type', PaymentGatewayConst::TYPEPICKUPORDER)
                                ->whereDate('created_at',$start_date)
                                ->where('status', 1)
                                ->count();
            $pickup_canceled = Transaction::auth()->where('type', PaymentGatewayConst::TYPEPICKUPORDER)
                                ->whereDate('created_at',$start_date)
                                ->where('status', 3)
                                ->count();

            $pickup_pending_data[]  = $pickup_pending;
            $pickup_processing_data[]  = $pickup_processing;
            $pickup_success_data[]  = $pickup_success;
            $pickup_canceled_data[] = $pickup_canceled;


            // Monthley delivery
            $delivery_pending = Transaction::auth()->where('type', PaymentGatewayConst::TYPEDELIVERYORDER)
                                ->whereDate('created_at',$start_date)
                                ->where('status', 2)
                                ->count();
            $delivery_processing = Transaction::auth()->where('type', PaymentGatewayConst::TYPEDELIVERYORDER)
                                ->whereDate('created_at',$start_date)
                                ->where('status', 5)
                                ->count();
            $delivery_success = Transaction::auth()->where('type', PaymentGatewayConst::TYPEDELIVERYORDER)
                                ->whereDate('created_at',$start_date)
                                ->where('status', 1)
                                ->count();
            $delivery_canceled = Transaction::auth()->where('type', PaymentGatewayConst::TYPEDELIVERYORDER)
                                ->whereDate('created_at',$start_date)
                                ->where('status', 3)
                                ->count();

            $delivery_pending_data[]  = $delivery_pending;
            $delivery_processing_data[]  = $delivery_processing;
            $delivery_success_data[]  = $delivery_success;
            $delivery_canceled_data[] = $delivery_canceled;

            $month_day[] = date('Y-m-d', $start);
            $start = strtotime('+1 day',$start);
        }

         // Chart one
        $chart_one_data = [
            'pending_data'  => $service_pending_data,
            'processing_data'  => $service_processing_data,
            'success_data'  => $service_success_data,
            'canceled_data' => $service_canceled_data,
        ];

         // Chart two
        $chart_two_data = [
            'pending_data'  => $pickup_pending_data,
            'processing_data'  => $pickup_processing_data,
            'success_data'  => $pickup_success_data,
            'canceled_data' => $pickup_canceled_data,
        ];

        // Chart two
        $chart_three_data = [
            'pending_data'  => $delivery_pending_data,
            'processing_data'  => $delivery_processing_data,
            'success_data'  => $delivery_success_data,
            'canceled_data' => $delivery_canceled_data,
        ];

        $chartData =[
            'chart_one_data'   => $chart_one_data,
            'chart_two_data'   => $chart_two_data,
            'chart_three_data'   => $chart_three_data,
            'month_day'        => $month_day,
        ];

        $data = [
            'complete_order'   => $complete_order,
            'user_wallet'      => $user_wallet,
            'active_ticket'   => $active_ticket,
            'pending_ticket'   => $pending_ticket,
        ];

        return view('user.dashboard',compact(
            "page_title",
            "transactions",
            "data",
            "chartData"
        ));
    }




    public function logout(Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('user.login');
    }

    public function service()
    {
        $page_title = __("Service");
        return view('user.service',compact("page_title"));
    }






    public function twoFactor()
    {
        $page_title = __("Two Factor");
        return view('user.twoFactor',compact("page_title"));
    }


    public function supportTickets()
    {
        $page_title = __("Support Tickets");
        return view('user.support-ticket',compact("page_title"));
    }

    public function supportChat()
    {
        $page_title = __("Support Tickets");
        return view('user.support-ticket',compact("page_title"));
    }


    public function deleteAccount(Request $request) {
        $validator = Validator::make($request->all(),[
            'target'        => 'required',
        ]);
        $validated = $validator->validate();
        $user = auth()->user();
        try{
            $user->status = 0;
            $user->save();
            Auth::logout();
            return redirect()->route('index')->with(['success' => ['Your account deleted successfully!']]);
        }catch(Exception $e) {
            return back()->with(['error' => ['Something went wrong! Please try again']]);
        }

    }










}
