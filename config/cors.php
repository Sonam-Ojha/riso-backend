<?php

return [
    'paths' => ['api/*'],
    'allowed_methods' => ['*'],
    // Comma-separated list of site origins, e.g. CORS_ALLOWED_ORIGINS=https://risodev.com,https://www.risodev.com
    'allowed_origins' => array_filter(array_map('trim', explode(',', env('CORS_ALLOWED_ORIGINS', 'https://risodev.com,https://www.risodev.com,http://localhost:5174,http://127.0.0.1:5174')))),
    'allowed_origins_patterns' => [],
    'allowed_headers' => ['*'],
    'exposed_headers' => [],
    'max_age' => 600,
    'supports_credentials' => false,
];
