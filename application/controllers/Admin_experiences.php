<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin_experiences extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Experience_model');
        $this->load->library('upload');
        $this->load->library('user_agent');

        if (!$this->session->userdata('login')) {
            redirect('auth');
        }
    }

    public function index()
    {
        $data['title'] = 'Dokumentasi';
        $data['experiences'] = $this->Experience_model->get_all();

 $this->load->view('templates/header', $data);
    $this->load->view('templates/sidebar', $data);
    $this->load->view('admin/experience/index', $data);  // Ubah dari admin/experience/index ke experience/index
    $this->load->view('templates/footer');
    }

    public function store()
    {
        // Upload thumbnail
        $thumbnail = '';
        if (!empty($_FILES['thumbnail']['name'])) {
            $config['upload_path'] = './uploads/experience/';
            $config['allowed_types'] = 'jpg|jpeg|png';
            $config['encrypt_name'] = TRUE;

            $this->upload->initialize($config);

            if ($this->upload->do_upload('thumbnail')) {
                $thumbnail = 'uploads/experience/' . $this->upload->data('file_name');
            }
        }

        $data = [
            'title' => $this->input->post('title'),
            'description' => $this->input->post('description'),
            'year' => $this->input->post('year'),
            'display_order' => $this->input->post('display_order'),
            'thumbnail' => $thumbnail,
            'is_active' => $this->input->post('is_active') ? 1 : 0,
        ];

        $experience_id = $this->Experience_model->insert($data);

        // Upload multiple photos
        if (!empty($_FILES['photos']['name'][0])) {
            $files = $_FILES['photos'];

            for ($i = 0; $i < count($files['name']); $i++) {

                $_FILES['single']['name'] = $files['name'][$i];
                $_FILES['single']['type'] = $files['type'][$i];
                $_FILES['single']['tmp_name'] = $files['tmp_name'][$i];
                $_FILES['single']['error'] = $files['error'][$i];
                $_FILES['single']['size'] = $files['size'][$i];

                $config['upload_path'] = './uploads/experience/photos/';
                $config['allowed_types'] = 'jpg|jpeg|png';
                $config['encrypt_name'] = TRUE;

                $this->upload->initialize($config);

                if ($this->upload->do_upload('single')) {
                    $photo_url = 'uploads/experience/photos/' . $this->upload->data('file_name');
                    $this->Experience_model->insert_photo($experience_id, $photo_url);
                }
            }
        }

        $this->session->set_flashdata('success', 'Experience berhasil ditambahkan!');
        redirect('experiences');  // Ubah dari admin/experiences ke experiences
    }

    public function update($id)
    {
        $exp = $this->Experience_model->get_by_id($id);

        // Upload thumbnail baru
        $thumbnail = $exp->thumbnail;
        if (!empty($_FILES['thumbnail']['name'])) {

            $config['upload_path'] = './uploads/experience/';
            $config['allowed_types'] = 'jpg|jpeg|png';
            $config['encrypt_name'] = TRUE;

            $this->upload->initialize($config);

            if ($this->upload->do_upload('thumbnail')) {

                if ($exp->thumbnail && file_exists($exp->thumbnail)) {
                    unlink($exp->thumbnail);
                }

                $thumbnail = 'uploads/experience/' . $this->upload->data('file_name');
            }
        }

        $data = [
            'title' => $this->input->post('title'),
            'description' => $this->input->post('description'),
            'year' => $this->input->post('year'),
            'display_order' => $this->input->post('display_order'),
            'thumbnail' => $thumbnail,
            'is_active' => $this->input->post('is_active') ? 1 : 0,
        ];

        $this->Experience_model->update($id, $data);

        // Upload foto tambahan
        if (!empty($_FILES['photos']['name'][0])) {

            $files = $_FILES['photos'];

            for ($i = 0; $i < count($files['name']); $i++) {

                $_FILES['single']['name'] = $files['name'][$i];
                $_FILES['single']['type'] = $files['type'][$i];
                $_FILES['single']['tmp_name'] = $files['tmp_name'][$i];
                $_FILES['single']['error'] = $files['error'][$i];
                $_FILES['single']['size'] = $files['size'][$i];

                $config['upload_path'] = './uploads/experience/photos/';
                $config['allowed_types'] = 'jpg|jpeg|png';
                $config['encrypt_name'] = TRUE;

                $this->upload->initialize($config);

                if ($this->upload->do_upload('single')) {
                    $photo_url = 'uploads/experience/photos/' . $this->upload->data('file_name');
                    $this->Experience_model->insert_photo($id, $photo_url);
                }
            }
        }

        $this->session->set_flashdata('success', 'Experience berhasil diupdate!');
        redirect('experiences');  // Ubah dari admin/experiences ke experiences
    }

    public function delete($id)
    {
        $this->Experience_model->delete($id);
        $this->session->set_flashdata('success', 'Experience berhasil dihapus!');
        redirect('experiences');  // Ubah dari admin/experiences ke experiences
    }

    public function delete_photo($id)
    {
        $photo = $this->Experience_model->get_photo($id);

        if ($photo) {
            if (file_exists($photo->photo_url)) {
                unlink($photo->photo_url);
            }
            $this->db->delete('experience_photos', ['id' => $id]);
            $this->session->set_flashdata('success', 'Foto berhasil dihapus!');
        }

        redirect($this->agent->referrer());
    }
}