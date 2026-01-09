<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Format tanggal ke format Indonesia (Pendek)
 * 
 * @param string $date
 * @return string
 */
if (!function_exists('format_date_short')) {
    function format_date_short($date) {

        if (empty($date) || $date === '0000-00-00' || $date === '0000-00-00 00:00:00') {
            return '-';
        }

        $months = [
            'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun',
            'Jul', 'Agt', 'Sep', 'Okt', 'Nov', 'Des'
        ];

        $timestamp = strtotime($date);

        if ($timestamp === false) {
            return '-';
        }

        return date('d', $timestamp) . ' ' .
               $months[date('n', $timestamp) - 1] . ' ' .
               date('Y H:i', $timestamp);
    }
}

/**
 * Format tanggal ke format Indonesia (Panjang)
 * 
 * @param string $date
 * @return string
 */
if (!function_exists('format_date_indonesia')) {
    function format_date_indonesia($date) {
        if (empty($date) || $date === '0000-00-00' || $date === '0000-00-00 00:00:00') {
            return '-';
        }
        
        $months = [
            'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
            'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
        ];
        
        $timestamp = strtotime($date);
        
        if ($timestamp === false) {
            return '-';
        }
        
        $day = date('d', $timestamp);
        $month = $months[date('n', $timestamp) - 1];
        $year = date('Y', $timestamp);
        $time = date('H:i', $timestamp);
        
        return "$day $month $year $time";
    }
}

/**
 * Truncate text dengan panjang tertentu
 * 
 * @param string $text
 * @param int $length
 * @return string
 */
if (!function_exists('truncate_text')) {
    function truncate_text($text, $length = 150) {
        if (strlen($text) > $length) {
            return substr($text, 0, $length) . '...';
        }
        return $text;
    }
}

/**
 * Get nama jurusan dari slug
 * 
 * @param string $slug
 * @return string
 */
if (!function_exists('get_jurusan_name')) {
    function get_jurusan_name($slug) {
        $jurusan_map = [
            'sistem-informasi' => 'Sistem Informasi',
            'pendidikan-teknologi-informasi' => 'Pendidikan Teknologi Informasi',
            'teknik-industri' => 'Teknik Industri'
        ];
        return isset($jurusan_map[$slug]) ? $jurusan_map[$slug] : ucwords(str_replace('-', ' ', $slug));
    }
}

/**
 * Format event date untuk agenda
 * 
 * @param string $date
 * @return array
 */
if (!function_exists('format_event_date')) {
    function format_event_date($date) {
        if (empty($date) || $date === '0000-00-00') {
            return [
                'day' => '-',
                'month' => '-'
            ];
        }
        
        $months = ['JAN', 'FEB', 'MAR', 'APR', 'MEI', 'JUN', 'JUL', 'AGT', 'SEP', 'OKT', 'NOV', 'DES'];
        
        $timestamp = strtotime($date);
        
        if ($timestamp === false) {
            return [
                'day' => '-',
                'month' => '-'
            ];
        }
        
        $day = date('d', $timestamp);
        $monthNum = (int)date('n', $timestamp) - 1;
        $month = $months[$monthNum];
        
        return [
            'day' => $day,
            'month' => $month
        ];
    }
}

/**
 * Generate slug dari string
 * 
 * @param string $text
 * @return string
 */
if (!function_exists('generate_slug')) {
    function generate_slug($text) {
        // Lowercase
        $text = strtolower($text);
        
        // Replace non letter or digits by -
        $text = preg_replace('~[^\pL\d]+~u', '-', $text);
        
        // Transliterate
        $text = iconv('utf-8', 'us-ascii//TRANSLIT', $text);
        
        // Remove unwanted characters
        $text = preg_replace('~[^-\w]+~', '', $text);
        
        // Trim
        $text = trim($text, '-');
        
        // Remove duplicate -
        $text = preg_replace('~-+~', '-', $text);
        
        // Empty text
        if (empty($text)) {
            return 'n-a';
        }
        
        return $text;
    }
}