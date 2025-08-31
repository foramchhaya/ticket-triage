<?php

return [
    /*
    |--------------------------------------------------------------------------
    | OpenAI API Key
    |--------------------------------------------------------------------------
    |
    | Your OpenAI API key. Store this in your .env file as OPENAI_API_KEY
    |
    */

    'api_key' => env('OPENAI_API_KEY', ''),

    /*
    |--------------------------------------------------------------------------
    | Organization ID (optional)
    |--------------------------------------------------------------------------
    */

    'organization' => env('OPENAI_ORG_ID', null),

    /*
    |--------------------------------------------------------------------------
    | Enable AI Classification
    |--------------------------------------------------------------------------
    |
    | Toggle AI classification on/off. Useful for testing without real API calls.
    |
    */

    'classify_enabled' => env('OPENAI_CLASSIFY_ENABLED', true),
];
