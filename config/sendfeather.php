<?php

return [
    'api_key' => env('SENDFEATHER_API_KEY'),
    'endpoint' => env('SENDFEATHER_ENDPOINT', 'https://api.sendfeather.test'),
    'timeout' => env('SENDFEATHER_TIMEOUT', 15),
];
