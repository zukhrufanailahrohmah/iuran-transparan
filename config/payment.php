<?php

return [
    // simulasi | midtrans
    'driver' => env('PAYMENT_GATEWAY', 'simulasi'),

    'server_key' => env('MIDTRANS_SERVER_KEY', 'simulasi-server-key'),
    'client_key' => env('MIDTRANS_CLIENT_KEY'),

    'metode' => [
        'bank'    => 'Bank (Virtual Account)',
        'ewallet' => 'E-wallet',
        'qris'    => 'QRIS',
    ],
];