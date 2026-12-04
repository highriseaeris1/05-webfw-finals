<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Trusted Proxies
    |--------------------------------------------------------------------------
    |
    | Isi dengan IP/CIDR proxy yang benar. Jangan gunakan "*" kecuali seluruh
    | jalur jaringan benar-benar tepercaya. Nilai dibaca saat request sehingga
    | tetap bekerja setelah config:cache.
    |
    */
    'proxies' => env('TRUSTED_PROXIES'),
];
