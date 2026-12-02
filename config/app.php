<?php

declare(strict_types=1);

require_once __DIR__ . '/env.php';

return [
    'app_name' => 'LouMart v2.0',
    'timezone' => 'Asia/Jakarta',
    'google_client_id' => getenv('GOOGLE_CLIENT_ID') ?: '',
    'business' => [
        'shipping_cost' => 10000,
        'free_shipping_min' => 100000,
        'voucher_code' => 'LOUMARTHEMAT',
        'voucher_discount_rate' => 0.10,
        'allowed_payments' => [
            'QRIS Instan',
            'Transfer Bank BCA',
            'Transfer Bank Mandiri',
            'COD (Bayar di Tempat)',
        ],
        'allowed_order_statuses' => [
            'Pesanan Baru',
            'Dikemas Toko',
            'Diproses Kurir',
            'Selesai Diantar',
            'Dibatalkan',
        ],
    ],
];
