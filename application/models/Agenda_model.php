<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Agenda_model extends CI_Model {

    public function get_active($limit = 3)
    {
        return $this->db
            ->where('is_active', 1)
            ->where('event_date >=', date('Y-m-d'))  // Tambahkan filter: hanya agenda yang belum lewat
            ->order_by('event_date', 'ASC')
            ->limit($limit)
            ->get('agendas')
            ->result_array();  // Ubah ke result_array() untuk konsistensi
    }

    public function get_all()
    {
        return $this->db->order_by('event_date', 'DESC')
                        ->get('agendas')
                        ->result();
    }

    public function get_by_id($id)
    {
        return $this->db->get_where('agendas', ['id' => $id])->row();
    }

    public function insert($data)
    {
        return $this->db->insert('agendas', $data);
    }

    // UBAH NAMA INI: dari update_data() menjadi update()
    public function update($id, $data)
    {
        return $this->db->where('id', $id)
                        ->update('agendas', $data);
    }

    public function delete($id)
    {
        return $this->db->delete('agendas', ['id' => $id]);
    }

    // Bonus: Method untuk get upcoming agendas (agenda yang akan datang)
    public function get_upcoming($limit = 5)
    {
        return $this->db
            ->where('is_active', 1)
            ->where('event_date >=', date('Y-m-d'))
            ->order_by('event_date', 'ASC')
            ->limit($limit)
            ->get('agendas')
            ->result_array();
    }

    // Bonus: Method untuk count active agendas
    public function count_active()
    {
        return $this->db
            ->where('is_active', 1)
            ->where('event_date >=', date('Y-m-d'))
            ->count_all_results('agendas');
    }
}