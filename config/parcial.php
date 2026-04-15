<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Demo API token (no JWT real)
    |--------------------------------------------------------------------------
    |
    | Este proyecto usa un "token" fijo para proteger endpoints mientras
    | se implementa auth real (JWT/Sanctum/etc). Cambia el valor en .env.
    |
    */
    'api_token' => env('DEMO_API_TOKEN', 'mi_token_secreto_jwt_123'),
];

