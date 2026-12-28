<?php

return [
    'enabled' => env('TALLY_ENABLED', false),
    'url' => env('TALLY_URL', 'http://127.0.0.1:9000'),
    'company' => env('TALLY_COMPANY', ''),
    'timeout' => (int) env('TALLY_TIMEOUT', 30),
];
