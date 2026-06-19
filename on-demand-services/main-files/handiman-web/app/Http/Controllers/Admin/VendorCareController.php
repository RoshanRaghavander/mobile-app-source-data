<?php

namespace App\Http\Controllers\Admin;

use Exception;
use Carbon\Carbon;
use App\Models\Transaction;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\Vendor\Vendor;
use App\Constants\GlobalConst;
use App\Http\Helpers\Response;
use App\Models\UserSupportTicket;
use Illuminate\Support\Facades\DB;
use App\Models\Admin\BasicSettings;
use App\Models\Vendor\VendorWallet;
use App\Constants\NotificationConst;
use App\Http\Controllers\Controller;
use App\Models\Vendor\VendorMailLog;
use App\Notifications\User\SendMail;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Constants\SupportTicketConst;
use App\Models\Vendor\VendorLoginLog;
use App\Constants\PaymentGatewayConst;
use App\Events\Admin\NotificationEvent;
use App\Traits\Vendor\RegisteredVendors;
use App\Models\Vendor\VendorNotification;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Notification;
use App\Notifications\Admin\NewUserNotification;

class VendorCareController extends Controller
{
    use RegisteredVendors;
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $page_title = __("All Vendors");
        $users = Vendor::orderBy('id', 'desc')->paginate(12);
        return view('admin.sections.vendor-care.index', compact(
            'page_title',
            'users'
        ));
    }

    /**
     * Display Active Users
     * @return view
     */
    public function active()
    {
        $page_title = __("Active Vendors");
        $users = Vendor::active()->orderBy('id', 'desc')->paginate(12);
        return view('admin.sections.vendor-care.index', compact(
            'page_title',
            'users'
        ));
    }


    /**
     * Display Banned Users
     * @return view
     */
    public function banned()
    {
        $page_title = __("Banned Vendors");
        $users = Vendor::banned()->orderBy('id', 'desc')->paginate(12);
        return view('admin.sections.vendor-care.index', compact(
            'page_title',
            'users',
        ));
    }

    /**
     * Display Email Unverified Users
     * @return view
     */
    public function emailUnverified()
    {
        $page_title = __("Email Unverified Vendors");
        $users = Vendor::active()->orderBy('id', 'desc')->emailUnverified()->paginate(12);
        return view('admin.sections.vendor-care.index', compact(
            'page_title',
            'users'
        ));
    }

    /**
     * Display SMS Unverified Users
     * @return view
     */
    public function SmsUnverified()
    {
        $page_title = __("SMS Unverified Vendors");
        return view('admin.sections.vendor-care.index', compact(
            'page_title',
        ));
    }

    /**
     * Display KYC Unverified Users
     * @return view
     */
    public function KycUnverified()
    {
        $page_title = __("KYC Unverified Vendors");
        $users = Vendor::kycUnverified()->orderBy('id', 'desc')->paginate(8);
        return view('admin.sections.vendor-care.index', compact(
            'page_title',
            'users'
        ));
    }

    /**
     * Display Send Email to All Users View
     * @return view
     */
    public function emailAllVendors()
    {
        $page_title = __("Email To Vendors");
        return view('admin.sections.vendor-care.email-to-users', compact(
            'page_title',
        ));
    }

    /**
     * Display Specific User Information
     * @return view
     */
    public function vendorDetails($username)
    {
        $page_title = __("Vendors Details");
        $users = Vendor::where('username', $username)->first();
        $balance = VendorWallet::where('vendor_id', $users->id)->first()->balance ?? 0;
        $support_ticket = UserSupportTicket::where("status",SupportTicketConst::PENDING)->orWhere("status",SupportTicketConst::DEFAULT)->Where('vendor_id', $users->id)->count('status');

        if(!$users) return back()->with(['error' => ['Opps! User not exists']]);
        return view('admin.sections.vendor-care.details', compact(
            'page_title',
            'users',
            'balance',
            'support_ticket',

        ));
    }

    public function sendMailVendors(Request $request) {
        $request->validate([
            'user_type'     => "required|string|max:30",
            'subject'       => "required|string|max:250",
            'message'       => "required|string|max:2000",
        ]);

        $users = [];
        switch($request->user_type) {
            case "active";
                $users = Vendor::active()->get();
                break;
            case "all";
                $users = Vendor::get();
                break;
            case "email_verified";
                $users = Vendor::emailVerified()->get();
                break;
            case "kyc_verified";
                $users = Vendor::kycVerified()->get();
                break;
            case "banned";
                $users = Vendor::banned()->get();
                break;
        }

        try{
            Notification::send($users,new SendMail((object) $request->all()));
        }catch(Exception $e) {
            return back()->with(['error' => [__('Something went wrong! Please try again')]]);
        }

        return back()->with(['success' => ['Email successfully sended']]);

    }

    public function sendMail(Request $request, $username)
    {
        $request->merge(['username' => $username]);
        $validator = Validator::make($request->all(),[
            'subject'       => 'required|string|max:200',
            'message'       => 'required|string|max:2000',
            'username'      => 'required|string|exists:vendors,username',
        ]);
        if($validator->fails()) {
            return back()->withErrors($validator)->withInput()->with("modal","email-send");
        }
        $validated = $validator->validate();
        $vendor = Vendor::where("username",$username)->first();
        $validated['vendor_id'] = $vendor->id;
        $validated = Arr::except($validated,['username']);
        $validated['method']   = "SMTP";
        try{
            VendorMailLog::create($validated);
            $vendor->notify(new SendMail((object) $validated));
        }catch(Exception $e) {
            return back()->with(['error' => [__('Something went wrong! Please try again')]]);
        }
        return back()->with(['success' => ['Mail successfully sended']]);
    }

    public function userDetailsUpdate(Request $request, $username)
    {
        $request->merge(['username' => $username]);
        $validator = Validator::make($request->all(),[
            'username'              => "required|exists:vendors,username",
            'firstname'             => "required|string|max:60",
            'lastname'              => "required|string|max:60",
            'mobile_code'           => "nullable|string|max:10",
            'mobile'                => "nullable|string|max:20",
            'address'               => "nullable|string|max:250",
            'country'               => "nullable|string|max:50",
            'state'                 => "nullable|string|max:50",
            'city'                  => "nullable|string|max:50",
            'zip_code'              => "nullable|numeric|max_digits:8",
            'email_verified'        => 'required|boolean',
            'two_factor_verified'   => 'required|boolean',
            'kyc_verified'          => 'required|boolean',
            'status'                => 'required|boolean',
        ]);
        $validated = $validator->validate();
        $validated['address']  = [
            'country'       => $validated['country'] ?? "",
            'state'         => $validated['state'] ?? "",
            'city'          => $validated['city'] ?? "",
            'zip'           => $validated['zip_code'] ?? "",
            'address'       => $validated['address'] ?? "",
        ];
        $validated['mobile_code']       = remove_speacial_char($validated['mobile_code']);
        $validated['mobile']            = remove_speacial_char($validated['mobile']);
        $validated['full_mobile']       = $validated['mobile_code'] . $validated['mobile'];

        $user = Vendor::where('username', $username)->first();
        if(!$user) return back()->with(['error' => ['Opps! User not exists']]);

        try {
            $user->update($validated);
        } catch (Exception $e) {
            return back()->with(['error' => [__('Something went wrong! Please try again')]]);
        }

        return back()->with(['success' => [__('Profile Information Updated Successfully!')]]);
    }

    public function loginLogs($username)
    {
        $page_title = __("Login Logs");
        $user = Vendor::where("username",$username)->first();
        if(!$user) return back()->with(['error' => ['Opps! User doesn\'t exists']]);
        $logs = VendorLoginLog::where('vendor_id',$user->id)->paginate(12);
        return view('admin.sections.vendor-care.login-logs', compact(
            'logs',
            'page_title',
        ));
    }

    public function mailLogs($username) {
        $page_title = __("Vendor Email Logs");
        $vendor = Vendor::where("username",$username)->first();
        if(!$vendor) return back()->with(['error' => ['Opps! User doesn\'t exists']]);
        $logs = VendorMailLog::where("vendor_id",$vendor->id)->paginate(12);
        return view('admin.sections.vendor-care.mail-logs',compact(
            'page_title',
            'logs',
        ));
    }

    public function loginAsMember(Request $request,$username) {
        $request->merge(['username' => $username]);
        $request->validate([
            'target'            => 'required|string|exists:vendors,username',
            'username'          => 'required_without:target|string|exists:vendors',
        ]);

        try{
            $user = Vendor::where("username",$request->username)->first();
            Auth::guard("vendor")->login($user);
        }catch(Exception $e) {
            return back()->with(['error' => [$e->getMessage()]]);
        }
        return redirect()->intended(route('vendors.dashboard'));
    }

    public function kycDetails($username) {
        $users = Vendor::where("username",$username)->first();
        if(!$users) return back()->with(['error' => ['Opps! User doesn\'t exists']]);

        $page_title = __("KYC Profile");
        return view('admin.sections.vendor-care.kyc-details',compact("page_title","users"));
    }

    public function kycApprove(Request $request, $username) {
        $request->merge(['username' => $username]);
        $request->validate([
            'target'        => "required|exists:vendors,username",
            'username'      => "required_without:target|exists:vendors,username",
        ]);
        $user = Vendor::where('username',$request->target)->orWhere('username',$request->username)->first();
        if($user->kyc_verified == GlobalConst::VERIFIED) return back()->with(['warning' => ['Vendor already KYC verified']]);
        if($user->kyc == null) return back()->with(['error' => ['User KYC information not found']]);

        try{
            $user->update([
                'kyc_verified'  => GlobalConst::APPROVED,
            ]);
        }catch(Exception $e) {
            $user->update([
                'kyc_verified'  => GlobalConst::PENDING,
            ]);
            return back()->with(['error' => [__('Something went wrong! Please try again')]]);
        }
        return back()->with(['success' => [__('Vendor KYC successfully approved')]]);
    }

    public function kycReject(Request $request, $username) {
        $request->validate([
            'target'        => "required|exists:vendors,username",
            'reason'        => "required|string|max:500"
        ]);
        $user = Vendor::where("username",$request->target)->first();
        if(!$user) return back()->with(['error' => ['Vendor doesn\'t exists']]);
        if($user->kyc == null) return back()->with(['error' => [__('Vendor KYC information not found')]]);

        try{
            $user->update([
                'kyc_verified'  => GlobalConst::REJECTED,
            ]);
            $user->kyc->update([
                'reject_reason' => $request->reason,
            ]);
        }catch(Exception $e) {
            $user->update([
                'kyc_verified'  => GlobalConst::PENDING,
            ]);
            $user->kyc->update([
                'reject_reason' => null,
            ]);

            return back()->with(['error' => [__('Something went wrong! Please try again')]]);
        }

        return back()->with(['success' => [__('Vendor KYC information is rejected')]]);
    }


    public function search(Request $request) {
        $validator = Validator::make($request->all(),[
            'text'  => 'required|string',
        ]);

        if($validator->fails()) {
            $error = ['error' => $validator->errors()];
            return Response::error($error,null,400);
        }

        $validated = $validator->validate();
        $users = Vendor::search($validated['text'])->limit(10)->get();
        return view('admin.components.search.user-search',compact(
            'users',
        ));
    }




    public function walletBalanceUpdate(Request $request,$username) {
        $validator = Validator::make($request->all(),[
            'type'      => "required|string|in:add,subtract",
            'wallet'    => "required|numeric|exists:vendor_wallets,id",
            'amount'    => "required|numeric",
            'remark'    => "required|string|max:200",
        ]);

        if($validator->fails()) {
            return back()->withErrors($validator)->withInput()->with('modal','wallet-balance-update-modal');
        }

        $validated = $validator->validate();
        $user_wallet = VendorWallet::whereHas('vendor',function($q) use ($username){
            $q->where('username',$username);
        })->find($validated['wallet']);
        if(!$user_wallet) return back()->with(['error' => [__('User wallet not found!')]]);

        DB::beginTransaction();
        try{

            $user_wallet_balance = 0;

            switch($validated['type']){
                case "add":
                    $user_wallet_balance = $user_wallet->balance + $validated['amount'];
                    $user_wallet->balance += $validated['amount'];
                    break;

                case "subtract":
                    if($user_wallet->balance >= $validated['amount']) {
                        $user_wallet_balance = $user_wallet->balance - $validated['amount'];
                        $user_wallet->balance -= $validated['amount'];
                    }else {
                        return back()->with(['error' => [__('User do not have sufficient balance')]]);
                    }
                    break;
            }


            $user_wallet->save();

            $notification_content = [
                'title'         => "Update Balance",
                'message'       => "Your Wallet (".$user_wallet->currency->code.") balance has been update",
                'time'          => Carbon::now()->diffForHumans(),
                'image'         => files_asset_path('profile-default'),
            ];

            VendorNotification::create([
                'type'      => NotificationConst::BALANCE_UPDATE,
                'vendor_id'  => $user_wallet->vendor->id,
                'message'   => $notification_content,
            ]);
            event(new NotificationEvent($notification_content,$user_wallet->vendor));
            DB::commit();
        }catch(Exception $e) {
            DB::rollBack();
            return back()->with(['error' => [__('Transaction failed!'). $e->getMessage()]]);
        }

        return back()->with(['success' => [__('Transaction success')]]);
    }


     /**
     * Method for view create new user page
     * @return view
     */
    public function create(){
        $page_title             = __("Create New Vendor");
        return view('admin.sections.vendor-care.create',compact(
            'page_title',
        ));
    }
    /**
     * Method for store agent information
     * @param Illuminate\Http\Request $request
     */
    public function store(Request $request){
        $basic_settings         = BasicSettings::first();
        $validator      = Validator::make($request->all(),[
            'firstname'      => 'required|string',
            'lastname'       => 'required|string',
            'email'          => 'required|email',
            'password'       => 'required|min:8',
            'email_verified' => 'nullable',
            'kyc_verified'   => 'nullable'
        ]);
        if($validator->fails()){
            return back()->withErrors($validator)->withInput($request->all());
        }
        $validated              = $validator->validate();

        $user_name              = make_username(Str::slug($validated['firstname']),Str::slug($validated['lastname']),'users');

        $validated['username']      = $user_name;
        $validated['password']      = Hash::make($validated['password']);
        $validated['status']        = true;

        try{
            $user = Vendor::create($validated);
            $this->createVendorWallets($user);
            if($basic_settings->email_notification){
                try{
                    Notification::route('mail',$validated['email'])->notify(new NewUserNotification($data = $validated,$request->password));
                }catch(Exception $e){
                }
            }
        }catch(Exception $e){
            return back()->with(['error' => [__("Something went wrong! Please try again.")]]);
        }
        return redirect()->route('admin.vendors.index')->with(['success' => [__('Vendor created successfully')]]);
    }

}
