<?php

declare(strict_types=1);

return [
    'horizon_days' => 30,

    'is_public_demo' => (bool) env('PUBLIC_DEMO', false),

    'verification_code' => env('VERIFICATION_TEST_CODE', '0000'),

    'webhook' => [
        'url' => env('WEBHOOK_URL'),
        'secret' => env('WEBHOOK_SECRET', ''),
    ],
];
