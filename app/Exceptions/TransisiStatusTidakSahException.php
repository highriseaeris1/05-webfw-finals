<?php

namespace App\Exceptions;

use App\Enums\StatusPermintaan;
use RuntimeException;

class TransisiStatusTidakSahException extends RuntimeException
{
    public static function untuk(string $kodeResi, StatusPermintaan $asal, StatusPermintaan $tujuan): self
    {
        return new self(__('messages.error.invalid_transition', [
            'kode' => $kodeResi,
            'asal' => $asal->label(),
            'tujuan' => $tujuan->label(),
        ]));
    }
}
