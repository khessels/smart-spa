<?php

return [

    'checkout' => [
        'minimum_order_amount' => env('CHECKOUT_MINIMUM_ORDER_AMOUNT', 2.00),
        'sales_tax_rate' => env('CHECKOUT_SALES_TAX_RATE', 0.13),
    ],

    'whatsapp' => [
        'sales_notifications_enabled' => env('WHATSAPP_SALES_NOTIFICATIONS_ENABLED', false),
        'access_token' => env('WHATSAPP_ACCESS_TOKEN', ''),
        'phone_number_id' => env('WHATSAPP_PHONE_NUMBER_ID', ''),
        'recipient' => env('WHATSAPP_SALES_RECIPIENT', '50661073424'),
        'api_version' => env('WHATSAPP_API_VERSION', 'v20.0'),
        'api_endpoint' => env('WHATSAPP_API_ENDPOINT', 'https://graph.facebook.com'),
        'message_type' => env('WHATSAPP_SALES_MESSAGE_TYPE', 'text'),
        'template_name' => env('WHATSAPP_SALES_TEMPLATE_NAME', ''),
        'template_language' => env('WHATSAPP_SALES_TEMPLATE_LANGUAGE', 'en_US'),
    ],

    /*
    |--------------------------------------------------------------------------
    | LCSC
    |--------------------------------------------------------------------------
    |
    |
    */

    'lcsc' => [
        'key' => env('LCSC_KEY', ''),
        'secret' => env('LCSC_SECRET', ''),
        'customerId' => env('LCSC_CUSTOMER_ID', ''),
        'import' => [
            'price' => [
                'factor' => env('LCSC_PRICE_FACTOR', 2.0),
            ],
        ],
        'product_retrieve_method' => env('LCSC_PRODUCT_RETRIEVE_METHOD', 'SCRAPE'),
        'our_price_factor' => env('LCSC_OUR_PRICE_FACTOR', '4'),
    ],
    'paypal' => [
        'client_id' => env('PAYPAL_CLIENT_ID', ''),
        'client_secret' => env('PAYPAL_CLIENT_SECRET', ''),
        'mode' => env('PAYPAL_MODE', 'sandbox'),
        'sandbox' => [
            'endpoint' => env('PAYPAL_SANDBOX_ENDPOINT', 'https://api-m.sandbox.paypal.com'),
            'region' => env('PAYPAL_SANDBOX_REGION', ''),
            'email' => env('PAYPAL_SANDBOX_EMAIL', ''),
            'password' => env('PAYPAL_SANDBOX_PASSWORD', ''),
        ],
        'production' => [
            'endpoint' => env('PAYPAL_PRODUCTION_ENDPOINT', 'https://api-m.paypal.com'),
            'region' => env('PAYPAL_PRODUCTION_REGION', ''),
            'email' => env('PAYPAL_PRODUCTION_EMAIL', ''),
            'password' => env('PAYPAL_PRODUCTION_PASSWORD', ''),
        ],
    ],
];
