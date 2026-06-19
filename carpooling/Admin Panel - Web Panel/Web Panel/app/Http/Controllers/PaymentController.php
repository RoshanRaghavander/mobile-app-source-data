<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Stripe\StripeClient;

class PaymentController extends Controller
{
    // Stripe - Create Payment Intent
    public function createStripePaymentIntent(Request $request)
    {
        $stripe = new \Stripe\StripeClient($request->stripeSecret);
        
        try {
            $intent = $stripe->paymentIntents->create([
                'amount' => $request->amount,
                'currency' => $request->currency ?? 'usd',
                'metadata' => [
                    'payment_id' => $request->paymentId,
                    'user_id' => $request->userId
                ]
            ]);
            
            return response()->json([
                'clientSecret' => $intent->client_secret
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 400);
        }
    }
    
    // PayPal - Create Order
    public function createPaypalOrder(Request $request)
    {
        $client = new \GuzzleHttp\Client();
        $auth = base64_encode(config('services.paypal.client_id').':'.config('services.paypal.secret'));
        
        try {
            // Get access token
            $response = $client->post(config('services.paypal.base_url').'/v1/oauth2/token', [
                'headers' => [
                    'Authorization' => 'Basic '.$auth,
                    'Content-Type' => 'application/x-www-form-urlencoded'
                ],
                'form_params' => ['grant_type' => 'client_credentials']
            ]);
            
            $token = json_decode($response->getBody())->access_token;
            
            // Create order
            $response = $client->post(config('services.paypal.base_url').'/v2/checkout/orders', [
                'headers' => [
                    'Authorization' => 'Bearer '.$token,
                    'Content-Type' => 'application/json'
                ],
                'json' => [
                    'intent' => 'CAPTURE',
                    'purchase_units' => [
                        [
                            'reference_id' => $request->paymentId,
                            'amount' => [
                                'currency_code' => 'USD',
                                'value' => number_format($request->amount, 2)
                            ]
                        ]
                    ],
                    'application_context' => [
                        'return_url' => url('/wallet?payment=success&gateway=paypal&paymentId='.$request->paymentId),
                        'cancel_url' => url('/wallet?payment=cancelled&gateway=paypal&paymentId='.$request->paymentId)
                    ]
                ]
            ]);
            
            return response()->json(json_decode($response->getBody()));
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 400);
        }
    }
    
    // PayTM - Create Order
    public function createPaytmOrder(Request $request)
    {
        $params = [
            "body" => [
                "requestType" => "Payment",
                "mid" => config('services.paytm.merchant_id'),
                "websiteName" => "DEFAULT",
                "orderId" => "ORDER_" . $request->paymentId,
                "callbackUrl" => url('/api/paytm/callback'),
                "txnAmount" => [
                    "value" => number_format($request->amount, 2),
                    "currency" => "INR",
                ],
                "userInfo" => [
                    "custId" => $request->userId,
                ],
            ],
        ];
        
        $checksum = \PaytmChecksum::generateSignature(json_encode($params["body"]), config('services.paytm.merchant_key'));
        
        $params["head"] = [
            "signature" => $checksum
        ];
        
        $post_data = json_encode($params);
        
        $url = config('services.paytm.env') === 'production' 
            ? "https://securegw.paytm.in/theia/api/v1/initiateTransaction?mid=".config('services.paytm.merchant_id')."&orderId=ORDER_".$request->paymentId
            : "https://securegw-stage.paytm.in/theia/api/v1/initiateTransaction?mid=".config('services.paytm.merchant_id')."&orderId=ORDER_".$request->paymentId;
        
        try {
            $response = Http::withHeaders([
                'Content-Type' => 'application/json'
            ])->post($url, $params);
            
            $data = $response->json();
            
            if (!isset($data['body']['txnToken'])) {
                throw new \Exception('Failed to create PayTM order');
            }
            
            return response()->json([
                'orderId' => "ORDER_" . $request->paymentId,
                'txnToken' => $data['body']['txnToken']
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 400);
        }
    }
    
    // Xendit - Create Invoice
    public function createXenditInvoice(Request $request)
    {
        try {
            $response = Http::withBasicAuth(config('services.xendit.secret_key'), '')
                ->post('https://api.xendit.co/v2/invoices', [
                    'external_id' => 'XENDIT_' . $request->paymentId,
                    'amount' => $request->amount,
                    'description' => 'Wallet Top-up',
                    'payer_email' => $request->email,
                    'success_redirect_url' => url('/wallet?payment=success&gateway=xendit&paymentId='.$request->paymentId),
                    'failure_redirect_url' => url('/wallet?payment=failed&gateway=xendit&paymentId='.$request->paymentId)
                ]);
                
            return response()->json($response->json());
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 400);
        }
    }
    
