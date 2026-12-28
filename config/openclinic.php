&lt;?php

return [

    /*
    |--------------------------------------------------------------------------
    | Route Prefix
    |--------------------------------------------------------------------------
    |
    | The URI prefix applied to all OpenClinic Stack API routes.
    |
    */

    'route_prefix' => env('OPENCLINIC_ROUTE_PREFIX', 'api/openclinic'),

    /*
    |--------------------------------------------------------------------------
    | Middleware
    |--------------------------------------------------------------------------
    |
    | The middleware group applied to OpenClinic Stack API routes.
    |
    */

    'middleware' => 'api',

];
