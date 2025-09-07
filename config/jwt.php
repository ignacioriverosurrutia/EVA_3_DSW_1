<?php

return [

    // Secret for HMAC signing (set via `php artisan jwt:secret`)
    'secret' => env('JWT_SECRET'),

    // RSA/ECDSA keys (if using non-HS algorithms)
    'keys' => [
        'public' => env('JWT_PUBLIC_KEY'),
        'private' => env('JWT_PRIVATE_KEY'),
        'passphrase' => env('JWT_PASSPHRASE'),
    ],

    // Token time-to-live in minutes
    'ttl' => (int) env('JWT_TTL', 60),

    // Refresh token TTL in minutes (default 2 weeks)
    'refresh_ttl' => (int) env('JWT_REFRESH_TTL', 20160),

    // Signing algorithm
    'algo' => env('JWT_ALGO', 'HS256'),

    // Required claims
    'required_claims' => [
        'iss', 'iat', 'exp', 'nbf', 'sub', 'jti',
    ],

    // Claims to persist when refreshing a token
    'persistent_claims' => [],

    // Prevent multiple tokens for the same subject at once
    'lock_subject' => true,

    // Clock skew (seconds)
    'leeway' => (int) env('JWT_LEEWAY', 0),

    // Blacklist configuration
    'blacklist_enabled' => (bool) env('JWT_BLACKLIST_ENABLED', true),
    'blacklist_grace_period' => (int) env('JWT_BLACKLIST_GRACE_PERIOD', 0),

    // Decrypt cookies (unused unless storing JWTs in cookies)
    'decrypt_cookies' => false,
];

