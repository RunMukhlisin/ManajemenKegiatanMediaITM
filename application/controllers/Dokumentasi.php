<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dokumentasi extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Experience_model');
    }

    public function index()
    {
        // Ambil semua experience yang aktif
        $data['title'] = 'Dokumentasi Pengalaman';
        $data['experiences'] = $this->Experience_model->get_all_active();

        // Load views
        $this->load->view('frontend/dokumentasi/index', $data);
    }

    public function detail($id)
    {
        // Ambil detail experience berdasarkan ID
        $experience = $this->Experience_model->get_by_id($id);

        if (!$experience || !$experience->is_active) {
            show_404();
        }

        // Ambil foto-foto dari experience
        $data['title'] = $experience->title;
        $data['experience'] = $experience;
        $data['photos'] = $this->Experience_model->get_photos($id);

        // Load views
        $this->load->view('frontend/dokumentasi/detail', $data);
    }
}