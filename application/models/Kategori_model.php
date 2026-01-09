<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Kategori_model extends CI_Model {

    public function get_all()
    {
        return $this->db->order_by('name', 'ASC')
                        ->get('categories')
                        ->result();
    }
}
