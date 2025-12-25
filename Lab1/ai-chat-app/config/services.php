<?php

return [
    'openai' => [
        'api_key' => env('OPENAI_API_KEY'),
        'model' => env('OPENAI_MODEL', 'gpt-4o-mini'),
    ],

    'huggingface' => [
        'api_key' => env('HUGGINGFACE_API_KEY'),
        'model' => env('HUGGINGFACE_MODEL', 'featherless-ai/QRWKV-72B:featherless-ai'),
    ],

    'gemini' => [
        'api_key' => env('GEMINI_API_KEY'),
    ],

    'fireworks' => [
        'api_key' => env('FIREWORKS_API_KEY'),
        'model' => env('FIREWORKS_MODEL'),
    ],
];
