<?php

return [
    // simulasi | midtrans
    'driver' => env('PAYMENT_GATEWAY', 'simulasi'),

    'server_key' => env('MIDTRANS_SERVER_KEY', 'simulasi-server-key'),
    'client_key' => env('MIDTRANS_CLIENT_KEY'),

    'snap_url' => env('MIDTRANS_SNAP_URL', 'https://app.sandbox.midtrans.com/snap/v1/transactions'),
    'api_url'  => env('MIDTRANS_API_URL', 'https://api.sandbox.midtrans.com'),
    'snap_js'  => env('MIDTRANS_SNAP_JS', 'https://app.sandbox.midtrans.com/snap/snap.js'),

    // Batasi pilihan di jendela Snap sesuai metode yang dipilih warga.
    'enabled_payments' => [
        'bank'    => ['bank_transfer'],
        'ewallet' => ['gopay', 'shopeepay'],
        'qris'    => ['other_qris'],
    ],

    'metode' => [
        'bank'    => 'Bank (Virtual Account)',
        'ewallet' => 'E-wallet',
        'qris'    => 'QRIS',
    ],
];