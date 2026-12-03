<?php

return [
    'title' => 'CropShield: Application Crop Monitoring and Screening with Decision Support',
    'crops' => ['Corn' => 'Mais (corn)', 'Eggplant' => 'Talong (eggplant)'],
    'demo_samples' => [
        'Corn' => [
            'first' => 'demo-corn-first.svg',
            'later' => 'demo-corn-later.svg',
            'area' => 'Corn Plot A',
            'symptoms' => 'Small reddish-brown raised spots on the leaf.',
        ],
        'Eggplant' => [
            'first' => 'demo-eggplant-first.svg',
            'later' => 'demo-eggplant-later.svg',
            'area' => 'Eggplant Row 2',
            'symptoms' => 'Irregular pale spots with gray-brown centers on lower leaves.',
        ],
    ],
    'local_demo' => env('CROPSHIELD_LOCAL_DEMO', false),
    'gemini_key' => env('GEMINI_API_KEY'),
    'gemini_model' => env('GEMINI_MODEL', 'gemini-3.1-flash-lite'),
];
