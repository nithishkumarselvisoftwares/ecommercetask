<?php

return [
    'customer_invitation' => [
        'expires_minutes' => (int) env('CUSTOMER_INVITATION_EXPIRES_MINUTES', 60),
    ],
    'otp' => [
        'expires_minutes' => (int) env('OTP_EXPIRES_MINUTES', 10),
        'resend_cooldown_seconds' => (int) env('OTP_RESEND_COOLDOWN_SECONDS', 60),
        'max_attempts' => (int) env('OTP_MAX_ATTEMPTS', 5),
    ],
    'shipping_charge' => (float) env('ECOMMERCE_SHIPPING_CHARGE', 0),
    'tax_rate' => (float) env('ECOMMERCE_TAX_RATE', 0),
    'location_endpoint' => env('LOGIN_LOCATION_ENDPOINT'),
    'location_token' => env('LOGIN_LOCATION_TOKEN'),
];
