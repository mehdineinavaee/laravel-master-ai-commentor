<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Instagram Provider
    |--------------------------------------------------------------------------
    |
    | fake = development/testing
    | boxapi = production BoxAPI integration
    |
    */

    'provider' => env(
        'INSTAGRAM_PROVIDER',
        'fake'
    ),

];
