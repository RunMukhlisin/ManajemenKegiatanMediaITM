<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Home extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Article_model');
        $this->load->model('Category_model');
        $this->load->model('Student_work_model');
        $this->load->model('Agendas_model');
        $this->load->helper('text');
        $this->load->library('pagination');
    }

    public function index() {
        $data = array();
        
        // Get categories
        $categories = $this->Category_model->get_all();
        $data['categories'] = $categories ? $categories : array();
        
        // Get hot news
        $hotNews = $this->Article_model->get_hot_news(5);
        $data['hotNews'] = $hotNews ? $hotNews : array();
        
        // Get headline
        $data['headline'] = $this->Article_model->get_headline();
        
        // Filter berdasarkan kategori
        $selected_category = $this->input->get('category', TRUE);
        $data['selected_category'] = $selected_category ? $selected_category : '';
        $data['category_info'] = null;
        
        $category_id = null;
        if (!empty($selected_category)) {
            $category_info = $this->Category_model->get_by_slug($selected_category);
            if ($category_info) {
                $data['category_info'] = $category_info;
                $category_id = $category_info['id'];
            }
        }
        
        // Pagination configuration
        $per_page = 4;
        $total_rows = $this->Article_model->count_published($category_id);
        
        $config['base_url'] = base_url('home/index');
        $config['total_rows'] = $total_rows;
        $config['per_page'] = $per_page;
        $config['page_query_string'] = TRUE;
        $config['query_string_segment'] = 'page';
        $config['reuse_query_string'] = TRUE;
        $config['num_links'] = 2;
        $config['use_page_numbers'] = FALSE;
        
        // Pagination styling for Bootstrap 5
        $config['full_tag_open'] = '<ul class="pagination">';
        $config['full_tag_close'] = '</ul>';
        $config['first_link'] = FALSE;
        $config['last_link'] = FALSE;
        $config['prev_link'] = '&laquo;';
        $config['prev_tag_open'] = '<li class="page-item">';
        $config['prev_tag_close'] = '</li>';
        $config['next_link'] = '&raquo;';
        $config['next_tag_open'] = '<li class="page-item">';
        $config['next_tag_close'] = '</li>';
        $config['cur_tag_open'] = '<li class="page-item active"><span class="page-link">';
        $config['cur_tag_close'] = '</span></li>';
        $config['num_tag_open'] = '<li class="page-item">';
        $config['num_tag_close'] = '</li>';
        $config['attributes'] = array('class' => 'page-link');
        
        $this->pagination->initialize($config);
        
        // Get page number safely
        $page_param = $this->input->get('page', TRUE);
        $current_page = 0;
        
        if ($page_param !== null && $page_param !== '' && is_numeric($page_param)) {
            $current_page = max(0, (int)$page_param);
        }
        
        // Calculate offset
        $offset = $current_page;
        
        // Get latest news with pagination
        $latestNews = $this->Article_model->get_latest_news($per_page, $offset, $category_id);
        $data['latestNews'] = $latestNews ? $latestNews : array();
        $data['pagination'] = $this->pagination->create_links();
        $data['total_articles'] = $total_rows;
        $data['current_page'] = ($current_page / $per_page) + 1;
        
        // Get student works by jurusan
        $jurusan_list = array('sistem-informasi', 'pendidikan-teknologi-informasi', 'teknik-industri');
        $data['jurusanList'] = $jurusan_list;
        $data['studentWorksByJurusan'] = array();
        
        foreach ($jurusan_list as $jurusan) {
            $work = $this->Student_work_model->get_latest_by_jurusan($jurusan);
            if ($work) {
                $data['studentWorksByJurusan'][$jurusan] = $work;
            }
        }
        
        // Get agendas
        $agendas = $this->Agendas_model->get_active_agendas(3);
        $data['agendas'] = $agendas ? $agendas : array();
        
        $this->load->view('frontend/home/index', $data);
    }
}