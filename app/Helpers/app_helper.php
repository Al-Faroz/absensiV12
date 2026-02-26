<?php

/**
 * Helper untuk standarisasi status dan validasi hari kerja.
 * Merujuk pada DAK-02-DATA.
 */

if (!function_exists('is_work_day')) {
    function is_work_day($date)
    {
        $day = date('D', strtotime($date));
        // Jumat libur tetap 
        return ($day !== 'Fri');
    }
}

if (!function_exists('status_badge')) {
    function status_badge($status)
    {
        switch ($status) {
            case 'H':
                return '<span class="badge badge-success">Hadir</span>';
            case 'S':
                return '<span class="badge badge-info">Sakit</span>';
            case 'I':
                return '<span class="badge badge-warning">Izin</span>';
            case 'A':
                return '<span class="badge badge-danger">Alfa</span>';
            default:
                return '<span class="badge badge-secondary">-</span>';
        }
    }
}
