<?php

/**
 * Procedural helper functions for Pelayanan & Administrasi Cuti Pengadilan Tinggi Pontianak
 */

if (!function_exists('tanggal_indonesia')) {
    /**
     * Memformat tanggal menjadi format standar bahasa Indonesia (Contoh: 27 Oktober 2026)
     *
     * @param string|int|null $datetime
     * @param bool $withTime
     * @return string
     */
    function tanggal_indonesia($datetime = null, bool $withTime = false): string
    {
        if (empty($datetime)) {
            return '-';
        }

        $bulan = [
            1  => 'Januari',
            2  => 'Februari',
            3  => 'Maret',
            4  => 'April',
            5  => 'Mei',
            6  => 'Juni',
            7  => 'Juli',
            8  => 'Agustus',
            9  => 'September',
            10 => 'Oktober',
            11 => 'November',
            12 => 'Desember',
        ];

        $timestamp = is_numeric($datetime) ? (int)$datetime : strtotime((string)$datetime);
        if (!$timestamp) {
            return (string)$datetime;
        }

        $tgl   = date('d', $timestamp);
        $bln   = $bulan[(int)date('m', $timestamp)] ?? date('m', $timestamp);
        $thn   = date('Y', $timestamp);
        $hasil = "{$tgl} {$bln} {$thn}";

        if ($withTime) {
            $hasil .= ' ' . date('H:i', $timestamp) . ' WIB';
        }

        return $hasil;
    }
}
