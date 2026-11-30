<?php

return [
    /*
    | Masa berlaku token dalam detik. Default: 3600 detik (1 jam).
    */
    'ttl' => (int) env('JWT_TTL', 3600),

    /*
    | Gunakan secret acak tersendiri pada lingkungan deployment.
    | Untuk instalasi lokal, APP_KEY menjadi fallback agar setup tetap sederhana.
    */
    'secret' => env('JWT_SECRET') ?: env('APP_KEY'),
];
