<?php
return [
    'currency' => env('SHOP_CURRENCY', 'EGP'),
    'currency_symbol' => env('SHOP_CURRENCY_SYMBOL', 'EGP'),
    'paymob' => [
        'base_url' => env('PAYMOB_BASE_URL', 'https://accept.paymob.com'),
        'secret_key' => env('PAYMOB_SECRET_KEY'),
        'public_key' => env('PAYMOB_PUBLIC_KEY'),
        'hmac_secret' => env('PAYMOB_HMAC_SECRET'),
        'card_integration_id' => env('PAYMOB_CARD_INTEGRATION_ID'),
    ],
];
