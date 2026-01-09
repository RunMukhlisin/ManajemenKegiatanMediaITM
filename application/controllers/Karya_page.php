<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Karya_page extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Karya_model');
        $this->load->model('Category_model');
    }

    public function index()
    {
        // Ambil parameter jurusan dari URL
        $jurusan_slug = $this->input->get('jurusan');

        // List jurusan
        $jurusan_list = [
            'sistem-informasi' => 'Sistem Informasi',
            'pendidikan-teknologi-informasi' => 'Pendidikan Teknologi Informasi',
            'teknik-industri' => 'Teknik Industri'
        ];

        // Default jurusan jika tidak ada parameter
        if (!$jurusan_slug || !isset($jurusan_list[$jurusan_slug])) {
            $jurusan_slug = 'sistem-informasi';
        }

        $data['jurusan_slug'] = $jurusan_slug;
        $data['jurusan_name'] = $jurusan_list[$jurusan_slug];
        $data['jurusan_list'] = $jurusan_list;

        // Ambil karya berdasarkan jurusan
        $data['karya_list'] = $this->Karya_model->get_by_jurusan($jurusan_slug);

        // Ambil categories untuk navbar
        $data['categories'] = $this->Category_model->get_all();

        $this->load->view('frontend/karya/index', $data);
    }

    public function detail($id)
    {
        // Ambil detail karya berdasarkan ID
        $karya = $this->Karya_model->get_by_id($id);

        if (!$karya) {
            show_404();
        }

        // List jurusan untuk nama lengkap
        $jurusan_list = [
            'sistem-informasi' => 'Sistem Informasi',
            'pendidikan-teknologi-informasi' => 'Pendidikan Teknologi Informasi',
            'teknik-industri' => 'Teknik Industri'
        ];

        $data['karya'] = $karya;
        $data['jurusan_name'] = isset($jurusan_list[$karya->jurusan]) ? $jurusan_list[$karya->jurusan] : $karya->jurusan;
        $data['title'] = $karya->title;

        // Ambil karya terkait (dari jurusan yang sama)
        $data['related'] = $this->Karya_model->get_related($karya->jurusan, $karya->id, 4);

        $this->load->view('frontend/karya/detail', $data);
    }
}