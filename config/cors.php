<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Cross-Origin Resource Sharing (CORS) Configuration
    |--------------------------------------------------------------------------
    */

    'paths' => ['api/*', 'sanctum/csrf-cookie', 'login', 'logout'], 

    'allowed_methods' => ['*'],

    'allowed_origins' => [
        'http://localhost:5173',
        'http://localhost:5173/projects' // React frontend
    ],

    'allowed_origins_patterns' => [],

    'allowed_headers' => ['*'], 
    // 👆 Better than hardcoding, ensures Authorization + custom headers work

    'exposed_headers' => [],

    'max_age' => 0,

    'supports_credentials' => true, 
];
