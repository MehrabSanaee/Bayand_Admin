<?php

return [
    'name' => 'Balon',
    // Admin -> LendTech_API integration settings
    'api' => [
        'base_url' => env('LENDTECH_API_BASE_URL', 'https://api.bayand.ir/api/balon'),
        // Token for ApiAuth middleware in API (JWT or similar)
        'token' => env('LENDTECH_API_TOKEN', null),
        // Request timeout seconds
        'timeout' => env('LENDTECH_API_TIMEOUT', 30),
    ],
];
