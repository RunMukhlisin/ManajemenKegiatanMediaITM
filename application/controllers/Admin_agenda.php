<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin_agenda extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Agenda_model');
        $this->load->library('form_validation');

        if (!$this->session->userdata('login')) {
            redirect('auth');
        }
    }

    public function index()
    {
        $data['title']   = 'Kelola Agenda';
        $data['agendas'] = $this->Agenda_model->get_all();

        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar', $data);
        $this->load->view('admin/agenda/index', $data);
        $this->load->view('templates/footer');
    }

    public function store()
    {
        // Validasi input
        $this->form_validation->set_rules('title', 'Judul', 'required|trim');
        $this->form_validation->set_rules('event_date', 'Tanggal', 'required');
        $this->form_validation->set_rules('start_time', 'Waktu Mulai', 'required');
        $this->form_validation->set_rules('end_time', 'Waktu Selesai', 'required');
        $this->form_validation->set_rules('location', 'Lokasi', 'required|trim');

        if ($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata('error', validation_errors());
            redirect('agenda');
            return;
        }

        $data = [
            'title'       => $this->input->post('title', true),
            'description' => $this->input->post('description', true),
            'event_date'  => $this->input->post('event_date'),
            'start_time'  => $this->input->post('start_time'),
            'end_time'    => $this->input->post('end_time'),
            'location'    => $this->input->post('location', true),
            'is_active'   => $this->input->post('is_active') ? 1 : 0,
            'created_at'  => date('Y-m-d H:i:s')
        ];

        if ($this->Agenda_model->insert($data)) {
            $this->session->set_flashdata('success', 'Agenda berhasil ditambahkan!');
        } else {
            $this->session->set_flashdata('error', 'Gagal menambahkan agenda!');
        }

        redirect('agenda');
    }

    public function update($id)
{
    // Validasi input
    $this->form_validation->set_rules('title', 'Judul', 'required|trim');
    $this->form_validation->set_rules('event_date', 'Tanggal', 'required');
    $this->form_validation->set_rules('start_time', 'Waktu Mulai', 'required');
    $this->form_validation->set_rules('end_time', 'Waktu Selesai', 'required');
    $this->form_validation->set_rules('location', 'Lokasi', 'required|trim');

    if ($this->form_validation->run() == FALSE) {
        $this->session->set_flashdata('error', validation_errors());
        redirect('agenda');
        return;
    }

    // Cek apakah agenda exists
    $agenda = $this->Agenda_model->get_by_id($id);
    if (!$agenda) {
        $this->session->set_flashdata('error', 'Agenda tidak ditemukan!');
        redirect('agenda');
        return;
    }

    $data = [
        'title'       => $this->input->post('title', true),
        'description' => $this->input->post('description', true),
        'event_date'  => $this->input->post('event_date'),
        'start_time'  => $this->input->post('start_time'),
        'end_time'    => $this->input->post('end_time'),
        'location'    => $this->input->post('location', true),
        'is_active'   => $this->input->post('is_active') ? 1 : 0
        // HAPUS BARIS INI: 'updated_at'  => date('Y-m-d H:i:s')
    ];

    if ($this->Agenda_model->update($id, $data)) {
        $this->session->set_flashdata('success', 'Agenda berhasil diupdate!');
    } else {
        $this->session->set_flashdata('error', 'Gagal mengupdate agenda!');
    }

    redirect('agenda');
}

    public function delete($id)
    {
        // Cek apakah agenda exists
        $agenda = $this->Agenda_model->get_by_id($id);
        if (!$agenda) {
            $this->session->set_flashdata('error', 'Agenda tidak ditemukan!');
            redirect('agenda');
            return;
        }

        if ($this->Agenda_model->delete($id)) {
            $this->session->set_flashdata('success', 'Agenda berhasil dihapus!');
        } else {
            $this->session->set_flashdata('error', 'Gagal menghapus agenda!');
        }

        redirect('agenda');
    }
}