<?php

namespace App\Exceptions;

use RuntimeException;

class PemusnahanTidakSahException extends RuntimeException
{
    public static function usulanSudahDiproses(): self
    {
        return new self(__('messages.error.disposal_already_processed'));
    }

    public static function barangTidakTersedia(): self
    {
        return new self(__('messages.error.disposal_item_not_available'));
    }

    public static function usulanMasihAktif(): self
    {
        return new self(__('messages.error.disposal_already_pending'));
    }

    public static function barangBelumCukupTua(): self
    {
        return new self(__('messages.error.disposal_item_too_new'));
    }
}
