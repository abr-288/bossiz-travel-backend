<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    */

    'mailgun' => [
        'domain' => env('MAILGUN_DOMAIN'),
        'secret' => env('MAILGUN_SECRET'),
        'endpoint' => env('MAILGUN_ENDPOINT', 'api.mailgun.net'),
        'scheme' => 'https',
    ],

    'postmark' => [
        'token' => env('POSTMARK_TOKEN'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'rapidapi' => [
        'key' => env('RAPIDAPI_KEY'),
        'flight_host' => env('RAPIDAPI_HOST_FLIGHTS', 'skyscanner-api.p.rapidapi.com'),
        'hotel_host' => env('RAPIDAPI_HOST_HOTELS', 'booking-com15.p.rapidapi.com'),
        'car_host' => env('RAPIDAPI_HOST_CARS', 'car-rental-api.p.rapidapi.com'),
    ],

    'cinetpay' => [
        'api_key' => env('CINETPAY_API_KEY'),
        'site_id' => env('CINETPAY_SITE_ID'),
        'secret_key' => env('CINETPAY_SECRET_KEY'),
        'mode' => env('CINETPAY_MODE', 'TEST'),
        'notify_url' => env('CINETPAY_NOTIFY_URL'),
        'return_url' => env('CINETPAY_RETURN_URL'),
        'cancel_url' => env('CINETPAY_CANCEL_URL'),
    ],

];
