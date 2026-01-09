<?php
defined('BASEPATH') OR exit('No direct script access allowed');

function format_date($date)
{
    $months = ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agt','Sep','Okt','Nov','Des'];
    $time = strtotime($date);
    return date('d', $time).' '.$months[date('n',$time)-1].' '.date('Y H:i', $time);
}

function truncate_text($text, $length = 150)
{
    return strlen($text) > $length
        ? substr($text, 0, $length).'...'
        : $text;
}

function jurusan_name($slug)
{
    $map = [
        'sistem-informasi' => 'Sistem Informasi',
        'pendidikan-teknologi-informasi' => 'Pendidikan Teknologi Informasi',
        'teknik-industri' => 'Teknik Industri'
    ];
    return $map[$slug] ?? $slug;
}
