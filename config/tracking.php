<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Consignment tracking provider
    |--------------------------------------------------------------------------
    |
    | The public site calls this endpoint from the server. Credentials, if a
    | future provider requires them, belong in the environment — never in
    | frontend code. Swap the endpoint to connect a different provider.
    |
    */

    'provider' => env('TRACKING_PROVIDER', 'elitewave'),

    'endpoint' => env('TRACKING_ENDPOINT', 'https://elitewave360.in/admin/track_consignment-api.php'),

    'timeout' => (int) env('TRACKING_TIMEOUT', 30),

    'connect_timeout' => (int) env('TRACKING_CONNECT_TIMEOUT', 10),

];
