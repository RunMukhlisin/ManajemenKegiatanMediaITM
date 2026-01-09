<?php
// ==========================================
// Models/Student_work_model.php
// ==========================================

defined('BASEPATH') OR exit('No direct script access allowed');

class Student_work_model extends CI_Model {

    /**
     * Ambil karya terbaru berdasarkan jurusan
     *
     * @param string $jurusan
     * @return array|null
     */
    public function get_latest_by_jurusan($jurusan) {
        return $this->db
            ->where('jurusan', $jurusan)
            ->order_by('created_at', 'DESC')
            ->limit(1)
            ->get('student_works')
            ->row_array();
    }

    /**
     * Ambil daftar karya berdasarkan jurusan
     *
     * @param string $jurusan
     * @param int|null $limit
     * @param int $offset
     * @return array
     */
    public function get_by_jurusan($jurusan, $limit = null, $offset = 0) {
        $this->db->where('jurusan', $jurusan)
                 ->order_by('created_at', 'DESC');

        if ($limit !== null) {
            $this->db->limit($limit, $offset);
        }

        return $this->db->get('student_works')->result_array();
    }

    /**
     * Hitung jumlah karya berdasarkan jurusan
     *
     * @param string $jurusan
     * @return int
     */
    public function count_by_jurusan($jurusan) {
        return $this->db
            ->where('jurusan', $jurusan)
            ->count_all_results('student_works');
    }

    /**
     * Ambil karya berdasarkan ID
     *
     * @param int $id
     * @return array|null
     */
    public function get_by_id($id) {
        return $this->db
            ->where('id', $id)
            ->get('student_works')
            ->row_array();
    }
}
