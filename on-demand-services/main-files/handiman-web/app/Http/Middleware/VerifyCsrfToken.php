<?php

namespace App\Http\Middleware;

use App\Constants\PaymentGatewayConst;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken as Middleware;

class VerifyCsrfToken extends Middleware
{
    /**
     * The URIs that should be excluded from CSRF verification.
     *
     * @var array<int, string>
     */
    protected $except = [
        'user/username/check',
        'user/check/email',
        'service-order/sslcommerz/payment/cancel',
        'service-order/sslcommerz/payment/success',
        'pickup/order/sslcommerz/payment/success',
        'pickup/order/sslcommerz/payment/cancel',
        'delivery/order/sslcommerz/payment/success',
        'delivery/order/sslcommerz/payment/cancel',
        'api/sslcommerz/payment/success',
        'api/sslcommerz/payment/cancel',

        'service-order/success/response/' . PaymentGatewayConst::RAZORPAY,
        'service-order/cancel/response/' . PaymentGatewayConst::RAZORPAY,

        'pickup/order/success/response/' . PaymentGatewayConst::RAZORPAY,
        'pickup/order/cancel/response/' . PaymentGatewayConst::RAZORPAY,

        'delivery/order/success/response/' . PaymentGatewayConst::RAZORPAY,
        'delivery/order/cancel/response/' . PaymentGatewayConst::RAZORPAY,

    ];
}
