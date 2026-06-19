<?php

namespace App\Http\Controllers\Admin;

use Exception;
use App\Models\User;
use App\Models\Transaction;
use Illuminate\Http\Request;
use App\Http\Helpers\Response;
use App\Models\UserSupportTicket;
use App\Http\Controllers\Controller;
use App\Models\Vendor\VendorService;
use Illuminate\Support\Facades\Auth;
use App\Constants\PaymentGatewayConst;
use App\Models\Vendor\Vendor;
use App\Providers\Admin\BasicSettingsProvider;
use Pusher\PushNotifications\PushNotifications;
use PhpOffice\PhpSpreadsheet\Calculation\Web\Service;

class DashboardController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        // Total transaction
        $page_title = __("Dashboard");
        $order = Transaction::count();
        $total_transaction = Transaction::toBase()->count();
        $transaction_complete = Transaction::toBase()->where('status', 1)->count();
        $total_user_p    = $total_transaction == 0 ? 1 : $total_transaction;
        $transaction_percent    = (($transaction_complete * 100) / $total_user_p);

        if($transaction_percent > 100){
            $transaction_percent = 100;
        }

        // total service
        $service = VendorService::count();
        $active_service = VendorService::where('status',1)->count();
        $rejected_service = VendorService::where('status',3)->count();

        $service_percent = 0;
        if ($service != 0) {
            $service_percent = (($active_service * 100) / $service);
            if($service_percent > 100){
                $service_percent = 100;
            }
        }

        // Total Service Order
        $total_service_order = Transaction::where('type', PaymentGatewayConst::TYPESERVICEORDER)->count();
        $active_service_order = Transaction::where('type', PaymentGatewayConst::TYPESERVICEORDER)->where('status',1)->count();
        $processing_service_order = Transaction::where('type', PaymentGatewayConst::TYPESERVICEORDER)->where('status',5)->count();

        if($processing_service_order == 0 && $active_service_order != 0){
            $service_order_percent = 100;
        }elseif($processing_service_order == 0 && $active_service_order == 0){
           $service_order_percent = 0;
        }else{
           $service_order_percent = ($active_service_order / ($active_service_order + $processing_service_order)) * 100;
        }


        // total Pickup Order
        $total_pickup_order = Transaction::where('type', PaymentGatewayConst::TYPEPICKUPORDER)->count();
        $active_pickup_order = Transaction::where('type', PaymentGatewayConst::TYPEPICKUPORDER)->where('status',1)->count();
        $processing_pickup_order = Transaction::where('type', PaymentGatewayConst::TYPEPICKUPORDER)->where('status',5)->count();

        if($processing_pickup_order == 0 && $active_pickup_order != 0){
            $pickup_order_percent = 100;
        }elseif($processing_pickup_order == 0 && $active_pickup_order == 0){
           $pickup_order_percent = 0;
        }else{
           $pickup_order_percent = ($active_pickup_order / ($active_pickup_order + $processing_pickup_order)) * 100;
        }


        // total Delivery Order
        $total_delivery_order = Transaction::where('type', PaymentGatewayConst::TYPEDELIVERYORDER)->count();
        $active_delivery_order = Transaction::where('type', PaymentGatewayConst::TYPEDELIVERYORDER)->where('status',1)->count();
        $processing_delivery_order = Transaction::where('type', PaymentGatewayConst::TYPEDELIVERYORDER)->where('status',5)->count();

        if($processing_delivery_order == 0 && $active_delivery_order != 0){
            $delivery_order_percent = 100;
        }elseif($processing_delivery_order == 0 && $active_delivery_order == 0){
           $delivery_order_percent = 0;
        }else{
           $delivery_order_percent = ($active_delivery_order / ($active_delivery_order + $processing_delivery_order)) * 100;
        }

        //Support Tickets
        $total_tickets = UserSupportTicket::toBase()->count();

        $active_tickets =  UserSupportTicket::active()->count();
        $pending_tickets = UserSupportTicket::Pending()->count();

        if($pending_tickets == 0 && $active_tickets != 0){
            $ticket_percent = 100;
        }elseif($pending_tickets == 0 && $active_tickets == 0){
         $ticket_percent = 0;
        }else{
           $ticket_percent = ($active_tickets / ($active_tickets + $pending_tickets)) * 100;
        }

        // Users
        $total_users = User::toBase()->count();
        $active_users =  User::active()->count();
        $unverified_users = User::emailUnverified()->count();
        $banned_users = User::toBase()->where('status', 0)->count();

        if($unverified_users == 0 && $active_users != 0){
            $user_percent = 100;
        }elseif($unverified_users == 0 && $active_users == 0){
         $user_percent = 0;
        }else{
           $user_percent = ($active_users / ($active_users + $unverified_users)) * 100;
        }

        // Vendor
        $total_vendors = Vendor::toBase()->count();
        $active_vendors =  Vendor::active()->count();
        $unverified_vendors = Vendor::emailUnverified()->count();
        $banned_vendors = Vendor::toBase()->where('status', 0)->count();

        if($unverified_vendors == 0 && $active_vendors != 0){
            $vendor_percent = 100;
        }elseif($unverified_vendors == 0 && $active_vendors == 0){
         $vendor_percent = 0;
        }else{
           $vendor_percent = ($active_vendors / ($active_vendors + $unverified_vendors)) * 100;
        }

        // Chart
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
            $service_pending = Transaction::where('type', PaymentGatewayConst::TYPESERVICEORDER)
                                        ->whereDate('created_at',$start_date)
                                        ->where('status', 2)
                                        ->count();

            $service_processing = Transaction::where('type', PaymentGatewayConst::TYPESERVICEORDER)
                                        ->whereDate('created_at',$start_date)
                                        ->where('status', 5)
                                        ->count();

            $service_success = Transaction::where('type', PaymentGatewayConst::TYPESERVICEORDER)
                                        ->whereDate('created_at',$start_date)
                                        ->where('status', 1)
                                        ->count();

            $service_canceled = Transaction::where('type', PaymentGatewayConst::TYPESERVICEORDER)
                                        ->whereDate('created_at',$start_date)
                                        ->where('status', 3)
                                        ->count();

            $service_pending_data[]  = $service_pending;
            $service_processing_data[]  = $service_processing;
            $service_success_data[] = $service_success;
            $service_canceled_data[] = $service_canceled;

            // Monthley pickup
            $pickup_pending = Transaction::where('type', PaymentGatewayConst::TYPEPICKUPORDER)
                                ->whereDate('created_at',$start_date)
                                ->where('status', 2)
                                ->count();
            $pickup_processing = Transaction::where('type', PaymentGatewayConst::TYPEPICKUPORDER)
                                ->whereDate('created_at',$start_date)
                                ->where('status', 5)
                                ->count();
            $pickup_success = Transaction::where('type', PaymentGatewayConst::TYPEPICKUPORDER)
                                ->whereDate('created_at',$start_date)
                                ->where('status', 1)
                                ->count();
            $pickup_canceled = Transaction::where('type', PaymentGatewayConst::TYPEPICKUPORDER)
                                ->whereDate('created_at',$start_date)
                                ->where('status', 3)
                                ->count();

            $pickup_pending_data[]  = $pickup_pending;
            $pickup_processing_data[]  = $pickup_processing;
            $pickup_success_data[]  = $pickup_success;
            $pickup_canceled_data[] = $pickup_canceled;


            // Monthley delivery
            $delivery_pending = Transaction::where('type', PaymentGatewayConst::TYPEDELIVERYORDER)
                                ->whereDate('created_at',$start_date)
                                ->where('status', 2)
                                ->count();
            $delivery_processing = Transaction::where('type', PaymentGatewayConst::TYPEDELIVERYORDER)
                                ->whereDate('created_at',$start_date)
                                ->where('status', 5)
                                ->count();
            $delivery_success = Transaction::where('type', PaymentGatewayConst::TYPEDELIVERYORDER)
                                ->whereDate('created_at',$start_date)
                                ->where('status', 1)
                                ->count();
            $delivery_canceled = Transaction::where('type', PaymentGatewayConst::TYPEDELIVERYORDER)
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

        // Chart four | User analysis
        $chart_four = [$active_users, $banned_users,$unverified_users,$total_users];

        // Chart Five | Vendor analysis
        $chart_five = [$active_vendors, $banned_vendors,$unverified_vendors,$total_vendors];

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
            'chart_four_data'   => $chart_four,
            'chart_five_data'   => $chart_five,
            'month_day'        => $month_day,
        ];

        return view('admin.sections.dashboard.index',compact(
            'page_title',

            'order',
            'transaction_percent',

            'service',
            'active_service',
            'rejected_service',
            'service_percent',

            'total_service_order',
            'active_service_order',
            'processing_service_order',
            'service_order_percent',

            'total_pickup_order',
            'active_pickup_order',
            'processing_pickup_order',
            'pickup_order_percent',

            'total_delivery_order',
            'active_delivery_order',
            'processing_delivery_order',
            'delivery_order_percent',

            'total_tickets',
            'active_tickets',
            'pending_tickets',
            'ticket_percent',

            'total_users',
            'active_users',
            'unverified_users',
            'user_percent',

            'total_vendors',
            'active_vendors',
            'unverified_vendors',
            'vendor_percent',

            'chartData'

        ));
    }


    /**
     * Logout Admin From Dashboard
     * @return view
     */
    public function logout(Request $request) {

        $push_notification_setting = BasicSettingsProvider::get()->push_notification_config;

        if($push_notification_setting) {
            $method = $push_notification_setting->method ?? false;

            if($method == "pusher") {
                $instant_id     = $push_notification_setting->instance_id ?? false;
                $primary_key    = $push_notification_setting->primary_key ?? false;

                if($instant_id && $primary_key) {
                    $pusher_instance = new PushNotifications([
                        "instanceId"    => $instant_id,
                        "secretKey"     => $primary_key,
                    ]);

                    $pusher_instance->deleteUser("".Auth::user()->id."");
                }
            }

        }

        $admin = auth()->user();
        try{
            $admin->update([
                'last_logged_out'   => now(),
                'login_status'      => false,
            ]);
        }catch(Exception $e) {
            // Handle Error
        }

        Auth::guard()->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('admin.login');
    }


    /**
     * Function for clear admin notification
     */
    public function notificationsClear() {
        $admin = auth()->user();

        if(!$admin) {
            return false;
        }
        try{
            $admin->update([
                'notification_clear_at'     => now(),
            ]);
        }catch(Exception $e) {
            $error = ['error' => [__('Something went wrong! Please try again')]];
            return Response::error($error,null,404);
        }

        $success = ['success' => [__('Notifications clear successfully')]];
        return Response::success($success,null,200);
    }
}