    // MercadoPago - Create Preference
    public function createMercadopagoPreference(Request $request)
    {
        \MercadoPago\SDK::setAccessToken(config('services.mercadopago.access_token'));
        
        try {
            $preference = new \MercadoPago\Preference();
            
            $item = new \MercadoPago\Item();
            $item->title = 'Wallet Top-up';
            $item->quantity = 1;
            $item->unit_price = $request->amount;
            
            $preference->items = [$item];
            $preference->external_reference = $request->paymentId;
            $preference->back_urls = [
                'success' => url('/wallet?payment=success&gateway=mercadopago&paymentId='.$request->paymentId),
                'failure' => url('/wallet?payment=failed&gateway=mercadopago&paymentId='.$request->paymentId),
                'pending' => url('/wallet?payment=pending&gateway=mercadopago&paymentId='.$request->paymentId)
            ];
            $preference->auto_return = 'approved';
            
            $preference->save();
            
            return response()->json([
                'init_point' => config('services.mercadopago.sandbox') 
                    ? $preference->sandbox_init_point 
                    : $preference->init_point
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 400);
        }
    }
    
    // OrangePay - Create Order
    public function createOrangepayOrder(Request $request)
    {
        // This is a placeholder - implement according to OrangePay API documentation
        return response()->json([
            'payment_url' => 'https://orangepay.com/payment/' . uniqid()
        ]);
    }
    
    // Handle PayFast Notify
    public function handlePayfastNotify(Request $request)
    {
        // Verify PayFast signature and update payment status in Firebase
        // This would be called by PayFast's ITN
        
        return response()->json(['status' => 'ok']);
    }
    
    // Handle PayTM Callback
    public function handlePaytmCallback(Request $request)
    {
        // Verify PayTM response and update payment status in Firebase
        
        return response()->json(['status' => 'ok']);
    }

     public function start(Request $request)
    {
        $method = $request->method;
        $config = $request->gatewayConfig;
        $amount = $request->amount;
        $currency = $request->currency;
        $sandbox = $request->sandbox;

        switch ($method) {
            case 'midtrans':
                $snapUrl = $sandbox
                    ? 'https://app.sandbox.midtrans.com/snap/v1/transactions'
                    : 'https://app.midtrans.com/snap/v1/transactions';

                $response = Http::withToken($config['serverKey'])
                    ->withHeaders(['Content-Type' => 'application/json', 'Accept' => 'application/json'])
                    ->post($snapUrl, [
                        'transaction_details' => [
                            'order_id' => uniqid(),
                            'gross_amount' => $amount,
                        ],
                        'credit_card' => ['secure' => true],
                    ]);

                return response()->json([
                    'success' => true,
                    'redirectUrl' => $response['redirect_url'],
                ]);

            case 'razorpay':
                return response()->json([
                    'popup' => 'razorpay',
                    'razorpayOptions' => [
                        'key' => $config['razorpayKey'],
                        'amount' => $amount * 100,
                        'currency' => $currency,
                        'name' => 'Payment',
                        'description' => 'Top-up',
                        'order_id' => null,
                        'prefill' => ['email' => 'user@example.com', 'contact' => ''],
                        'theme' => ['color' => '#F37254'],
                    ],
                ]);

            case 'paystack':
                return response()->json([
                    'popup' => 'paystack',
                    'key' => $config['publicKey'],
                ]);

            case 'paypal':
                $url = $sandbox ? 'https://www.sandbox.paypal.com' : 'https://www.paypal.com';
                return response()->json([
                    'success' => true,
                    'redirectUrl' => $url,
                ]);

            case 'flutterWave':
                $url = $sandbox
                    ? 'https://flutterwave.com/sandbox/pay' // just example
                    : 'https://flutterwave.com/pay';
                return response()->json([
                    'success' => true,
                    'redirectUrl' => $url,
                ]);

            default:
                return response()->json([
                    'success' => false,
                    'message' => 'Unsupported method',
                ]);
        }
    }
}