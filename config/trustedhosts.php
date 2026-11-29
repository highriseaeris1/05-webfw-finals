<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Trusted Hosts
    |--------------------------------------------------------------------------
    |
    | Daftar host yang dipisahkan koma. Dipakai AppServiceProvider saat boot
    | agar tetap tersedia setelah config:cache.
    |
    */
    'hosts' => env('TRUSTED_HOSTS'),
];
