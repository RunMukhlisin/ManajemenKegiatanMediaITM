<?php
//==========================================
// Models/Category_model.php
// ==========================================
defined('BASEPATH') OR exit('No direct script access allowed');

class Category_model extends CI_Model {

    public function get_all() {
        return $this->db
            ->order_by('name', 'ASC')
            ->get('categories')
            ->result_array();
    }

    public function get_by_slug($slug) {
        return $this->db
            ->where('slug', $slug)
            ->get('categories')
            ->row_array();
    }

    public function get_by_id($id) {
        return $this->db
            ->where('id', $id)
            ->get('categories')
            ->row_array();
    }
}
?>