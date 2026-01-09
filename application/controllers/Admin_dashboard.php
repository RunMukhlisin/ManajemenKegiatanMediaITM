<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin_dashboard extends CI_Controller {

    public function __construct()
    {
        parent::__construct();

        // Pastikan user login
        if (!$this->session->userdata('login')) {
            redirect('auth');
        }
    }

    public function index()
    {
        $data['title'] = 'Dashboard';

        /* =======================
           STAT CARD
        ======================= */
        $data['total_artikel'] = $this->db->count_all('articles');

        $data['si']  = $this->db->where('jurusan', 'sistem-informasi')
                                ->from('student_works')
                                ->count_all_results();

        $data['pti'] = $this->db->where('jurusan', 'pendidikan-teknologi-informasi')
                                ->from('student_works')
                                ->count_all_results();

        $data['ti']  = $this->db->where('jurusan', 'teknik-industri')
                                ->from('student_works')
                                ->count_all_results();

        /* =======================
           ARTIKEL TERBARU
        ======================= */
        $data['articles'] = $this->db
            ->select('articles.*, categories.name AS category_name')
            ->from('articles')
            ->join('categories', 'categories.id = articles.category_id', 'left')
            ->order_by('articles.created_at', 'DESC')
            ->limit(10)
            ->get()
            ->result();

        /* =======================
           KATEGORI + JUMLAH ARTIKEL
        ======================= */
        $data['category_stats'] = $this->db
            ->select('categories.name, COUNT(articles.id) AS total')
            ->from('categories')
            ->join('articles', 'articles.category_id = categories.id', 'left')
            ->group_by('categories.id')
            ->get()
            ->result();

        /* =======================
           AGENDA TERDEKAT
        ======================= */
        $data['agendas'] = $this->db
            ->where('is_active', 1)
            ->where('event_date >=', date('Y-m-d'))
            ->order_by('event_date', 'ASC')
            ->limit(3)
            ->get('agendas')
            ->result();

        /* =======================
           LOAD VIEW
        ======================= */
        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar', $data);
        $this->load->view('admin/dashboard/index', $data);
        $this->load->view('templates/footer');
    }
}
