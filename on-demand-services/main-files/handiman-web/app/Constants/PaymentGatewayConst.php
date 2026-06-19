<?php
namespace App\Constants;

use App\Models\UserWallet;
use Illuminate\Support\Str;

class PaymentGatewayConst {

    const AUTOMATIC = "AUTOMATIC";
    const MANUAL    = "MANUAL";
    const TYPESERVICEORDER  = "SERVICE-ORDER";
    const TYPEPICKUPORDER  = "PICKUP-ORDER";
    const TYPEDELIVERYORDER  = "DELIVERY-ORDER";
    const ACTIVE    =  true;
    const TYPEADDMONEY  = "Add Money";
    const TYPEMONEYOUT  = "Money Out";



    const STATUSSUCCESS    = 1;
    const STATUSPENDING    = 2;
    const STATUSREJECTED   = 3;
    const STATUSHOLD       = 4;
    const STATUSPROCESSING = 5;
    const STATUSDISABLE    = 6;

    const PAYPAL        = 'paypal';
    const FLUTTER_WAVE  = 'flutterwave';
    const RAZORPAY      = 'razorpay';
    const SSLCOMMERZ    = 'sslcommerz';
    const STRIPE        = 'stripe';
    const MANUA_GATEWAY = 'manual';

    const TATUM         = 'tatum';
    const PERFECT_MONEY = 'perfect-money';
    const PAGADITO      = 'pagadito';
    const PAYSTACK      = "paystack";
    const AUTHORIZE     = "authorize";


    const SEND = "SEND";
    const RECEIVED = "RECEIVED";
    const DELIVERY = "DELIVERY";
    const PICKUP = "PICKUP";
    const SERVICE = "SERVICE";

    const ENV_SANDBOX       = "SANDBOX";
    const ENV_PRODUCTION    = "PRODUCTION";

    const CALLBACK_HANDLE_INTERNAL  = "CALLBACK_HANDLE_INTERNAL";

    public static function service_order_slug() {
        return Str::slug(self::TYPESERVICEORDER);
    }


    public static function add_money_slug() {
        return Str::slug(self::TYPEADDMONEY);
    }


    public static function money_out_slug() {
        return Str::slug(self::TYPEMONEYOUT);
    }


    public static function register($alias = null) {
        $gateway_alias  = [
            self::STRIPE        => "stripeInit",
            self::PAYPAL        => "paypalInit",
            self::FLUTTER_WAVE  => 'flutterwaveInit',
            self::RAZORPAY      => 'razorInit',
            self::MANUA_GATEWAY => "manualInit",
            self::SSLCOMMERZ    => 'sslcommerzInit',
            self::PAYSTACK      => 'paystackInit',
            self::AUTHORIZE     => 'authorizeInit',

        ];

        if($alias == null) {
            return $gateway_alias;
        }

        if(array_key_exists($alias,$gateway_alias)) {
            return $gateway_alias[$alias];
        }
        return "init";
    }
    const APP       = "APP";
    public static function apiAuthenticateGuard() {
            return [
                'api'   => 'web',
            ];
    }

    public static function registerWallet() {
        return [
            'web'       => UserWallet::class,
            'api'       => UserWallet::class,
        ];
    }


    public static function registerGatewayRecognization()
    {
        return [
            'isRazorpay'     => self::RAZORPAY,
            'isPayStack'     => self::PAYSTACK,
            'isAuthorize'    => self::AUTHORIZE,
        ];
    }


    public static function registerRedirection()
    {

        $serviceorder = [
            'web'       => [
                'return_url'    => 'service.order.payment.global.success',
                'cancel_url'    => 'service.order.payment.global.cancel',
                'callback_url'  => 'service.order.payment.callback',
                'btn_pay'       => 'service.order.payment.btn.pay',
            ],
            'api'       => [
                'return_url'    => 'api.service.order.payment.global.success',
                'cancel_url'    => 'api.service.order.payment.global.cancel',
                'callback_url'  => 'service.order.payment.callback',
                'btn_pay'       => 'api.service.payment.btn.pay',
            ],
        ];
        $pickuporder = [
            'web'       => [
                'return_url'    => 'pickup.order.payment.global.success',
                'cancel_url'    => 'pickup.order.payment.global.cancel',
                'callback_url'  => 'pickup.order.payment.callback',
                'btn_pay'       => 'pickup.order.payment.btn.pay',
            ],
            'api'       => [
                'return_url'    => 'api.pickup.order.payment.global.success',
                'cancel_url'    => 'api.pickup.order.payment.global.cancel',
                'callback_url'  => 'pickup.order.payment.callback',
                'btn_pay'       => 'api.pickup.payment.btn.pay',
            ],
        ];
        $deliveryorder = [
            'web'       => [
                'return_url'    => 'delivery.order.payment.global.success',
                'cancel_url'    => 'delivery.order.payment.global.cancel',
                'callback_url'  => 'delivery.order.payment.callback',
                'btn_pay'       => 'delivery.order.payment.btn.pay',
            ],
            'api'       => [
                'return_url'    => 'api.delivery.order.payment.global.success',
                'cancel_url'    => 'api.delivery.order.payment.global.cancel',
                'callback_url'  => 'delivery.order.payment.callback',
                'btn_pay'       => 'api.delivery.payment.btn.pay',
            ],
        ];

        return $data = [
            self::TYPESERVICEORDER  => $serviceorder,
            self::TYPEPICKUPORDER   => $pickuporder,
            self::TYPEDELIVERYORDER => $deliveryorder
        ];
    }


}
