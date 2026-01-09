<?php
defined('BASEPATH') OR exit('No direct script access allowed');

if (!function_exists('formatDate')) {
    function formatDate($date)
    {
        $months = ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agt','Sep','Okt','Nov','Des'];
        $timestamp = strtotime($date);
        return date('d', $timestamp).' '.$months[date('n',$timestamp)-1].' '.date('Y H:i',$timestamp);
    }
}

if (!function_exists('truncate')) {
    function truncate($text, $length = 150)
    {
        return strlen($text) > $length
            ? substr($text, 0, $length) . '...'
            : $text;
    }
}

if (!function_exists('getJurusanName')) {
    function getJurusanName($slug)
    {
        return [
            'sistem-informasi' => 'Sistem Informasi',
            'pendidikan-teknologi-informasi' => 'Pendidikan Teknologi Informasi',
            'teknik-industri' => 'Teknik Industri'
        ][$slug] ?? $slug;
    }
}
