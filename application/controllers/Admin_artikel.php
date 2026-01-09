<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin_artikel extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Artikel_model');
        $this->load->model('Category_model');
        $this->load->library('upload');
        $this->load->library('session');
        $this->load->helper(['url', 'form']);
        
        // Cek login - PENTING!
        if (!$this->session->userdata('login')) {
            redirect('auth');
        }
    }

    public function index()
    {
        $data['title'] = 'Kelola Artikel';
        $data['artikel'] = $this->Artikel_model->get_all();
        
        // Convert object to array untuk view - PERBAIKAN
        $categories_obj = $this->Category_model->get_all();
        $data['categories'] = [];
        
        if (!empty($categories_obj)) {
            foreach ($categories_obj as $cat) {
                $data['categories'][] = [
                    'id' => isset($cat->id) ? $cat->id : (isset($cat['id']) ? $cat['id'] : 0),
                    'name' => isset($cat->name) ? $cat->name : (isset($cat['name']) ? $cat['name'] : 'Unknown')
                ];
            }
        }
        
        // Load view yang benar
        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar', $data);
        $this->load->view('admin/artikel/index', $data);
        $this->load->view('templates/footer');
    }

    public function store()
    {
        $title        = $this->input->post('title');
        $slug         = $this->input->post('slug');
        $excerpt      = $this->input->post('excerpt');
        $content      = $this->input->post('content');
        $category_id  = $this->input->post('category_id');
        $status       = $this->input->post('status');
        $author_name  = $this->input->post('author_name');
        $is_hot_news  = $this->input->post('is_hot_news') ? 1 : 0;
        $is_headline  = $this->input->post('is_headline') ? 1 : 0;

        // Validasi input
        if (empty($title) || empty($content) || empty($category_id)) {
            $this->session->set_flashdata('error', 'Title, Content, dan Kategori wajib diisi!');
            redirect('admin/artikel'); // ← PERBAIKAN
            return;
        }

        // Generate slug jika kosong
        if (empty($slug)) {
            $slug = $this->generate_slug($title);
        } else {
            $slug = $this->generate_slug($slug);
        }

        // Pastikan slug unique
        $slug = $this->make_unique_slug($slug);

        // Pastikan folder upload ada
        if (!is_dir('./uploads/articles/')) {
            mkdir('./uploads/articles/', 0777, true);
        }

        // Konfigurasi upload
        $config['upload_path']   = './uploads/articles/';
        $config['allowed_types'] = 'jpg|jpeg|png|gif';
        $config['max_size']      = 2048; // 2MB
        $config['encrypt_name']  = TRUE;

        $this->upload->initialize($config);

        $featured_image = null;
        
        // Upload gambar
        if (!empty($_FILES['featured_image']['name'])) {
            if ($this->upload->do_upload('featured_image')) {
                $featured_image = 'uploads/articles/' . $this->upload->data('file_name');
            } else {
                // Jika upload gagal
                $error = $this->upload->display_errors('', '');
                $this->session->set_flashdata('error', 'Upload gambar gagal: ' . $error);
                redirect('admin/artikel'); // ← PERBAIKAN
                return;
            }
        }

        // Data untuk disimpan
        $data = [
            'title'          => $title,
            'slug'           => $slug,
            'excerpt'        => $excerpt,
            'content'        => $content,
            'category_id'    => $category_id,
            'status'         => $status,
            'author_name'    => $author_name ?: 'Admin',
            'is_hot_news'    => $is_hot_news,
            'is_headline'    => $is_headline,
            'featured_image' => $featured_image,
            'views'          => 0,
            'published_at'   => ($status == 'published') ? date('Y-m-d H:i:s') : null,
            'created_at'     => date('Y-m-d H:i:s'),
            'updated_at'     => date('Y-m-d H:i:s')
        ];

        if ($this->Artikel_model->insert($data)) {
            $this->session->set_flashdata('success', 'Artikel berhasil ditambahkan!');
        } else {
            $this->session->set_flashdata('error', 'Gagal menambahkan artikel!');
        }

        redirect('admin/artikel'); // ← PERBAIKAN
    }

    public function update($id)
    {
        $title        = $this->input->post('title');
        $slug         = $this->input->post('slug');
        $excerpt      = $this->input->post('excerpt');
        $content      = $this->input->post('content');
        $category_id  = $this->input->post('category_id');
        $status       = $this->input->post('status');
        $is_hot_news  = $this->input->post('is_hot_news') ? 1 : 0;
        $is_headline  = $this->input->post('is_headline') ? 1 : 0;

        // Validasi input
        if (empty($title) || empty($content) || empty($category_id)) {
            $this->session->set_flashdata('error', 'Title, Content, dan Kategori wajib diisi!');
            redirect('admin/artikel'); // ← PERBAIKAN
            return;
        }

        // Generate slug jika kosong
        if (empty($slug)) {
            $slug = $this->generate_slug($title);
        } else {
            $slug = $this->generate_slug($slug);
        }

        // Pastikan slug unique (kecuali untuk artikel ini sendiri)
        $slug = $this->make_unique_slug($slug, $id);

        // Pastikan folder upload ada
        if (!is_dir('./uploads/articles/')) {
            mkdir('./uploads/articles/', 0777, true);
        }

        $config['upload_path']   = './uploads/articles/';
        $config['allowed_types'] = 'jpg|jpeg|png|gif';
        $config['max_size']      = 2048;
        $config['encrypt_name']  = TRUE;

        $this->upload->initialize($config);

        // Ambil artikel lama
        $article = $this->Artikel_model->get_by_id($id);
        
        if (!$article) {
            $this->session->set_flashdata('error', 'Artikel tidak ditemukan!');
            redirect('admin/artikel'); // ← PERBAIKAN
            return;
        }
        
        $featured_image = $article->featured_image;

        // Jika upload gambar baru
        if (!empty($_FILES['featured_image']['name'])) {
            if ($this->upload->do_upload('featured_image')) {
                // Hapus gambar lama jika ada
                if ($featured_image && file_exists('./' . $featured_image)) {
                    unlink('./' . $featured_image);
                }
                $featured_image = 'uploads/articles/' . $this->upload->data('file_name');
            } else {
                $error = $this->upload->display_errors('', '');
                $this->session->set_flashdata('error', 'Upload gambar gagal: ' . $error);
                redirect('admin/artikel'); // ← PERBAIKAN
                return;
            }
        }

        $data = [
            'title'          => $title,
            'slug'           => $slug,
            'excerpt'        => $excerpt,
            'content'        => $content,
            'category_id'    => $category_id,
            'status'         => $status,
            'is_hot_news'    => $is_hot_news,
            'is_headline'    => $is_headline,
            'featured_image' => $featured_image,
            'updated_at'     => date('Y-m-d H:i:s')
        ];

        // Update published_at jika status berubah jadi published
        if ($status == 'published' && $article->status != 'published') {
            $data['published_at'] = date('Y-m-d H:i:s');
        }

        if ($this->Artikel_model->update($id, $data)) {
            $this->session->set_flashdata('success', 'Artikel berhasil diupdate!');
        } else {
            $this->session->set_flashdata('error', 'Gagal mengupdate artikel!');
        }

        redirect('admin/artikel'); // ← PERBAIKAN
    }

    public function delete($id)
    {
        $article = $this->Artikel_model->get_by_id($id);

        if (!$article) {
            $this->session->set_flashdata('error', 'Artikel tidak ditemukan!');
            redirect('admin/artikel'); // ← PERBAIKAN
            return;
        }

        // Hapus file gambar jika ada
        if ($article->featured_image && file_exists('./' . $article->featured_image)) {
            unlink('./' . $article->featured_image);
        }

        if ($this->Artikel_model->delete($id)) {
            $this->session->set_flashdata('success', 'Artikel berhasil dihapus!');
        } else {
            $this->session->set_flashdata('error', 'Gagal menghapus artikel!');
        }

        redirect('admin/artikel'); // ← PERBAIKAN
    }

    // Helper function untuk generate slug
    private function generate_slug($text)
    {
        // Lowercase
        $text = strtolower($text);
        
        // Replace non letter or digits by -
        $text = preg_replace('~[^\pL\d]+~u', '-', $text);
        
        // Transliterate (handle karakter Indonesia)
        $text = iconv('utf-8', 'us-ascii//TRANSLIT//IGNORE', $text);
        
        // Remove unwanted characters
        $text = preg_replace('~[^-\w]+~', '', $text);
        
        // Trim
        $text = trim($text, '-');
        
        // Remove duplicate -
        $text = preg_replace('~-+~', '-', $text);
        
        // Jika kosong, generate random
        if (empty($text)) {
            return 'artikel-' . time();
        }
        
        return $text;
    }

    // Helper function untuk membuat slug unique
    private function make_unique_slug($slug, $id = null)
    {
        $original_slug = $slug;
        $counter = 1;

        while (true) {
            // Cek apakah slug sudah ada
            $this->db->where('slug', $slug);
            if ($id) {
                $this->db->where('id !=', $id);
            }
            $existing = $this->db->get('articles')->row();

            if (!$existing) {
                // Slug belum ada, bisa digunakan
                break;
            }

            // Jika sudah ada, tambahkan counter
            $slug = $original_slug . '-' . $counter;
            $counter++;
        }

        return $slug;
    }
}