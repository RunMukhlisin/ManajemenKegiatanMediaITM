<?php
// ==========================================
// Models/Agendas_model.php
// ==========================================
defined('BASEPATH') OR exit('No direct script access allowed');

class Agendas_model extends CI_Model {

    public function get_active_agendas($limit = 3) {
        return $this->db
            ->where('is_active', TRUE)
            ->where('event_date >=', date('Y-m-d'))
            ->order_by('event_date', 'ASC')
            ->limit($limit)
            ->get('agendas')
            ->result_array();
    }

    public function get_all_active() {
        return $this->db
            ->where('is_active', TRUE)
            ->order_by('event_date', 'ASC')
            ->get('agendas')
            ->result_array();
    }

    public function get_by_id($id) {
        return $this->db
            ->where('id', $id)
            ->get('agendas')
            ->row_array();
    }
}
?>