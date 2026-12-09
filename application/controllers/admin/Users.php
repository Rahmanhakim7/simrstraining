
<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * @property CI_Loader $load
 * @property CI_Session $session
 * @property CI_Form_validation $form_validation
 * @property CI_Input $input
 * @property User_model $User_model
 */
class Users extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();

        // Memuat model dan session
        $this->load->model('User_model');
        $this->load->library('session');
        $this->load->library('form_validation');

        // Memeriksa apakah pengguna sudah login
        if (!$this->session->userdata('is_logged_in')) {
            redirect('login');
            exit;
        }

        // Memastikan hanya Admin yang bisa mengakses
        if ($this->session->userdata('role') !== 'admin') {
            show_error('Anda tidak memiliki akses ke halaman ini.', 403);
            exit;
        }
    }

    // Menampilkan daftar pengguna
    public function index()
    {
        $data = [
            'title'   => 'Data Pengguna - SIMRS',
            'content' => 'admin/users/index',
            'users'   => $this->User_model->get_all()
        ];

        $this->load->view('layouts/main', $data);
    }

    public function create()
    {
        $data = [
            'title'   => 'Tambah Petugas - SIMRS',
            'content' => 'admin/users/create'
        ];

        $this->load->view('layouts/main', $data);
    }

    public function store()
    {
        // Validasi input
        $this->form_validation->set_rules(
            'name',
            'Nama',
            'required|trim'
        );

        $this->form_validation->set_rules(
            'email',
            'Email',
            'required|trim|valid_email'
        );

        $this->form_validation->set_rules(
            'password',
            'Password',
            'required|min_length[8]'
        );

        if ($this->form_validation->run() === FALSE) {
            return $this->create();
        }

        $name = $this->input->post('name', TRUE);
        $email = $this->input->post('email', TRUE);
        $password = $this->input->post('password');

        // Periksa email duplikat
        if ($this->User_model->is_email_exists($email)) {
            $this->session->set_flashdata(
                'error',
                'Email sudah digunakan.'
            );

            redirect('admin/users/create');
            return;
        }

        // Data akun Petugas
        $user_data = [
            'name'     => $name,
            'email'    => $email,
            'password' => $password,
            'role'     => 'petugas',
            'status'   => TRUE
        ];

        if ($this->User_model->insert($user_data)) {
            $this->session->set_flashdata(
                'success',
                'Akun Petugas berhasil ditambahkan.'
            );

            redirect('admin/users');
            return;
        }

        $this->session->set_flashdata(
            'error',
            'Gagal menambahkan akun Petugas.'
        );

        redirect('admin/users/create');
    }

    public function edit($id)
    {
        $user = $this->User_model->get_by_id($id);

        // Pastikan pengguna ditemukan
        if (!$user) {
            show_404();
        }

        // Admin tidak boleh diedit melalui menu ini
        if ($user['role'] === 'admin') {
            show_error('Akun Admin tidak dapat diedit di sini.', 403);
        }

        $data = [
            'title'   => 'Edit Pengguna - SIMRS',
            'content' => 'admin/users/edit',
            'user'    => $user
        ];

        $this->load->view('layouts/main', $data);
    }

    public function update($id)
    {
        $user = $this->User_model->get_by_id($id);

        if (!$user) {
            show_404();
        }

        if ($user['role'] === 'admin') {
            show_error('Akun Admin tidak dapat diedit di sini.', 403);
        }

        $this->form_validation->set_rules(
            'name',
            'Nama',
            'required|trim'
        );

        $this->form_validation->set_rules(
            'email',
            'Email',
            'required|trim|valid_email'
        );

        $this->form_validation->set_rules(
            'password',
            'Password',
            'trim|min_length[8]'
        );

        if ($this->form_validation->run() === FALSE) {
            return $this->edit($id);
        }

        $name = $this->input->post('name', TRUE);
        $email = $this->input->post('email', TRUE);
        $password = $this->input->post('password');

        // Periksa email duplikat
        if ($this->User_model->is_email_exists($email, $id)) {
            $this->session->set_flashdata(
                'error',
                'Email sudah digunakan oleh pengguna lain.'
            );

            redirect('admin/users/edit/' . $id);
            return;
        }

        // Normalisasi status checkbox/select
        $status = $this->input->post('status');

        $is_active = ($status === '1');

        $user_data = [
            'name'   => $name,
            'email'  => $email,
            'status' => $is_active
        ];

        // Password hanya diubah jika diisi
        if (!empty($password)) {
            $user_data['password'] = $password;
        }

        if ($this->User_model->update($id, $user_data)) {
            $this->session->set_flashdata(
                'success',
                'Data pengguna berhasil diperbarui.'
            );

            redirect('admin/users');
            return;
        }

        $this->session->set_flashdata(
            'error',
            'Gagal memperbarui data pengguna.'
        );

        redirect('admin/users/edit/' . $id);
    }
}
