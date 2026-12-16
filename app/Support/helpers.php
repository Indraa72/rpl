<?php

use Carbon\Carbon;

if (! function_exists('rupiah')) {
    function rupiah($angka): string
    {
        return 'Rp ' . number_format((int) $angka, 0, ',', '.');
    }
}

if (! function_exists('tgl')) {
    function tgl($tanggal, string $format = 'd M Y'): string
    {
        if (! $tanggal) {
            return '-';
        }

        return Carbon::parse($tanggal)->translatedFormat($format);
    }
}
