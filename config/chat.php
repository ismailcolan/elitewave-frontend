<?php

return [

    /*
    | Shared with admin/api/public/chat_quote.php and chat_lookups.php.
    | The browser never receives this value.
    */

    'token' => env('CHAT_INTERNAL_TOKEN', 'ew360-chat-internal-7f3a9c2e'),

    'quote_endpoint' => env('CHAT_QUOTE_ENDPOINT', 'https://elitewave360.in/web/api/public/chat_quote.php'),

    'lookup_endpoint' => env('CHAT_LOOKUP_ENDPOINT', 'https://elitewave360.in/web/api/public/chat_lookups.php'),

    'customer_endpoint' => env('CHAT_CUSTOMER_ENDPOINT', 'https://elitewave360.in/web/api/public/chat_customer.php'),

    'qa_log_endpoint' => env('CHAT_QA_LOG_ENDPOINT', 'https://elitewave360.in/web/api/public/chat_qa_log.php'),

    'track_auth_endpoint' => env('CHAT_TRACK_AUTH_ENDPOINT', 'https://elitewave360.in/web/api/public/chat_track_auth.php'),

    'quote_request_endpoint' => env('CHAT_QUOTE_REQUEST_ENDPOINT', 'https://elitewave360.in/web/api/public/chat_quote_request.php'),

    'vehicle_catalog_endpoint' => env(
        'CHAT_VEHICLE_CATALOG_ENDPOINT',
        env('APP_URL', 'https://elitewave360.in') . '/web/api/public/chat_vehicle_catalog.php'
    ),

    'support_email' => env('CHAT_SUPPORT_EMAIL', 'info@elitewave360.in'),

];
