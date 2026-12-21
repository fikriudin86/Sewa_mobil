<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Konfigurasi Pembayaran
    |--------------------------------------------------------------------------
    */

    'test_uploads' => env('PAYMENT_TEST_UPLOADS', false),

    'bank' => [

        'enabled' => env('PAYMENT_BANK_ENABLED', false),

        'name' => env('PAYMENT_BANK_NAME', ''),

        'account_number' => env('PAYMENT_BANK_ACCOUNT_NUMBER', ''),

        'account_holder' => env('PAYMENT_BANK_ACCOUNT_HOLDER', ''),

    ],

];
