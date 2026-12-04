<?php

namespace App\Support;

class TrustedHostPattern
{
    /**
     * Ubah daftar host menjadi pola regex yang di-anchor dan di-escape.
     *
     * @return array<int, string>
     */
    public static function fromCommaSeparated(string $hosts): array
    {
        $patterns = [];

        foreach (explode(',', $hosts) as $host) {
            $host = trim($host);

            if ($host === '') {
                continue;
            }

            if (str_starts_with($host, '*.')) {
                $patterns[] = '^(.+\.)?'.preg_quote(substr($host, 2), '/').'$';

                continue;
            }

            $patterns[] = '^'.preg_quote($host, '/').'$';
        }

        return $patterns;
    }
}
