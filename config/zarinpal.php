<?php

return [

    'sandbox' => env('ZARINPAL_SANDBOX', true),

    'merchant_id' => env('ZARINPAL_MERCHANT_ID'),

    'request_url' => env('ZARINPAL_SANDBOX', true)
        ? 'https://sandbox.zarinpal.com/pg/v4/payment/request.json'
        : 'https://payment.zarinpal.com/pg/v4/payment/request.json',

    'verify_url' => env('ZARINPAL_SANDBOX', true)
        ? 'https://sandbox.zarinpal.com/pg/v4/payment/verify.json'
        : 'https://payment.zarinpal.com/pg/v4/payment/verify.json',

    'gateway_url' => env('ZARINPAL_SANDBOX', true)
        ? 'https://sandbox.zarinpal.com/pg/StartPay/'
        : 'https://www.zarinpal.com/pg/StartPay/',

];
