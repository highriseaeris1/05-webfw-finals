<?php

declare(strict_types=1);

/**
 * Perbarui beberapa nilai .env tanpa mengubah baris lain.
 *
 * Pemakaian:
 * php update-env.php <file.env> KEY VALUE [KEY VALUE ...]
 */
if ($argc < 3 || (($argc - 2) % 2) !== 0) {
    fwrite(STDERR, "Pemakaian: php update-env.php <file.env> KEY VALUE [KEY VALUE ...]\n");
    exit(1);
}

$file = $argv[1];
$updates = [];

for ($index = 2; $index < $argc; $index += 2) {
    $key = (string) $argv[$index];

    if (preg_match('/^[A-Z0-9_]+$/', $key) !== 1) {
        fwrite(STDERR, "Nama variabel tidak valid: {$key}\n");
        exit(1);
    }

    $updates[$key] = (string) $argv[$index + 1];
}

$contents = is_file($file) ? (string) file_get_contents($file) : '';
$lines = $contents === '' ? [] : preg_split("/\r\n|\n|\r/", rtrim($contents, "\r\n"));

if ($lines === false) {
    fwrite(STDERR, "Gagal membaca {$file}.\n");
    exit(1);
}

/**
 * Bungkus nilai dengan kutip tunggal bila mengandung spasi atau karakter khusus.
 */
$encode = static function (string $value): string {
    $value = str_replace(["\r", "\n"], '', $value);

    if (preg_match('/^[A-Za-z0-9_.,:\/@-]*$/', $value) === 1) {
        return $value;
    }

    return "'".str_replace("'", "\\'", $value)."'";
};

foreach ($updates as $key => $value) {
    $pattern = '/^\s*#?\s*'.preg_quote($key, '/').'\s*=.*$/';
    $found = false;

    foreach ($lines as $index => $line) {
        if (preg_match($pattern, $line) === 1) {
            $lines[$index] = $key.'='.$encode($value);
            $found = true;
            break;
        }
    }

    if (! $found) {
        $lines[] = $key.'='.$encode($value);
    }
}

if (file_put_contents($file, implode(PHP_EOL, $lines).PHP_EOL) === false) {
    fwrite(STDERR, "Gagal menulis {$file}.\n");
    exit(1);
}
