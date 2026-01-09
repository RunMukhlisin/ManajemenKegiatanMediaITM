<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->database();
        $this->load->library('session');
    }

    /**
     * Menampilkan halaman login/register
     * Method ini dipanggil ketika akses: /auth atau /login
     */
    public function index()
    {
        // Jika sudah login, redirect ke dashboard
        if ($this->session->userdata('login')) {
            redirect('dashboard');
        }
        
        $this->load->view('auth/index');
    }

    /**
     * Proses registrasi (via AJAX)
     */
    public function register()
    {
        // Set header JSON
        header('Content-Type: application/json');
        
        $name     = $this->input->post('name');
        $email    = $this->input->post('email');
        $password = $this->input->post('password');

        // Validasi input kosong
        if (empty($name) || empty($email) || empty($password)) {
            echo json_encode([
                'status' => 'error',
                'message' => 'Semua field wajib diisi'
            ]);
            return;
        }

        // Validasi format email
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            echo json_encode([
                'status' => 'error',
                'message' => 'Format email tidak valid'
            ]);
            return;
        }

        // Cek email sudah terdaftar atau belum
        $cek = $this->db->get_where('users', ['email' => $email])->row();
        if ($cek) {
            echo json_encode([
                'status' => 'error',
                'message' => 'Email sudah terdaftar'
            ]);
            return;
        }

        // Insert data user baru
        $data = [
            'name'       => $name,
            'email'      => $email,
            'password'   => md5($password), // CATATAN: Gunakan password_hash() untuk keamanan lebih baik
            'created_at' => date('Y-m-d H:i:s')
        ];

        $this->db->insert('users', $data);

        echo json_encode([
            'status' => 'success',
            'message' => 'Registrasi berhasil! Silakan login.'
        ]);
    }

    /**
     * Proses login (via AJAX)
     */
    public function login()
    {
        // Set header JSON
        header('Content-Type: application/json');
        
        $email    = $this->input->post('email');
        $password = $this->input->post('password');

        // Validasi input kosong
        if (empty($email) || empty($password)) {
            echo json_encode([
                'status' => 'error',
                'message' => 'Email dan password wajib diisi'
            ]);
            return;
        }

        // Cari user berdasarkan email
        $user = $this->db->get_where('users', ['email' => $email])->row();

        // Validasi user dan password
        if (!$user || $user->password !== md5($password)) {
            echo json_encode([
                'status' => 'error',
                'message' => 'Email atau password salah'
            ]);
            return;
        }

        // Set session
        $this->session->set_userdata([
            'user_id' => $user->id,
            'name'    => $user->name,
            'email'   => $user->email,
            'login'   => true
        ]);

        echo json_encode([
            'status' => 'success',
            'message' => 'Login berhasil!'
        ]);
    }

    /**
     * Logout dan hapus session
     */
    public function logout()
    {
        $this->session->sess_destroy();
        redirect('auth');
    }

    /**
     * Check apakah user sudah login (optional, untuk AJAX check)
     */
    public function check_login()
    {
        header('Content-Type: application/json');
        
        echo json_encode([
            'logged_in' => (bool) $this->session->userdata('login'),
            'user' => [
                'name' => $this->session->userdata('name'),
                'email' => $this->session->userdata('email')
            ]
        ]);
    }
}