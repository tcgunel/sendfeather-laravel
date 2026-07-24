<?php

return [
    'api_key' => env('SENDFEATHER_API_KEY'),
    // The hosted service. Self-hosted installs set SENDFEATHER_ENDPOINT to
    // their own instance; the previous default was a .test dev hostname that
    // resolved nowhere.
    'endpoint' => env('SENDFEATHER_ENDPOINT', 'https://api.sendfeather.email'),
    'timeout' => env('SENDFEATHER_TIMEOUT', 15),
];
