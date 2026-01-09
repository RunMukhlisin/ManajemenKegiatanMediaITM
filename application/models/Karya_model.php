<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Karya_model extends CI_Model {

    public function get_all()
    {
        $this->db->order_by('created_at', 'DESC');
        return $this->db->get('student_works')->result();
    }

    public function get_by_jurusan($jurusan)
    {
        $this->db->where('jurusan', $jurusan);
        $this->db->order_by('created_at', 'DESC');
        return $this->db->get('student_works')->result_array();
    }

    public function get_by_id($id)
    {
        return $this->db->get_where('student_works', ['id' => $id])->row();
    }

    public function get_related($jurusan, $current_id, $limit = 4)
    {
        $this->db->where('jurusan', $jurusan);
        $this->db->where('id !=', $current_id);
        $this->db->order_by('created_at', 'DESC');
        $this->db->limit($limit);
        return $this->db->get('student_works')->result();
    }

    public function insert($data)
    {
        return $this->db->insert('student_works', $data);
    }

    public function update($id, $data)
    {
        $this->db->where('id', $id);
        return $this->db->update('student_works', $data);
    }

    public function delete($id)
    {
        $this->db->where('id', $id);
        return $this->db->delete('student_works');
    }
}