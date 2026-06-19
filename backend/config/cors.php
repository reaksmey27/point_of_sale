<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Cross-Origin Resource Sharing (CORS) Configuration
    |--------------------------------------------------------------------------
    |
    | Production-oriented settings.
    |
    | Configure these via .env and do NOT leave permissive defaults in prod.
    |
    | Docs: https://developer.mozilla.org/en-US/docs/Web/HTTP/CORS
    |
    */

    // Apply CORS to your API endpoints and (optionally) Sanctum CSRF cookie route.
    'paths' => [
        'api/*',
        'sanctum/csrf-cookie',
    ],

    // Allow common HTTP methods used by APIs.
    // (If you want dynamic values, you can override with env vars.)
    'allowed_methods' => array_values(array_filter(
        explode(',', env('CORS_ALLOWED_METHODS', 'GET,POST,PUT,PATCH,DELETE,OPTIONS'))
    )),

    // Comma-separated list of allowed origins, e.g.
    // CORS_ALLOWED_ORIGINS="https://pos.example.com,https://admin.pos.example.com"
    // Never use '*' when supports_credentials=true.
    'allowed_origins' => array_values(array_filter(
        explode(',', env('CORS_ALLOWED_ORIGINS', ''))
    )) ?: [],

    // Optional: origin patterns like https://*.example.com
    'allowed_origins_patterns' => array_values(array_filter(
        explode(',', env('CORS_ALLOWED_ORIGINS_PATTERNS', ''))
    )),

    // Allow required request headers; keep '*' only if you truly need it.
    'allowed_headers' => array_values(array_filter(
        explode(',', env('CORS_ALLOWED_HEADERS', 'Content-Type,Authorization,Accept,Origin,X-Requested-With'))
    )),

    // Expose headers your frontend needs to read (usually auth/ratelimit/etc.).
    'exposed_headers' => array_values(array_filter(
        explode(',', env('CORS_EXPOSED_HEADERS', ''))
    )),

    // Cache preflight response (seconds). A non-zero value is good for performance.
    'max_age' => (int) env('CORS_MAX_AGE', 600),

    // JWT / Bearer tokens are NOT credentials-based (no cookies), so this should be false.
    // If you later switch to Sanctum cookie auth, set it to true AND ensure the frontend uses
    // axios/fetch with credentials: 'include'.
    'supports_credentials' => filter_var(env('CORS_SUPPORTS_CREDENTIALS', 'false'), FILTER_VALIDATE_BOOL),

];
