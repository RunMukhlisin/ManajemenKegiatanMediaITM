<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin_karya extends CI_Controller {

    public function __construct()
    {
        parent::__construct();

        if (!$this->session->userdata('login')) {
            redirect('auth');
        }

        $this->load->model('Karya_model');
        $this->load->library('upload');
    }

    public function index()
    {
        $data['title'] = 'Karya Mahasiswa';
        $data['works'] = $this->Karya_model->get_all();

        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar', $data);
        $this->load->view('admin/karya/index', $data);
        $this->load->view('templates/footer');
    }

    public function store()
    {
        $data = [
            'title'       => $this->input->post('title'),
            'description' => $this->input->post('description'),
            'jurusan'     => $this->input->post('jurusan'),
            'created_at'  => date('Y-m-d H:i:s')  // Tambahkan ini
        ];

        if (!empty($_FILES['image']['name'])) {

            $config['upload_path']   = './uploads/student_works/images/';
            $config['allowed_types'] = 'jpg|jpeg|png|webp';
            $config['max_size']      = 2048;
            $config['encrypt_name']  = TRUE;

            $this->upload->initialize($config);

            if ($this->upload->do_upload('image')) {
                $data['image'] = $this->upload->data('file_name');
            }
        }

        if ($this->Karya_model->insert($data)) {
            $this->session->set_flashdata('success', 'Karya berhasil ditambahkan!');
        } else {
            $this->session->set_flashdata('error', 'Gagal menambahkan karya!');
        }

        redirect('student_works');  // Ubah dari admin/karya ke student_works
    }

    public function update($id)
    {
        $data = [
            'title'       => $this->input->post('title'),
            'description' => $this->input->post('description'),
            'jurusan'     => $this->input->post('jurusan'),
            'updated_at'  => date('Y-m-d H:i:s')  // Tambahkan ini
        ];

        // Cek jika ada upload gambar baru
        if (!empty($_FILES['image']['name'])) {

            // Hapus gambar lama jika ada
            $old_work = $this->Karya_model->get_by_id($id);
            if ($old_work && $old_work->image && file_exists('./uploads/student_works/images/'.$old_work->image)) {
                unlink('./uploads/student_works/images/'.$old_work->image);
            }

            $config['upload_path']   = './uploads/student_works/images/';
            $config['allowed_types'] = 'jpg|jpeg|png|webp';
            $config['max_size']      = 2048;
            $config['encrypt_name']  = TRUE;

            $this->upload->initialize($config);

            if ($this->upload->do_upload('image')) {
                $data['image'] = $this->upload->data('file_name');
            }
        }

        if ($this->Karya_model->update($id, $data)) {
            $this->session->set_flashdata('success', 'Karya berhasil diupdate!');
        } else {
            $this->session->set_flashdata('error', 'Gagal mengupdate karya!');
        }

        redirect('student_works');  // Ubah dari admin/karya ke student_works
    }

    public function delete($id)
    {
        // Hapus gambar jika ada
        $work = $this->Karya_model->get_by_id($id);
        if ($work && $work->image && file_exists('./uploads/student_works/images/'.$work->image)) {
            unlink('./uploads/student_works/images/'.$work->image);
        }

        if ($this->Karya_model->delete($id)) {
            $this->session->set_flashdata('success', 'Karya berhasil dihapus!');
        } else {
            $this->session->set_flashdata('error', 'Gagal menghapus karya!');
        }

        redirect('student_works');  // Ubah dari admin/karya ke student_works
    }
}