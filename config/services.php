<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Mailgun, Postmark, AWS and more. This file provides the de facto
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
    |
    */

    'postmark' => [
        'key' => env('POSTMARK_API_KEY'),
    ],

    'resend' => [
        'key' => env('RESEND_API_KEY'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | PU B2B integrations (stubbed — wire real credentials to go live)
    |--------------------------------------------------------------------------
    */

    'payments' => [
        'default' => env('PAYMENT_DRIVER', 'razorpay'), // razorpay | payu
        'razorpay' => [
            'key' => env('RAZORPAY_KEY'),
            'secret' => env('RAZORPAY_SECRET'),
        ],
        'payu' => [
            'key' => env('PAYU_KEY'),
            'salt' => env('PAYU_SALT'),
        ],
    ],

    'shipping' => [
        'default' => env('SHIPPING_DRIVER', 'Shiprocket'), // Shiprocket | Delhivery
        'shiprocket' => [
            'email' => env('SHIPROCKET_EMAIL'),
            'password' => env('SHIPROCKET_PASSWORD'),
        ],
        'delhivery' => [
            'token' => env('DELHIVERY_TOKEN'),
        ],
    ],

    'messaging' => [
        'default' => env('MESSAGING_DRIVER', 'whatsapp'), // whatsapp | sms | email
        'whatsapp' => [
            'provider' => env('WHATSAPP_PROVIDER', 'meta'), // meta | interakt | wati
            'token' => env('WHATSAPP_TOKEN'),
            'phone_id' => env('WHATSAPP_PHONE_ID'),
        ],
    ],

    'gst' => [
        'company_gstin' => env('COMPANY_GSTIN'),
        'cleartax' => [
            'key' => env('CLEARTAX_KEY'),
        ],
    ],

];
