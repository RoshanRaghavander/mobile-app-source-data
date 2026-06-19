<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
// use App\Models\VendorUsers;
use App\Models\User;
use Razorpay\Api\Api;
use Xendit\Configuration;
use Xendit\Invoice\InvoiceApi;
use Xendit\Invoice\CreateInvoiceRequest;
use Xendit\XenditSdkException;
use GuzzleHttp\Client;
use Session;
use Illuminate\Support\Str;
class WalletTopUpController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        
    }
    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
   
    public function walletTopupProcessing(Request $request){
        $wallet_cart_order = $request->all();
        $cart = array();
        Session::put('wallet_cart', $cart);
        $cart = Session::get('wallet_cart', []);
        $cart['wallet_cart_order'] = $wallet_cart_order;
        Session::put('wallet_cart', $cart);
        Session::save();
        $res = array('status' => true);
        echo json_encode($res);
        exit;
    }
    public function proccesstopay(Request $request)
    {
        $email = Auth::user()->email;
        $user = User::where('email', $email)->first();
        $cart = Session::get('wallet_cart', []);
        if (@$cart['wallet_cart_order']) {
            if ($cart['wallet_cart_order']['payment_method'] == 'razorpay') {
                $razorpaySecret = $cart['wallet_cart_order']['razorpaySecret'];
                $razorpayKey = $cart['wallet_cart_order']['razorpayKey'];
                $authorName = '';
                $total_pay = $cart['wallet_cart_order']['total_pay'];
                $amount = 0;
                $formatted_price =  $cart['wallet_cart_order']['currencyData']['symbol'].number_format($total_pay,$cart['wallet_cart_order']['currencyData']['decimalDigits']) ;
                return view('wallet.razorpay', ['is_checkout' => 1, 'cart' => $cart, 'id' => $user->firebase_uid, 'email' => $email,'authorName'=>$authorName, 'amount' => $total_pay, 'razorpaySecret' => $razorpaySecret, 'razorpayKey' => $razorpayKey, 'wallet_cart_order' => $cart['wallet_cart_order'], 'formatted_price' => $formatted_price]);
            } 
            else if ($cart['wallet_cart_order']['payment_method'] == 'payfast') {
                $payfast_merchant_key = $cart['wallet_cart_order']['payfast_merchant_key'];
                $payfast_merchant_id = $cart['wallet_cart_order']['payfast_merchant_id'];
                $payfast_isSandbox = $cart['wallet_cart_order']['payfast_isSandbox'];
                $payfast_return_url = route('wallet.success');
                $payfast_notify_url = route('wallet-notify');
                $payfast_cancel_url = route('wallet.pay'); 
                $authorName = $cart['wallet_cart_order']['authorName'];
                $total_pay = $cart['wallet_cart_order']['total_pay'];
                $formatted_price =  $cart['wallet_cart_order']['currencyData']['symbol'].number_format($total_pay,$cart['wallet_cart_order']['currencyData']['decimalDigits']) ;
                $token = uniqid();
                Session::put('payfast_payment_token', $token);
                Session::save();
                $payfast_return_url = $payfast_return_url . '?token=' . $token;
                $pfHost = $payfast_isSandbox == "true" ? 'sandbox.payfast.co.za' : 'www.payfast.co.za';
                return view('wallet.payfast', ['is_checkout' => 1, 'cart' => $cart, 'id' => $user->firebase_uid, 'email' => $email,  'pfHost'=> $pfHost,'authorName' => $authorName, 'amount' => $total_pay, 'payfast_merchant_key' => $payfast_merchant_key, 'payfast_merchant_id' => $payfast_merchant_id, 'payfast_isSandbox' => $payfast_isSandbox, 'payfast_return_url' => $payfast_return_url, 'payfast_notify_url' => $payfast_notify_url, 'payfast_cancel_url' => $payfast_cancel_url, 'wallet_cart_order' => $cart['wallet_cart_order'], 'formatted_price' => $formatted_price]);
            } else if ($cart['wallet_cart_order']['payment_method'] == 'paystack') {
                $paystack_public_key = $cart['wallet_cart_order']['paystack_public_key'];
                $paystack_secret_key = $cart['wallet_cart_order']['paystack_secret_key'];
                $paystack_isSandbox = $cart['wallet_cart_order']['paystack_isSandbox'];
                $authorName = $cart['wallet_cart_order']['authorName'];
                $total_pay = $cart['wallet_cart_order']['total_pay'];
                $amount = 0;
                // require_once(base_path() . '/paystack-php-master/vendor/autoload.php');
                define("PaystackPublicKey", $paystack_public_key);
                define("PaystackSecretKey", $paystack_secret_key);
                \Paystack\Paystack::init($paystack_secret_key);
                $payment = \Paystack\Transaction::initialize([
                    'email' => $email,
                    'amount' => (int) ($total_pay * 100),
                    'callback_url'=>route('wallet.success')
                ]);
                Session::put('paystack_authorization_url', $payment->authorization_url);
                Session::put('paystack_access_code', $payment->access_code);
                Session::put('paystack_reference', $payment->reference);
                Session::save();
                if ($payment->authorization_url) {
                    $script = "<script>window.location = '" . $payment->authorization_url . "';</script>";
                    echo $script;
                    exit;
                } else {
                    $script = "<script>window.location = '" . url('') . "';</script>";
                    echo $script;
                    exit;
                }
            } else if ($cart['wallet_cart_order']['payment_method'] == 'flutterwave') {
                $currency = "USD";
                if (@$cart['wallet_cart_order']['currencyData']['code']) {
                    $currency = $cart['wallet_cart_order']['currencyData']['code'];
                }
                $flutterWave_secret_key = $cart['wallet_cart_order']['flutterWave_secret_key'];
                $flutterWave_public_key = $cart['wallet_cart_order']['flutterWave_public_key'];
                $flutterWave_isSandbox = $cart['wallet_cart_order']['flutterWave_isSandbox'];
                $flutterWave_encryption_key = $cart['wallet_cart_order']['flutterWave_encryption_key'];
                $authorName = $cart['wallet_cart_order']['authorName'];
                $total_pay = $cart['wallet_cart_order']['total_pay'];
                $formatted_price =  $cart['wallet_cart_order']['currencyData']['symbol'].number_format($total_pay,$cart['wallet_cart_order']['currencyData']['decimalDigits']) ;
                Session::put('flutterwave_pay', 1);
                Session::save();
                $token = uniqid();
                Session::put('flutterwave_pay_tx_ref', $token);
                Session::save();
                return view('wallet.flutterwave', ['is_checkout' => 1, 'cart' => $cart, 'id' => $user->firebase_uid, 'email' => $email, 'authorName' => $authorName, 'amount' => $total_pay, 'flutterWave_secret_key' => $flutterWave_secret_key, 'flutterWave_public_key' => $flutterWave_public_key, 'flutterWave_isSandbox' => $flutterWave_isSandbox, 'flutterWave_encryption_key' => $flutterWave_encryption_key, 'token' => $token, 'wallet_cart_order' => $cart['wallet_cart_order'], 'currency' => $currency, 'formatted_price' => $formatted_price]);
            }else if($cart['wallet_cart_order']['payment_method']=='xendit'){
                $xendit_enable=$cart['wallet_cart_order']['xendit_enable'];
                $xendit_apiKey=$cart['wallet_cart_order']['xendit_apiKey'];
                if (isset($xendit_enable) && $xendit_enable == true) {
                    $total_pay = $cart['wallet_cart_order']['total_pay'];
                    $currency = $cart['wallet_cart_order']['currencyData']['code'];
                    $fail_url = route('wallet.pay');
                    $success_url = route('wallet.success');
                    Configuration::setXenditKey($xendit_apiKey);
                    $token = uniqid();
                    $success_url = $success_url . '?xendit_token=' . $token;
                    Session::put('xendit_payment_token', $token);
                    Session::save();
                    $apiInstance = new InvoiceApi();
                    $create_invoice_request = new CreateInvoiceRequest([
                        'external_id' => $token,
                        'description' => '#'.$token.' Order place',
                        'amount' => (int)($total_pay)*1000,
                        'invoice_duration' => 300,
                        'currency' => 'IDR',
                        'success_redirect_url' => $success_url,
                        'failure_redirect_url' => $fail_url
                    ]);
                    try {
                        $result = $apiInstance->createInvoice($create_invoice_request);
                        return redirect($result['invoice_url']);
                    } catch (XenditSdkException $e) {
                        return response()->json([
                            'message' => 'Exception when calling InvoiceApi->createInvoice: ' . $e->getMessage(),
                            'error' => $e->getFullError(),
                        ], 500);
                    }
                }
            } else if($cart['wallet_cart_order']['payment_method']=='midtrans'){
                $midtrans_enable = $cart['wallet_cart_order']['midtrans_enable'];
                $midtrans_serverKey = $cart['wallet_cart_order']['midtrans_serverKey'];
                $midtrans_isSandbox = $cart['wallet_cart_order']['midtrans_isSandbox'];
                if (isset($midtrans_enable) && isset($midtrans_serverKey) && $midtrans_enable == true) {
                    if ($midtrans_isSandbox == true)
                        $url = 'https://api.sandbox.midtrans.com/v1/payment-links';
                    else
                        $url = 'https://api.midtrans.com/v1/payment-links';
                    $total_pay = $cart['wallet_cart_order']['total_pay'];
                    $fail_url = route('wallet.pay');
                    $success_url = route('wallet.success');
                    $token = uniqid();
                    $success_url = $success_url . '?midtrans_token=' . $token;
                    Session::put('midtrans_payment_token', $token);
                    Session::save();
                    $payload = [
                        'transaction_details' => [
                            'order_id' => $token,
                            'gross_amount' => (int)($total_pay)*1000,
                        ],
                        'usage_limit' => 1,
                        'callbacks'=> [
                                        'error'=> $fail_url,
                                        'unfinish'=> $fail_url,
                                        'close'=> $fail_url,
                                        'finish' => $success_url,
                                        ]
                    ];
                    try {
                        $client = new Client();
                        $response = $client->post($url, [
                            'headers' => [
                                'Accept' => 'application/json',
                                'Content-Type' => 'application/json',
                                'Authorization' => 'Basic ' . base64_encode($midtrans_serverKey)
                            ],
                            'body' => json_encode($payload)
                        ]);
                        $responseBody = json_decode($response->getBody(), true);
                        if (isset($responseBody['payment_url'])) {
                            return redirect($responseBody['payment_url']);
                        } else {
                            return response()->json(['error' => 'Failed to generate payment link'], 500);
                        }
                    } catch (\Exception $e) {
                        return response()->json(['error' => $e->getMessage()], 500);
                    }
            }
            } else if($cart['wallet_cart_order']['payment_method']=='orangepay'){
                $orangepay_enable = $cart['wallet_cart_order']['orangepay_enable'];
                $orangepay_isSandbox = $cart['wallet_cart_order']['orangepay_isSandbox'];
                Session::put('orangepay_isSandbox', $orangepay_isSandbox);
                Session::save();
                $orangepay_clientId = $cart['wallet_cart_order']['orangepay_clientId'];
                $orangepay_clientSecret = $cart['wallet_cart_order']['orangepay_clientSecret'];
                $orangepay_merchantKey = $cart['wallet_cart_order']['orangepay_merchantKey'];
                $token = $this->getAccessToken($orangepay_clientId,$orangepay_clientSecret);
                Session::put('orangepay_access_token', $token);
                Session::save();
                if (isset($token) && $token != null && isset($orangepay_enable) && isset($orangepay_clientId) && $orangepay_enable == true) {
                    if ($orangepay_isSandbox == true){
                            $url = 'https://api.orange.com/orange-money-webpay/dev/v1/webpayment';
                    }
                    else{
                        $url = 'https://api.orange.com/orange-money-webpay/cm/v1/webpayment';
                    }
                    $total_pay = $cart['wallet_cart_order']['total_pay'];
                    $currency = ($orangepay_isSandbox == true) ? 'OUV' : $cart['wallet_cart_order']['currencyData']['code'];
                    $orangepay_token = uniqid();
                    // $fail_url = route('wallet.pay');
                    // $success_url = route('wallet.success');
                    $successPage = route('wallet.success');
                    $cancelPage  = route('wallet.pay');
                    // $success_url = $success_url . '?orangepay_token=' . $orangepay_token;
                    // $notify_url = $success_url . '?orangepay_token=' . $orangepay_token;
                    $success_url = $successPage . '?orangepay_token=' . $orangepay_token;
                    $cancel_url  = $cancelPage  . '?orangepay_token=' . $orangepay_token;   // ← same token, different base URL
                    $notif_url   = $success_url;
                    Session::put('orangepay_payment_token', $orangepay_token);
                    Session::save();
                    $payload = [
                        'merchant_key' => $orangepay_merchantKey, 
                        'currency' => $currency,  
                        'order_id' => $orangepay_token,
                        'amount' => (int)($total_pay),
                        'return_url'       => $success_url,     // success → goes to wallet.success
                        'cancel_url'       => $cancel_url,      // cancel/fail → goes back to wallet.pay
                        'notif_url'        => $notif_url,
                        'lang' => 'en', 
                        'reference' => $orangepay_token,
                    ];
                    try {
                        $client = new Client();
                        $response = $client->post($url, [
                            'headers' => [
                                'Authorization' => 'Bearer ' . $token,
                                'Content-Type' => 'application/json',
                            ],
                            'body' => json_encode($payload),
                        ]);
                        $responseBody = json_decode($response->getBody(), true);
                        if (isset($responseBody['payment_url'])) {
                            Session::put('orangepay_payment_check_token', $responseBody['pay_token']);
                            Session::save();
                            return redirect($responseBody['payment_url']);
                        } else {
                            return response()->json(['error' => 'Payment request failed']);
                        }
                    } catch (\Exception $e) {
                        return response()->json(['error' => $e->getMessage()]);
                    }
                }
            } 
            else if ($cart['wallet_cart_order']['payment_method'] == 'phonepe') {
                  $phonepe_enable   = $cart['wallet_cart_order']['phonepe_enable'] ?? false;
            $isSandbox        = $cart['wallet_cart_order']['phonepe_isSandbox'] === 'true' || $cart['wallet_cart_order']['phonepe_isSandbox'] === true;
            $merchantId       = $cart['wallet_cart_order']['phonepe_merchantId'] ?? '';
            $saltKey          = $cart['wallet_cart_order']['phonepe_saltKey'] ?? '';   // ← Changed here
            $saltIndex        = $cart['wallet_cart_order']['phonepe_saltIndex'] ?? '1';
            $total_pay        = $cart['wallet_cart_order']['total_pay'];

            if (!$phonepe_enable || empty($merchantId) || empty($saltKey)) {
                return redirect()->route('wallet.index')
                    ->with('payment_error', 'PhonePe is not properly configured. Check Merchant ID and Salt Key.');
            }

            $merchantTransactionId = 'MT' . Str::random(12);
            Session::put('phonepe_merchant_transaction_id', $merchantTransactionId);
            Session::save();

            $payloadArray = [
                'merchantId'            => $merchantId,
                'merchantTransactionId' => $merchantTransactionId,
                'merchantUserId'        => $user->firebase_uid ?? Auth::id(),
                'amount'                => (int)($total_pay * 100),   // in paise
                'redirectUrl'           => route('wallet.success') . '?phonepe_token=' . $merchantTransactionId,
                'callbackUrl'           => route('wallet.success') . '?phonepe_token=' . $merchantTransactionId,
                'paymentInstrument'     => [
                    'type' => 'PAY_PAGE'
                ]
            ];

            $payload   = base64_encode(json_encode($payloadArray));
            $checksum  = hash('sha256', $payload . '/pg/v1/pay' . $saltKey) . '###' . $saltIndex;

            $url = $isSandbox
                ? 'https://api-preprod.phonepe.com/apis/hermes/pg/v1/pay'
                : 'https://api.phonepe.com/apis/hermes/pg/v1/pay';

            try {
                $client = new Client();
                $response = $client->post($url, [
                    'headers' => [
                        'Content-Type'   => 'application/json',
                        'X-VERIFY'       => $checksum,
                        'X-MERCHANT-ID'  => $merchantId,
                    ],
                    'json' => ['request' => $payload]
                ]);

                $result = json_decode($response->getBody(), true);

                if (isset($result['success']) && $result['success'] === true && !empty($result['data']['instrumentResponse']['redirectInfo']['url'])) {
                    return redirect($result['data']['instrumentResponse']['redirectInfo']['url']);
                }

                throw new \Exception($result['message'] ?? json_encode($result));
            } catch (\Exception $e) {
                Session::put('payment_error', 'PhonePe Error: ' . $e->getMessage());
                return redirect()->route('wallet.index');
            }
                   
                
            }
            else if($cart['wallet_cart_order']['payment_method']=='cashfree'){
                $cashfree_clientId     = $cart['wallet_cart_order']['cashfree_clientId'];
                $cashfree_clientSecret = $cart['wallet_cart_order']['cashfree_clientSecret'];
                $cashfree_isSandbox    = $cart['wallet_cart_order']['cashfree_isSandbox'];

                $authorName = $cart['wallet_cart_order']['authorName'] ?? Auth::user()->name ?? 'User';
                $email      = Auth::user()->email ?? 'noemail@example.com';

                $phone = Auth::user()->phone ?? '9999999999';   // ← fallback for testing; in production, make it required!

                // Optional: Basic validation (Cashfree expects 10-digit number for INR)
                if (!preg_match('/^\d{10}$/', $phone)) {
                    $phone = '9999999999'; // or return error: Session::put('payment_error', 'Invalid phone number for Cashfree');
                }

                $total_pay  = $cart['wallet_cart_order']['total_pay'];
                $currency   = 'INR';

                if (!empty($cashfree_clientId) && !empty($cashfree_clientSecret)) {
                    $baseUrl = ($cashfree_isSandbox == "true" || $cashfree_isSandbox === true)
                        ? "https://sandbox.cashfree.com/pg/links"
                        : "https://api.cashfree.com/pg/links";

                    $token = uniqid('cf_');
                    $success_url = route('wallet.success') . '?cashfree_token=' . $token;

                    Session::put('cashfree_payment_token', $token);
                    Session::save();

                    $payload = [
                        'link_id'           => $token,
                        'link_amount'       => (float)$total_pay,
                        'link_currency'     => strtoupper($currency),
                        'link_purpose'      => 'Wallet Topup',
                        'customer_details'  => [
                            'customer_name'  => $authorName,
                            'customer_email' => $email,
                            'customer_phone' => $phone,           // ← THIS WAS MISSING – ADD IT!
                        ],
                        'link_success_url'  => $success_url,
                        'link_meta'=>['return_url' => $success_url], // ← some versions of Cashfree require this too
                        'link_expiry_time'  => now()->addMinutes(30)->toIso8601String(),
                    ];

                    try {
                        $client = new Client();
                        $response = $client->post($baseUrl, [
                            'headers' => [
                                'x-client-id'     => $cashfree_clientId,
                                'x-client-secret' => $cashfree_clientSecret,
                                'x-api-version'   => '2025-01-01',   // keep this
                                'Content-Type'    => 'application/json',
                                'Accept'          => 'application/json',
                            ],
                            'body' => json_encode($payload),
                            // 'verify' => false,   // remove in production
                        ]);

                        $result = json_decode($response->getBody(), true);

                        if (isset($result['link_url']) && $result['link_url']) {
                            return redirect($result['link_url']);
                        }

                        Session::put('payment_error', 'Cashfree link creation failed: ' . json_encode($result));
                        return redirect()->route('wallet.index');

                    } catch (\GuzzleHttp\Exception\ClientException $e) {
                        $responseBody = $e->hasResponse() ? (string) $e->getResponse()->getBody() : '';
                        Session::put('payment_error', 'Cashfree Client Error: ' . $responseBody);
                        return redirect()->route('wallet.index');
                    } catch (\Exception $e) {
                        Session::put('payment_error', 'Cashfree Error: ' . $e->getMessage());
                        return redirect()->route('wallet.index');
                    }
                }

                Session::put('payment_error', 'Cashfree credentials missing or invalid');
                return redirect()->route('wallet.index');
            }
             else if ($cart['wallet_cart_order']['payment_method'] === 'instamojo') {

                $isSandbox     = $cart['wallet_cart_order']['instamojo_isSandbox'] ;
                $clientId      = $cart['wallet_cart_order']['instamojo_clientId']     ?? '';
                $clientSecret  = $cart['wallet_cart_order']['instamojo_clientSecret'] ?? '';

                if (empty($clientId) || empty($clientSecret)) {
                    return redirect()->route('wallet.index')
                        ->with('payment_error', 'Instamojo credentials are missing or invalid.');
                }

                $baseUrl = $isSandbox
                    ? 'https://test.instamojo.com/v2/'
                    : 'https://api.instamojo.com/v2/';
                    //dd($baseUrl);

                $amount       = (float) ($cart['wallet_cart_order']['total_pay'] ?? 0);
                $currency     = 'INR';

                if ($currency !== 'INR') {
                    return redirect()->route('wallet.index')
                        ->with('payment_error', 'Instamojo currently supports only INR currency.');
                }

                if ($amount < 1) {
                    return redirect()->route('wallet.index')
                        ->with('payment_error', 'Amount must be at least ₹1.');
                }

                $buyerName  = $cart['wallet_cart_order']['buyer_name']  ?? Auth::user()->name  ?? 'Guest';
                $buyerEmail = $cart['wallet_cart_order']['buyer_email'] ?? Auth::user()->email ?? 'no-reply@example.com';
                $buyerPhone = $cart['wallet_cart_order']['buyer_phone'] ?? '9999999999';

                $payload = [
                    'purpose'                 => 'Wallet Top-up - ' . date('Y-m-d H:i:s'),
                    'amount'                  => $amount,
                    'currency'                => $currency,
                    'buyer_name'              => $buyerName,
                    'email'                   => $buyerEmail,
                    'phone'                   => $buyerPhone,
                    'send_email'              => true,
                    'send_sms'                => true,
                    'allow_repeated_payments' => false,
                    'redirect_url'            => route('wallet.success') . '?im_request=' . urlencode($buyerEmail . '|' . time()),
                ];

                $client = new \GuzzleHttp\Client();

                try {
                    // Step 1: Get OAuth2 access token (client credentials grant)
                    $tokenResp = $client->post($baseUrl . 'oauth2/token/', [
                        'form_params' => [
                            'grant_type'    => 'client_credentials',
                            'client_id'     => $clientId,
                            'client_secret' => $clientSecret,
                        ],
                        'timeout' => 15,
                    ]);

                    $tokenData = json_decode($tokenResp->getBody(), true);
                    $accessToken = $tokenData['access_token'] ?? null;

                    if (!$accessToken) {
                        throw new \Exception('Failed to obtain Instamojo access token');
                    }

                    // Step 2: Create Payment Request
                    $prResp = $client->post($baseUrl . 'payment-requests/', [
                        'headers' => [
                            'Authorization' => 'Bearer ' . $accessToken,
                            'Content-Type'  => 'application/json',
                        ],
                        'json'    => $payload,
                        'timeout' => 15,
                    ]);

                    $result = json_decode($prResp->getBody(), true);

                    $paymentUrl     = $result['payment_request']['longurl']     ?? null;
                    $requestId      = $result['payment_request']['id']          ?? null;

                    if (!$paymentUrl || !$requestId) {
                        throw new \Exception('No payment URL received from Instamojo');
                    }

                    // Store for basic redirect validation
                    Session::put('instamojo_request_id', $requestId);
                    Session::put('instamojo_redirect_hash', md5($requestId . Auth::id()));

                    return redirect($paymentUrl);

                } catch (\GuzzleHttp\Exception\RequestException $e) {
                    $errorBody = $e->hasResponse() ? (string) $e->getResponse()->getBody() : '';
                    \Log::error('Instamojo API Error: ' . $e->getMessage() . ' | ' . $errorBody);
                    return redirect()->route('wallet.index')
                        ->with('payment_error', 'Instamojo payment could not be initialized. Please try again.');
                } catch (\Exception $e) {
                    return redirect()->route('wallet.index')
                        ->with('payment_error', 'Unable to initialize payment, credentials are invalid or not authorized. Please check credentials, environment (sandbox/live), and account region.');
                }
            }
            else if ($cart['wallet_cart_order']['payment_method'] == 'foloosi') {
                $foloosi_merchantKey = $cart['wallet_cart_order']['foloosi_merchantKey'];
                $total_pay = $cart['wallet_cart_order']['total_pay'];
                $currencyCode = $cart['wallet_cart_order']['currencyData']['code'] ?? 'AED';

                $token = uniqid('folo_');
                $success_url = route('wallet.success') . '?foloosi_token=' . $token;

                if (!$foloosi_merchantKey) {
                    return redirect()->route('wallet.index')
                        ->with('payment_error', 'Foloosi merchant key is missing or invalid.');
                }

                Session::put('foloosi_payment_token', $token);
                Session::save();

                $client = new Client();
                $payload = [
                    'currency'                  => $currencyCode,
                    'transaction_amount'        => (float) $total_pay,
                    'customer_name'             => Auth::user()->name ?? 'User',
                    'site_return_url'           => $success_url,
                    'customer_unique_identifier' => $user->firebase_uid ?? Auth::id(),
                    'billing_country'           => 'IN',
                    'billing_postal_code'       => '364001',
                    'billing_state'             => 'Gujarat',
                    'customer_city'             => 'Bhavnagar',
                    'customer_address'          => 'User Address',
                    'customer_mobile'           => Auth::user()->phone ?? '971123456789',
                    'customer_email'            => Auth::user()->email,
                    'description'               => 'Wallet Top Up',
                    'partner_unique_reference'  => $token,
                ];

                try {
                    $response = $client->post('https://api.foloosi.com/aggregatorapi/web/initialize-setup', [
                        'headers' => [
                            'Content-Type' => 'application/json',
                            'secret_key'   => $foloosi_merchantKey,
                        ],
                        'json' => $payload,
                    ]);

                    $result = json_decode($response->getBody(), true);

                    if (isset($result['data']['reference_token'])) {
                        $reference_token = $result['data']['reference_token'];
                        Session::put('foloosi_reference_token', $reference_token);

                        $formatted_price = $cart['wallet_cart_order']['currencyData']['symbol'] .
                                        number_format($total_pay, $cart['wallet_cart_order']['currencyData']['decimalDigits'] ?? 2);

                        return view('wallet.foloosi', [
                            'is_checkout' => 1,
                            'cart' => $cart,
                            'id' => $user->firebase_uid,
                            'email' => $email,
                            'authorName' => $cart['wallet_cart_order']['authorName'] ?? Auth::user()->name ?? 'User',
                            'amount' => $total_pay,
                            'currency' => $currencyCode,
                            'foloosi_merchantKey' => $foloosi_merchantKey,
                            'wallet_cart_order' => $cart['wallet_cart_order'],
                            'formatted_price' => $formatted_price,
                        ]);
                    }
                } catch (\Exception $e) {
                    Session::put('payment_error', 'Foloosi initialization failed: ' . $e->getMessage());
                    return redirect()->route('wallet.index');
                }
            }
            else if ($cart['wallet_cart_order']['payment_method'] == 'paymongo') {
                $paymongoSecretKey     = $cart['wallet_cart_order']['paymongoSecretKey'] ?? '';
                $paymongoIsSandbox     = $cart['wallet_cart_order']['paymongoIsSandbox'] ?? true;
                $total_pay             = $cart['wallet_cart_order']['total_pay'];
                $currencyCode          = $cart['wallet_cart_order']['currencyData']['code'] ?? 'PHP';

                if(empty($paymongoSecretKey)) {
                    return redirect()->route('wallet.index')
                        ->with('payment_error', 'PayMongo secret key is missing or invalid.');
                }

                $authorName = $cart['wallet_cart_order']['authorName'] ?? Auth::user()->name ?? 'User';
                $formatted_price = $cart['wallet_cart_order']['currencyData']['symbol'] .
                                number_format($total_pay, $cart['wallet_cart_order']['currencyData']['decimalDigits']);

                return view('wallet.paymongo', [
                    'is_checkout'       => 1,
                    'cart'              => $cart,
                    'id'                => $user->firebase_uid,
                    'email'             => $email,
                    'authorName'        => $authorName,
                    'amount'            => $total_pay,
                    'paymongoSecretKey' => $paymongoSecretKey,
                    'paymongoIsSandbox' => $paymongoIsSandbox,
                    'currency'          => $currencyCode,
                    'wallet_cart_order' => $cart['wallet_cart_order'],
                    'formatted_price'   => $formatted_price
                ]);
            }
             else if ($cart['wallet_cart_order']['payment_method'] == 'mtnmomo') {
                $mtnmomo_enable     = $cart['wallet_cart_order']['mtnmomo_enable']   ?? false;
                $mtnmomo_isSandbox  = $cart['wallet_cart_order']['mtnmomo_isSandbox'] ?? true;
                $mtnmomo_primaryKey = $cart['wallet_cart_order']['mtnmomo_primaryKey'] ?? '';
                $mtnmomo_callback   = $cart['wallet_cart_order']['mtnmomo_callback'] ?? '';

                if (!$mtnmomo_enable || empty($mtnmomo_primaryKey)) {
                    return redirect()->route('wallet.index')
                        ->with('payment_error', 'MTN MoMo is not properly configured.');
                }

                $cart['wallet_cart_order']['mtnmomo'] = [
                    'enable'        => $mtnmomo_enable,
                    'isSandbox'     => $mtnmomo_isSandbox,
                    'primaryKey'    => $mtnmomo_primaryKey,
                    'callbackUrl'   => $mtnmomo_callback,
                    // secondaryKey if needed later
                ];

                Session::put('wallet_cart', $cart);
                Session::save();

                return redirect()->route('wallet.mtnmomo', ['id' => $user->firebase_uid]);
            }
            else if ($cart['wallet_cart_order']['payment_method'] == 'mercadopago') {
                
                    $currency = 'USD';
                    if (@$cart['wallet_cart_order']['currencyData']['code']) {
                        $currency = $cart['wallet_cart_order']['currencyData']['code'];
                    }
                    $mercadopago_public_key = $cart['wallet_cart_order']['mercadopago_public_key'];
                    $mercadopago_access_token = $cart['wallet_cart_order']['mercadopago_access_token'];
                    $mercadopago_isSandbox = $cart['wallet_cart_order']['mercadopago_isSandbox'];
                    $mercadopago_isEnabled = $cart['wallet_cart_order']['mercadopago_isEnabled'];
                    // $id = $cart['wallet_cart_order']['id'];
                    $total_pay = $cart['wallet_cart_order']['total_pay'];
                    // $items['title'] = $id;
                    $items['quantity'] = 1;
                    $items['unit_price'] = floatval($total_pay);
                    $fields[] = $items;
                    $item['items'] = $fields;
                    $item['back_urls']['failure'] = route('wallet.pay');
                    $item['back_urls']['pending'] = route('wallet-notify');
                    $item['back_urls']['success'] = route('wallet.success');
                    $item['auto_return'] = 'all';
                    Session::put('mercadopago_pay', 1);
                    Session::save();
                    $url = 'https://api.mercadopago.com/checkout/preferences';
                    $data = ['Accept: application/json', 'Authorization:Bearer ' . $mercadopago_access_token];
                    $post_data = json_encode($item);
                    $ch = curl_init($url);
                    curl_setopt($ch, CURLOPT_POST, 1);
                    curl_setopt($ch, CURLOPT_POSTFIELDS, $post_data);
                    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json', 'Authorization:Bearer ' . $mercadopago_access_token]);
                    $response = curl_exec($ch);
                    if ($response === false) {
                        $error = curl_error($ch);
                        curl_close($ch);
                        Session::put('payment_error', 'Unable to initialize payment, credentials are invalid or not authorized. Please check credentials, environment (sandbox/live), and account region.');
                        return redirect()->route('wallet.index');
                    }
                    curl_close($ch);
                    $mercadopago = json_decode($response);
                    if (!isset($mercadopago->id)) {
                        Session::put('payment_error', 'Unable to initialize payment, credentials are invalid or not authorized. Please check credentials, environment (sandbox/live), and account region.');
                        return redirect()->route('wallet.index');
                    }
                    Session::put('mercadopago_preference_id', $mercadopago->id);
                    Session::save();
                    $authorName = $cart['wallet_cart_order']['authorName'];
                    $total_pay = $cart['wallet_cart_order']['total_pay'];
                    if ($mercadopago_isSandbox == 'true') {
                        $payment_url = $mercadopago->sandbox_init_point;
                    } else {
                        $payment_url = $mercadopago->init_point;
                    }
                    echo "<script>
                        location.href = '" . $payment_url . "';
                    </script>";
                    exit();
            }  
            else if ($cart['wallet_cart_order']['payment_method'] == 'stripe') {                
                $stripeKey = $cart['wallet_cart_order']['stripeKey'];
                $stripeSecret = $cart['wallet_cart_order']['stripeSecret'];
                $authorName = $cart['wallet_cart_order']['authorName'];
                $total_pay = $cart['wallet_cart_order']['total_pay'];
                $address_line1 = $cart['wallet_cart_order']['address_line1'];
                $address_line2 = $cart['wallet_cart_order']['address_line2'];
                $address_zipcode = $cart['wallet_cart_order']['address_zipcode'];
                $address_city = $cart['wallet_cart_order']['address_city'];
                $address_country = $cart['wallet_cart_order']['address_country'];
                $stripeSecret = $cart['wallet_cart_order']['stripeSecret'];
                $stripeKey = $cart['wallet_cart_order']['stripeKey'];
                $isStripeSandboxEnabled = $cart['wallet_cart_order']['isStripeSandboxEnabled'];
                $authorName = $cart['wallet_cart_order']['authorName'];
                $total_pay = $cart['wallet_cart_order']['total_pay'];
                $formatted_price =  $cart['wallet_cart_order']['currencyData']['symbol'].number_format($total_pay,$cart['wallet_cart_order']['currencyData']['decimalDigits']) ;
                $amount = 0;
                return view('wallet.stripe', ['is_checkout' => 1, 'cart' => $cart, 'id' => $user->firebase_uid, 'email' => $email, 'authorName' => $authorName, 'amount' => $total_pay, 'stripeSecret' => $stripeSecret, 'stripeKey' => $stripeKey, 'wallet_cart_order' => $cart['wallet_cart_order'], 'formatted_price' => $formatted_price]);
            } else if ($cart['wallet_cart_order']['payment_method'] == 'paypal') {
                $paypalKey = $cart['wallet_cart_order']['paypalKey'];
                $paypalSecret = $cart['wallet_cart_order']['paypalSecret'];
                $authorName = $cart['wallet_cart_order']['authorName'];
                $total_pay = $cart['wallet_cart_order']['total_pay'];
                $address_line1 = $cart['wallet_cart_order']['address_line1'];
                $address_line2 = $cart['wallet_cart_order']['address_line2'];
                $address_zipcode = $cart['wallet_cart_order']['address_zipcode'];
                $address_city = $cart['wallet_cart_order']['address_city'];
                $address_country = $cart['wallet_cart_order']['address_country'];
                $paypalSecret = $cart['wallet_cart_order']['paypalSecret'];
                $paypalKey = $cart['wallet_cart_order']['paypalKey'];
                $ispaypalSandboxEnabled = $cart['wallet_cart_order']['ispaypalSandboxEnabled'];
                $authorName = $cart['wallet_cart_order']['authorName'];
                $total_pay = $cart['wallet_cart_order']['total_pay'];
                $amount = 0;
                $formatted_price =  $cart['wallet_cart_order']['currencyData']['symbol'].number_format($total_pay,$cart['wallet_cart_order']['currencyData']['decimalDigits']) ;
                return view('wallet.paypal', ['is_checkout' => 1, 'cart' => $cart, 'id' => $user->firebase_uid, 'email' => $email, 'authorName' => $authorName, 'amount' => $total_pay, 'paypalSecret' => $paypalSecret, 'paypalKey' => $paypalKey, 'wallet_cart_order' => $cart['wallet_cart_order'], 'formatted_price' => $formatted_price]);
            }
        } else {
            return redirect()->route('wallet.index');
        }
    }
    public function mtnmomo(Request $request)
    {
        $cart = Session::get('wallet_cart', []);

        if (empty($cart['wallet_cart_order'])) {
            return redirect()->route('wallet.index')
                ->with('payment_error', 'No active wallet top-up session found.');
        }

        $settings = $cart['wallet_cart_order']['mtnmomo'] ?? [];

        if (empty($settings['enable']) || !$settings['enable']) {
            return redirect()->route('wallet.index')
                ->with('payment_error', 'MTN MoMo is not enabled.');
        }

        $amount     = (float) $cart['wallet_cart_order']['total_pay'];
        $currency   = 'EUR'; // adjust per country
        $user       = Auth::user();
        $email      = $user->email;

        $formatted  = $cart['wallet_cart_order']['currencyData']['symbol'] .
                    number_format($amount, $cart['wallet_cart_order']['currencyData']['decimalDigits'] ?? 2);

        // We will get phone number in blade → then call requestToPay
        return view('wallet.mtnmomo', compact(
            'cart',
            'amount',
            'currency',
            'formatted',
            'email',
            'settings'
        ));
    }

    public function mtnmomoRequestPayment(Request $request)
    {
        $request->validate([
            'phone' => 'required|string|min:8|max:15', // MSISDN without +
        ]);

        $cart = Session::get('wallet_cart', []);

        if (empty($cart['wallet_cart_order'])) {
           return redirect()->route('wallet.index');
        }
       
        $settings = $cart['wallet_cart_order']['mtnmomo'] ?? [];
        $amount   = (float) $cart['wallet_cart_order']['total_pay'];
        $currency = 'EUR';

        $phone = trim($request->phone);
        if (str_starts_with($phone, '+')) {
            $phone = substr($phone, 1);
        }

        try {
            $baseUrl = $settings['isSandbox'] ? 'https://sandbox.momodeveloper.mtn.com' : 'https://proxy.momoapi.mtn.com';

            $client = new Client(['timeout' => 30, 'verify' => false]); // remove verify=false in production!

            // ── 1. Create API User (only once per session or store if you want persistent)
            $apiUserRef = (string) Str::uuid();
            Session::put('mtnmomo_apiuser_ref', $apiUserRef);

            $response = $client->post("{$baseUrl}/v1_0/apiuser", [
                'headers' => [
                    'X-Reference-Id'          => $apiUserRef,
                    'Ocp-Apim-Subscription-Key' => $settings['primaryKey'],
                    'Content-Type'            => 'application/json',
                ],
                'json' => [
                    'providerCallbackHost' => $settings['callbackUrl'] ?: url('/'), // must be valid URL
                ]
            ]);

            if ($response->getStatusCode() !== 201) {
                throw new \Exception('Failed to create API User');
            }

            // ── 2. Get API Key
            $apiKeyResp = $client->post("{$baseUrl}/v1_0/apiuser/{$apiUserRef}/apikey", [
                'headers' => [
                    'Ocp-Apim-Subscription-Key' => $settings['primaryKey'],
                ]
            ]);

            $apiKeyData = json_decode($apiKeyResp->getBody(), true);
            $apiKey = $apiKeyData['apiKey'] ?? null;

            if (!$apiKey) {
                throw new \Exception('Failed to retrieve API Key');
            }

            // ── 3. Get OAuth Token
            $basic = base64_encode("{$apiUserRef}:{$apiKey}");
            $tokenResp = $client->post("{$baseUrl}/collection/token/", [
                'headers' => [
                    'Authorization'             => "Basic {$basic}",
                    'Ocp-Apim-Subscription-Key' => $settings['primaryKey'],
                ]
            ]);

            $tokenData  = json_decode($tokenResp->getBody(), true);
            $accessToken = $tokenData['access_token'] ?? null;

            if (!$accessToken) {
                throw new \Exception('Failed to get access token');
            }

            Session::put('mtnmomo_access_token', $accessToken);
            Session::put('mtnmomo_target_env', $settings['isSandbox'] ? 'sandbox' : ($settings['targetEnvironment'] ?? 'mtnuganda')); // ← very important!

            // ── 4. Request to Pay
            $requestRef = (string) Str::uuid();
            Session::put('mtnmomo_request_ref', $requestRef);

            $payload = [
                "amount"      => (string) $amount,
                "currency"    => $currency,
                "externalId"  => 'wallet-topup-' . time(),
                "payer"       => [
                    "partyIdType" => "MSISDN",
                    "partyId"     => $phone
                ],
                "payerMessage"=> "Wallet Top Up - " . config('app.name'),
                "payeeNote"   => "Wallet Top Up"
            ];

            $r2pResp = $client->post("{$baseUrl}/collection/v1_0/requesttopay", [
                'headers' => [
                    'X-Reference-Id'            => $requestRef,
                    'X-Target-Environment'      => Session::get('mtnmomo_target_env'),
                    'Ocp-Apim-Subscription-Key' => $settings['primaryKey'],
                    'Authorization'             => "Bearer {$accessToken}",
                    'Content-Type'              => 'application/json',
                ],
                'json' => $payload
            ]);

            if ($r2pResp->getStatusCode() !== 202) {
                $errorBody = json_decode($r2pResp->getBody(), true);
                throw new \Exception($errorBody['message'] ?? 'Request to Pay failed');
            }

            Session::put('mtnmomo_poll_start', now()->timestamp);

            return response()->json([
                'success' => true,
                'message' => 'Payment request sent. Please approve in your MTN MoMo app.',
                'reference' => $requestRef,
                'returned_amount' => $amount,

            ]);

        } catch (RequestException $e) {
            $response = $e->hasResponse() ? $e->getResponse()->getBody()->getContents() : $e->getMessage();
            Session::put('payment_error','MTN MoMo Request Error: ' . $response);
            return response()->json([
                'success' => false,
                'message' => 'Payment initiation failed. ' . ($e->getMessage())
            ], 422);
        } catch (\Exception $e) {
            Session::put('payment_error','MTN MoMo General Error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function mtnmomoCheckStatus(Request $request)
{
    $ref = $request->input('reference');
    if (!$ref || Session::get('mtnmomo_request_ref') !== $ref) {
        \Log::warning('MTN MoMo polling - Invalid reference', ['ref' => $ref]);
        return response()->json(['success' => false, 'message' => 'Invalid reference']);
    }

    $cart = Session::get('wallet_cart', []);
    $settings = $cart['wallet_cart_order']['mtnmomo'] ?? [];

    $baseUrl   = $settings['isSandbox'] ? 'https://sandbox.momodeveloper.mtn.com' : 'https://proxy.momoapi.mtn.com';
    $token     = Session::get('mtnmomo_access_token');
    $targetEnv = Session::get('mtnmomo_target_env');

    if (!$token || !$targetEnv) {
        \Log::error('MTN MoMo polling - Session expired', ['token' => $token ? 'exists' : 'missing', 'env' => $targetEnv]);
        return response()->json(['success' => false, 'message' => 'Session expired – please try again']);
    }

    try {
        $client = new Client(['timeout' => 15]);

        $resp = $client->get("{$baseUrl}/collection/v1_0/requesttopay/{$ref}", [
            'headers' => [
                'Ocp-Apim-Subscription-Key' => $settings['primaryKey'],
                'X-Target-Environment'      => $targetEnv,
                'Authorization'             => "Bearer {$token}",
            ]
        ]);

        $body = json_decode($resp->getBody(), true);
        $status = strtoupper($body['status'] ?? 'UNKNOWN');

        // ← Debug: Log EVERY status we get from MTN
        \Log::info('MTN MoMo polling response', [
            'reference' => $ref,
            'http_code' => $resp->getStatusCode(),
            'status'    => $status,
            'full_body' => $body
        ]);

        if ($status === 'SUCCESSFUL') {
            $cart['payment_status'] = true;
            Session::put('wallet_cart', $cart);
            Session::put('success', 'Wallet topped up successfully via MTN MoMo');
            Session::save();

            return response()->json([
                'success' => true,
                'status'  => 'SUCCESS',
                'redirect' => route('wallet.success')
            ]);
        }

        if (in_array($status, ['FAILED', 'REJECTED', 'EXPIRED', 'CANCELLED'])) {
            return response()->json([
                'success' => false,
                'status'  => $status,
                'message' => 'Payment ' . $status
            ]);
        }

        // Still pending / processing
        return response()->json([
            'success' => true,
            'status'  => 'PENDING'
        ]);

    } catch (\Exception $e) {
        \Log::error('MTN MoMo Status Check Failed', [
            'error' => $e->getMessage(),
            'ref'   => $ref
        ]);
        return response()->json([
            'success' => false,
            'message' => 'Status check failed: ' . $e->getMessage()
        ], 500);
    }
}
    public function processPayMongoPayment(Request $request)
    {
        $input = $request->all();
        $cart  = Session::get('wallet_cart', []);

        if (empty($cart['wallet_cart_order']) || empty($input['card_number'])) {
            return response()->json(['status' => false, 'message' => 'Missing card information'], 400);
        }

        $secretKey   = $cart['wallet_cart_order']['paymongoSecretKey'];
        $amountCents = (int) round($cart['wallet_cart_order']['total_pay'] * 100);
        $currency    = strtoupper($cart['wallet_cart_order']['currencyData']['code'] ?? 'PHP');
        $email       = Auth::user()->email;
        $name        = $input['name'] ?? Auth::user()->name ?? 'Customer';

        $client   = new \GuzzleHttp\Client();
        $baseUrl  = 'https://api.paymongo.com/v1/';

        try {
            // 1. Create Payment Method (card)
            $pmRes = $client->post($baseUrl . 'payment_methods', [
                'auth'  => [$secretKey, ''],
                'json'  => [
                    'data' => [
                        'attributes' => [
                            'type'    => 'card',
                            'details' => [
                                'card_number' => str_replace(' ', '', $input['card_number']),
                                'exp_month'   => (int) $input['exp_month'],
                                'exp_year'    => (int) $input['exp_year'],
                                'cvc'         => $input['cvc'],
                            ],
                            'billing' => [
                                'name'  => $name,
                                'email' => $email,
                            ]
                        ]
                    ]
                ]
            ]);

            $pmBody = json_decode($pmRes->getBody(), true);
            $pmId   = $pmBody['data']['id'] ?? null;

            if (!$pmId) {
                throw new \Exception('Failed to create payment method');
            }

            // 2. Create Payment Intent
            $intentRes = $client->post($baseUrl . 'payment_intents', [
                'auth'  => [$secretKey, ''],
                'json'  => [
                    'data' => [
                        'attributes' => [
                            'amount'                 => $amountCents,
                            'currency'               => $currency,
                            'payment_method_allowed' => ['card'],
                            'payment_method_options' => [
                                'card' => ['request_three_d_secure' => 'any']
                            ],
                            'description'            => 'Wallet Top-up - ' . $email,
                            'return_url'             => route('wallet.success') . '?pm_token=' . uniqid('pm_')
                        ]
                    ]
                ]
            ]);

            $intentBody = json_decode($intentRes->getBody(), true);
            $intentId   = $intentBody['data']['id'];
            $clientKey  = $intentBody['data']['attributes']['client_key'];

            // 3. Attach Payment Method → triggers 3DS if needed
            $attachRes = $client->post($baseUrl . "payment_intents/{$intentId}/attach", [
                'auth'  => [$secretKey, ''],
                'json'  => [
                    'data' => [
                        'attributes' => [
                            'payment_method' => $pmId,
                            'client_key'     => $clientKey,
                            'redirect'       => ['return_url' => route('wallet.success') . '?pm_token=' . uniqid('pm_')]
                        ]
                    ]
                ]
            ]);

            $attachBody = json_decode($attachRes->getBody(), true);
            $status     = $attachBody['data']['attributes']['status'] ?? 'unknown';

            if ($status === 'succeeded') {
                $cart['payment_status'] = true;
                Session::put('wallet_cart', $cart);
                Session::put('success', 'PayMongo payment successful');
                Session::save();

                return response()->json(['status' => true, 'message' => 'success']);
            }

            if ($status === 'awaiting_next_action') {
                $nextAction = $attachBody['data']['attributes']['next_action'] ?? [];
                if (isset($nextAction['redirect']['url'])) {
                    // Store token for success validation
                    Session::put('paymongo_payment_token', $nextAction['redirect']['return_url'] ? substr(parse_url($nextAction['redirect']['return_url'], PHP_URL_QUERY), 9) : uniqid('pm_'));
                    Session::save();

                    return response()->json([
                        'status'   => true,
                        'redirect' => $nextAction['redirect']['url']
                    ]);
                }
            }

            throw new \Exception($attachBody['errors'][0]['detail'] ?? 'Payment failed');

        } catch (\GuzzleHttp\Exception\ClientException $e) {
            $errorBody = json_decode($e->hasResponse() ? $e->getResponse()->getBody() : '{}', true);
            return redirect()->route('wallet.index')
                        ->with('payment_error', 'PayMongo payment failed: ' . ($errorBody['errors'][0]['detail'] ?? $e->getMessage()));
        } catch (\Exception $e) {
            return redirect()->route('wallet.index')
                        ->with('payment_error', 'PayMongo payment failed: ' . $e->getMessage());
        }
    }
    public function razorpaypayment(Request $request)
    {
        $input = $request->all();
        $email = Auth::user()->email;
        $user = User::where('email', $email)->first();
        $cart = Session::get('wallet_cart', []);
        $api_secret = $cart['wallet_cart_order']['razorpaySecret'];
        $api_key = $cart['wallet_cart_order']['razorpayKey'];
        $api = new Api($api_key, $api_secret);
        $payment = $api->payment->fetch($input['razorpay_payment_id']);
        if (count($input) && !empty($input['razorpay_payment_id'])) {
            try {
                $response = $api->payment->fetch($input['razorpay_payment_id'])->capture(array('amount' => $payment['amount']));
                $cart['payment_status'] = true;
                Session::put('wallet_cart', $cart);
                Session::save();
            } catch (Exception $e) {
                return $e->getMessage();
                Session::put('error', $e->getMessage());
                return redirect()->back();
            }
        }
        Session::put('success', 'Payment successful');
        return redirect()->route('wallet.success');
    }
    public function processStripePayment(Request $request)
    {
        $email = Auth::user()->email;
        $input = $request->all();
        $cart = Session::get('wallet_cart', []);
        // dd($input);
        if (@$cart['wallet_cart_order'] && $input['token_id']) {
            if ($cart['wallet_cart_order']['stripeKey'] && $cart['wallet_cart_order']['stripeSecret']) {
                $currency = "usd";
                if (@$cart['wallet_cart_order']['currency']) {
                    $currency = $cart['wallet_cart_order']['currency'];
                }
                $stripeSecret = $cart['wallet_cart_order']['stripeSecret'];
                $stripe = new \Stripe\StripeClient($stripeSecret);
                $name = $input['name'];
                $address_line1 = $input['address_line1'];
                $address_line2 = $input['address_line2'];
                $address_city = $input['address_city'];
                $address_state = $input['address_state'];
                $address_country = $input['address_country'];
                $address_zipcode = $input['address_zipcode'];
                $description = env('APP_NAME', 'Foodie') . ' Order';
                $amount = bcmul($cart['wallet_cart_order']['total_pay'], 100);
                try {
                    $charge = $stripe->paymentIntents->create([
                        'amount' => $amount,
                        'currency' => $currency,
                        'description' => $description,
                    ]);
                    $cart['payment_status'] = true;
                    Session::put('wallet_cart', $cart);
                    Session::put('success', 'Payment successful');
                    Session::save();
                    $res = array('status' => true, 'data' => $charge, 'message' => 'success');
                    echo json_encode($res);
                    exit;
                } catch (Exception $e) {
                    $cart['payment_status'] = false;
                    Session::put('wallet_cart', $cart);
                    Session::put('error', $e->getMessage());
                    Session::save();
                    $res = array('status' => false, 'message' => $e->getMessage());
                    echo json_encode($res);
                    exit;
                }
            }
        }
    }
    public function processPaypalPayment(Request $request)
    {
        $email = Auth::user()->email;
        $input = $request->all();
        $cart = Session::get('wallet_cart', []);
        if (@$cart['wallet_cart_order']) {
            if ($cart['wallet_cart_order']) {
                $cart['payment_status'] = true;
                Session::put('wallet_cart', $cart);
                Session::put('success', 'Payment successful');
                Session::save();
                $res = array('status' => true, 'data' => array(), 'message' => 'success');
                echo json_encode($res);
                exit;
            }
        }
        $cart['payment_status'] = false;
        Session::put('wallet_cart', $cart);
        Session::put('error', 'Faild Payment');
        Session::save();
        $res = array('status' => false, 'message' => 'Faild Payment');
        echo json_encode($res);
        exit;
    }
    private function getAccessToken($clientId,$clientSecret)
    {
        $authUrl = 'https://api.orange.com/oauth/v3/token'; 
        $client = new Client();
        try {
            $response = $client->post($authUrl, [
                'headers' => [
                    'Authorization' => 'Basic ' . base64_encode($clientId . ':' . $clientSecret),
                    'Content-Type' => 'application/x-www-form-urlencoded',
                ],
                'form_params' => [
                    'grant_type' => 'client_credentials',
                ],
            ]);
            $body = json_decode($response->getBody(), true);
            return $body['access_token'] ?? null;
        } catch (\Exception $e) {
            return $e->getMessage();
        }
    }
    public function success()
    {
        $cart = Session::get('wallet_cart', []);
        $email = Auth::user()->email;
        $user = User::where('email', $email)->first();
    
        if(isset($_GET['xendit_token'])){
            $xendit_payment=Session::get('xendit_payment_token');
            if($xendit_payment == $_GET['xendit_token']){
                $cart['payment_status']=true;
                Session::put('wallet_cart', $cart);
                Session::put('success', 'Payment successful');
                Session::save();
            }
        }
        /* if (isset($_GET['midtrans_token'])) {
            $midtrans_payment = Session::get('midtrans_payment_token');
            if ($midtrans_payment === $_GET['midtrans_token']) {
                $cart['payment_status']=true;
                Session::put('wallet_cart', $cart);
                Session::put('success', 'Payment successful');
                Session::save();
            }        
        } */
        if (isset($_GET['midtrans_token'])) {

            $midtrans_payment = Session::get('midtrans_payment_token');
            $midtransToken = explode('?', $_GET['midtrans_token'])[0];

            if ($midtrans_payment === $midtransToken) {
                $cart['payment_status'] = true;
                Session::put('wallet_cart', $cart);
                Session::put('success', 'Payment successful');
                Session::save();
            }
        }
        if (isset($_GET['orangepay_token'])) {
            $submittedToken = $_GET['orangepay_token'];
            $sessionToken   = Session::get('orangepay_payment_token');

            if ($sessionToken !== $submittedToken) {
                session()->flash('error', 'Invalid or expired payment token.');
                return redirect()->route('wallet.pay');
            }

            $payToken           = Session::get('orangepay_payment_check_token');
            $accessToken        = Session::get('orangepay_access_token');
            $isSandbox          = Session::get('orangepay_isSandbox');

            if (!$payToken || !$accessToken) {
                session()->flash('error', 'Payment verification data missing.');
                return redirect()->route('wallet.pay');
            }

            $statusUrl = $isSandbox
                ? 'https://api.orange.com/orange-money-webpay/dev/v1/transactionstatus'
                : 'https://api.orange.com/orange-money-webpay/cm/v1/transactionstatus';

            try {
                $client = new Client();

                $response = $client->post($statusUrl, [
                    'headers' => [
                        'Authorization' => 'Bearer ' . $accessToken,
                    ],
                    'form_params' => [              // ← this is the key change
                        'pay_token' => $payToken,
                    ],
                ]);

                $result = json_decode($response->getBody()->getContents(), true);

                if (isset($result['status']) && strtoupper($result['status']) === 'SUCCESS') {
                    $cart = Session::get('wallet_cart', []);
                    $cart['payment_status'] = true;
                    Session::put('wallet_cart', $cart);
                    Session::put('success', 'Payment completed successfully via Orange Money');
                    Session::save();

                    // Proceed to render success view
                } else {
                    $errorMsg = $result['message'] ?? $result['status'] ?? 'Unknown status';
                    session()->flash('error', 'Payment not successful: ' . $errorMsg);
                    return redirect()->route('wallet.index');
                }
            } catch (\GuzzleHttp\Exception\ClientException $e) {
                $responseBody = $e->hasResponse() ? (string) $e->getResponse()->getBody() : '';
                session()->flash('error', 'Orange verification failed: ' . $responseBody);
                return redirect()->route('wallet.index');
            } catch (\Exception $e) {
                session()->flash('error', 'Error contacting Orange: ' . $e->getMessage());
                return redirect()->route('wallet.index');
            }
        }
        if(isset($_GET['phonepe_token'])){
            $phonepe_payment=Session::get('phonepe_merchant_transaction_id');
            if($phonepe_payment == $_GET['phonepe_token']){
                $cart['payment_status']=true;
                Session::put('wallet_cart', $cart);
                Session::put('success', 'Payment successful');
                Session::save();
            }else{
                Session::put('payment_error', 'Invalid PhonePe token');
                return redirect()->route('wallet.index');
            }
        }
        
        if (isset($_GET['cashfree_token'])) {
            $sessionToken = Session::get('cashfree_payment_token');
            if ($sessionToken === $_GET['cashfree_token']) {
                $cart['payment_status'] = true;
                Session::put('wallet_cart', $cart);
                Session::put('success', 'Payment successful via Cashfree');
                Session::save();
            } else {
                Session::put('payment_error', 'Invalid Cashfree token');
                return redirect()->route('wallet.index');
            }
        }
        if (isset($_GET['payment_request_id'])) {

            $requestIdFromUrl = $_GET['payment_request_id'];
            $sessionRequestId = Session::get('instamojo_request_id');

            if ($requestIdFromUrl !== $sessionRequestId) {
                return redirect()->route('wallet.index')->with('payment_error', 'Invalid Instamojo payment request.');
            }

            $cart['payment_status'] = true;
            Session::put('wallet_cart', $cart);
            Session::put('success', 'Wallet topped up successfully via Instamojo');
            Session::save();
        }
        if (isset($_GET['pm_token'])) {
            $submittedToken = $_GET['pm_token'];
            $sessionToken   = Session::get('paymongo_payment_token');

            if ($sessionToken && $submittedToken === $sessionToken) {
                $cart = Session::get('wallet_cart', []);
                $cart['payment_status'] = true;
                Session::put('wallet_cart', $cart);
                Session::put('success', 'Payment successful via PayMongo');
                Session::forget('paymongo_payment_token'); // clean up
                Session::save();
                return view('wallet.success', ['cart' => $cart]);
            } else {
                Session::put('payment_error', 'Invalid PayMongo return token');
                Session::forget('paymongo_payment_token');
                return redirect()->route('wallet.index');
            }
        }
        if (isset($_GET['foloosi_token'])) {
            $sessionToken = Session::get('foloosi_payment_token');
            if ($sessionToken === $_GET['foloosi_token']) {
                $cart['payment_status'] = true;
                Session::put('wallet_cart', $cart);
                Session::put('success', 'Payment successful via Foloosi');
                Session::save();
            }
        }
        if (isset($_GET['mtnmomo_request_ref'])) {
            $submittedRef = $_GET['mtnmomo_request_ref'];
            $sessionRef   = Session::get('mtnmomo_request_ref');

            if ($submittedRef === $sessionRef) {
                $cart['payment_status'] = true;
                Session::put('wallet_cart', $cart);
                Session::put('success', 'Payment successful via MTN MoMo');
                Session::save();

                // Optional: Clean up session keys
                Session::forget('mtnmomo_request_ref');
                Session::forget('mtnmomo_access_token');
                Session::forget('mtnmomo_target_env');
            }
        }
        if (isset($_GET['token'])) {
            $payfast_payment = Session::get('payfast_payment_token');
            if ($payfast_payment == $_GET['token']) {
                $cart['payment_status'] = true;
                Session::put('wallet_cart', $cart);
                Session::put('success', 'Payment successful');
                Session::save();
            }
        }
        if (isset($_GET['reference'])) {
            $paystack_reference = Session::get('paystack_reference');
            $paystack_access_code = Session::get('paystack_access_code');
            if ($paystack_reference == $_GET['reference']) {
                $cart['payment_status'] = true;
                Session::put('wallet_cart', $cart);
                Session::put('success', 'Payment successful');
                Session::save();
            }
        }
        if (isset($_GET['transaction_id']) && isset($_GET['tx_ref']) && isset($_GET['status'])) {
            $flutterwave_pay_tx_ref = Session::get('flutterwave_pay_tx_ref');
            if ($_GET['status'] == 'successful' && $flutterwave_pay_tx_ref == $_GET['tx_ref']) {
                $cart['payment_status'] = true;
                Session::put('wallet_cart', $cart);
                Session::put('success', 'Payment successful');
                Session::save();
            } else {
                return redirect()->route('wallet.index');
            }
        }
        if (isset($_GET['preference_id']) && isset($_GET['payment_id']) && isset($_GET['status'])) {
            $mercadopago_preference_id = Session::get('mercadopago_preference_id');
            if ($_GET['status'] == 'approved' && $mercadopago_preference_id == $_GET['preference_id']) {
                $cart['payment_status'] = true;
                Session::put('wallet_cart', $cart);
                Session::put('success', 'Payment successful');
                Session::save();
            } else {
                return redirect()->route('wallet.index');
            }
        } 
        if(@$cart['wallet_cart_order']['payment_method'] && $cart['wallet_cart_order']['payment_method'] == "wallet"){
            $cart['payment_status'] = true;
            Session::put('wallet_cart', $cart);
            Session::put('success', 'Payment successful');
            Session::save();
        }
        $payment_method = (@$cart['wallet_cart_order']['payment_method']) ? $cart['wallet_cart_order']['payment_method'] : 'cod';
        return view('wallet.success', ['cart' => $cart, 'id' => $user->firebase_uid, 'email' => $email, 'payment_method' => $payment_method]);
    }
    public function notify()
    {
        if ($_POST) {
            $pfData = $_POST;
            if (@$pfData['payment_status']) {
                Session::put('payfast_payment', $pfData);
                Session::save();
            }
        }
    }
    
}
