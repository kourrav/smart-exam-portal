<?php
return [
    // Global currency symbol shown in front of amounts.
    // Change to '₹' or '$' as needed.
    'symbol' => env('APP_CURRENCY_SYMBOL', '₹'),

    // Currency code used in purchases table (optional).
    'code' => env('APP_CURRENCY_CODE', 'INR'),
];