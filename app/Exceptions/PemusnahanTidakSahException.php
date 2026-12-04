<?php

namespace App\Exceptions;

use RuntimeException;

class PemusnahanTidakSahException extends RuntimeException
{
    public static function usulanSudahDiproses(): self
    {
        return new self('Usulan pemusnahan ini sudah diproses sebelumnya.');
    }

    public static function barangTidakTersedia(): self
    {
        return new self('Barang sudah tidak berstatus tersedia sehingga tidak dapat dimusnahkan.');
    }

    public static function usulanMasihAktif(): self
    {
        return new self('Barang ini sudah memiliki usulan pemusnahan yang menunggu persetujuan.');
    }

    public static function barangBelumCukupTua(): self
    {
        return new self('Barang belum memenuhi batas umur 3 tahun untuk diusulkan pemusnahan.');
    }
}
