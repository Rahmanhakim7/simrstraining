<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * @property CI_Loader $load
 * @property CI_Session $session
 * @property CI_Form_validation $form_validation
 * @property CI_Input $input
 * @property CI_DB_query_builder $db
 * @property Doctors_model $Doctors_model
 * @property Polyclinics_model $Polyclinics_model
 */
class Doctors extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();

        $this->load->model('Doctors_model');
        $this->load->model('Polyclinics_model');

        $this->load->library('session');
        $this->load->library('form_validation');

        // Pastikan pengguna sudah login
        if (!$this->session->userdata('is_logged_in')) {
            redirect('login');
            exit;
        }

        // Hanya Admin yang boleh mengelola data dokter
        if ($this->session->userdata('role') !== 'admin') {
            show_error('Anda tidak memiliki akses ke halaman ini.', 403);
            exit;
        }
    }

    // Menampilkan daftar dokter
    public function index()
    {
        $data = [
            'title'   => 'Data Dokter - SIMRS',
            'content' => 'admin/doctors/index',
            'doctors' => $this->Doctors_model->get_all()
        ];

        $this->load->view('layouts/main', $data);
    }

    // Menampilkan form tambah dokter
    public function create()
    {
        $data = [
            'title'      => 'Tambah Dokter - SIMRS',
            'content'    => 'admin/doctors/create',
            'polyclinics' => $this->Polyclinics_model->get_all()
        ];

        $this->load->view('layouts/main', $data);
    }

    // Menyimpan data dokter sekaligus akun login
    public function store()
    {
        $this->form_validation->set_rules(
            'polyclinic_id',
            'Poliklinik',
            'required|integer'
        );

        $this->form_validation->set_rules(
            'name',
            'Nama Dokter',
            'required|trim|max_length[150]'
        );

        $this->form_validation->set_rules(
            'sip_number',
            'Nomor SIP',
            'required|trim|max_length[50]'
        );

        $this->form_validation->set_rules(
            'gender',
            'Jenis Kelamin',
            'required|in_list[L,P]'
        );

        $this->form_validation->set_rules(
            'phone',
            'Nomor Telepon',
            'trim|max_length[20]'
        );

        $this->form_validation->set_rules(
            'email',
            'Email Login',
            'required|trim|valid_email|max_length[150]'
        );

        $this->form_validation->set_rules(
            'password',
            'Password Login',
            'required|min_length[8]|max_length[255]'
        );

        $this->form_validation->set_rules(
            'is_active',
            'Status',
            'required|in_list[1,0]'
        );

        if ($this->form_validation->run() === FALSE) {
            $this->create();
            return;
        }

        $polyclinic_id = $this->input->post('polyclinic_id');

        // Memastikan poliklinik tersedia
        if (!$this->Polyclinics_model->get_by_id($polyclinic_id)) {
            $this->session->set_flashdata(
                'error',
                'Poliklinik tidak ditemukan.'
            );

            redirect('admin/doctors/create');
            return;
        }

        $sip_number = trim($this->input->post('sip_number', TRUE));
        $email = trim($this->input->post('email', TRUE));

        // Memeriksa nomor SIP
        if ($this->Doctors_model->is_sip_exists($sip_number)) {
            $this->session->set_flashdata(
                'error',
                'Nomor SIP sudah terdaftar.'
            );

            redirect('admin/doctors/create');
            return;
        }

        // Memeriksa email agar tidak duplikat
        $email_exists = $this->db
            ->where('email', $email)
            ->count_all_results('users') > 0;

        if ($email_exists) {
            $this->session->set_flashdata(
                'error',
                'Email sudah digunakan oleh pengguna lain.'
            );

            redirect('admin/doctors/create');
            return;
        }

        // Data akun pengguna
        $user_data = [
            'name'     => trim($this->input->post('name', TRUE)),
            'email'    => $email,
            'password' => $this->input->post('password')
        ];

        // Data profil dokter
        $doctor_data = [
            'polyclinic_id' => $polyclinic_id,
            'name'          => trim($this->input->post('name', TRUE)),
            'sip_number'    => $sip_number,
            'gender'        => $this->input->post('gender', TRUE),
            'phone'         => $this->input->post('phone', TRUE),
            'address'       => $this->input->post('address', TRUE),
            'is_active'     => $this->input->post('is_active') === '1'
        ];

        // Menyimpan akun dan profil dokter sekaligus
        $result = $this->Doctors_model->insert_with_user(
            $user_data,
            $doctor_data
        );

        if (!$result) {
            $this->session->set_flashdata(
                'error',
                'Data dokter gagal disimpan. Silakan periksa kembali data yang dimasukkan.'
            );

            redirect('admin/doctors/create');
            return;
        }

        $this->session->set_flashdata(
            'success',
            'Data dokter dan akun login berhasil ditambahkan.'
        );

        redirect('admin/doctors');
    }

    public function edit($id)
    {
        $doctor = $this->Doctors_model->get_by_id($id);

        if (!$doctor) {
            show_404();
        }

        $data = [
            'title'       => 'Edit Dokter - SIMRS',
            'content'     => 'admin/doctors/edit',
            'doctor'      => $doctor,
            'polyclinics' => $this->Polyclinics_model->get_all()
        ];

        $this->load->view('layouts/main', $data);
    }

    // Memperbarui data dokter
    public function update($id)
    {
        $doctor = $this->Doctors_model->get_by_id($id);

        if (!$doctor) {
            show_404();
        }

        $this->form_validation->set_rules(
            'polyclinic_id',
            'Poliklinik',
            'required|integer'
        );

        $this->form_validation->set_rules(
            'name',
            'Nama Dokter',
            'required|trim|max_length[150]'
        );

        $this->form_validation->set_rules(
            'sip_number',
            'Nomor SIP',
            'required|trim|max_length[50]'
        );

        $this->form_validation->set_rules(
            'gender',
            'Jenis Kelamin',
            'required|in_list[L,P]'
        );

        $this->form_validation->set_rules(
            'phone',
            'Nomor Telepon',
            'trim|max_length[20]'
        );

        $this->form_validation->set_rules(
            'is_active',
            'Status',
            'required|in_list[1,0]'
        );

        if ($this->form_validation->run() === FALSE) {
            $this->edit($id);
            return;
        }

        $polyclinic_id = $this->input->post('polyclinic_id');

        if (!$this->Polyclinics_model->get_by_id($polyclinic_id)) {
            $this->session->set_flashdata(
                'error',
                'Poliklinik tidak ditemukan.'
            );

            redirect('admin/doctors/edit/' . $id);
            return;
        }

        $sip_number = trim($this->input->post('sip_number', TRUE));

        if ($this->Doctors_model->is_sip_exists($sip_number, $id)) {
            $this->session->set_flashdata(
                'error',
                'Nomor SIP sudah digunakan dokter lain.'
            );

            redirect('admin/doctors/edit/' . $id);
            return;
        }

        $data = [
            'polyclinic_id' => $polyclinic_id,
            'name'          => trim($this->input->post('name', TRUE)),
            'sip_number'    => $sip_number,
            'gender'        => $this->input->post('gender', TRUE),
            'phone'         => $this->input->post('phone', TRUE),
            'address'       => $this->input->post('address', TRUE),
            'is_active'     => $this->input->post('is_active') === '1',
            'updated_at'    => date('Y-m-d H:i:s')
        ];

        $this->Doctors_model->update($id, $data);

        $this->session->set_flashdata(
            'success',
            'Data dokter berhasil diperbarui.'
        );

        redirect('admin/doctors');
    }

    // Menghapus data dokter
    public function delete($id)
    {
        $doctor = $this->Doctors_model->get_by_id($id);

        if (!$doctor) {
            show_404();
        }

        if (!$this->Doctors_model->delete($id)) {
            $this->session->set_flashdata(
                'error',
                'Dokter tidak dapat dihapus karena masih digunakan oleh data pendaftaran.'
            );

            redirect('admin/doctors');
            return;
        }

        $this->session->set_flashdata(
            'success',
            'Data dokter berhasil dihapus.'
        );

        redirect('admin/doctors');
    }
}
