<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Jurusan_model extends CI_Model {

    public function get_all() {
        return [
            'sistem-informasi' => 'Sistem Informasi',
            'pendidikan-teknologi-informasi' => 'Pendidikan Teknologi Informasi',
            'teknik-industri' => 'Teknik Industri'
        ];
    }
}
