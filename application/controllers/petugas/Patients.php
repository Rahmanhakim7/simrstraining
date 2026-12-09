
<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * @property CI_Session $session
 * @property CI_Form_validation $form_validation
 * @property CI_Input $input
 * @property CI_DB_query_builder $db
 * @property Patient_model $patient_model
 */

class Patients extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();

        $this->load->library(['session', 'form_validation']);
        $this->load->helper(['url', 'form']);
        $this->load->database();
        $this->load->model('Patient_model', 'patient_model');

        // Cek login
        if (!$this->session->userdata('is_logged_in')) {
            redirect('login');
        }

        // Cek hak akses Petugas
        if ($this->session->userdata('role') !== 'petugas') {
            show_error('Anda tidak memiliki akses ke halaman ini.', 403);
        }
    }

    // Menampilkan daftar pasien
    public function index()
    {
        $keyword = $this->input->get('keyword', TRUE);

        $data = [
            'title'    => 'Data Pasien - SIMRS',
            'content'  => 'petugas/patients/index',
            'patients' => $this->patient_model->get_all($keyword),
            'keyword'  => $keyword
        ];

        $this->load->view('layouts/main', $data);
    }

    // Menampilkan form tambah pasien
    public function create()
    {
        $data = [
            'title'   => 'Tambah Pasien - SIMRS',
            'content' => 'petugas/patients/create',
            'patient' => NULL,
            'action'  => 'petugas/patients/store'
        ];

        $this->load->view('layouts/main', $data);
    }

    // Menyimpan pasien baru
    public function store()
    {
        $this->_set_validation();

        if ($this->form_validation->run() === FALSE) {
            $this->create();
            return;
        }

        $data = [
            'medical_record_number' => $this->input->post('medical_record_number', TRUE),
            'nik'                   => $this->input->post('nik', TRUE),
            'name'                  => $this->input->post('name', TRUE),
            'gender'                => $this->input->post('gender', TRUE),
            'birth_date'            => $this->input->post('birth_date', TRUE),
            'address'               => $this->input->post('address', TRUE),
            'phone'                 => $this->input->post('phone', TRUE)
        ];

        if (!$this->patient_model->insert($data)) {
            $this->session->set_flashdata(
                'error',
                'Data pasien gagal ditambahkan.'
            );

            redirect('petugas/patients/create');
            return;
        }

        $this->session->set_flashdata(
            'success',
            'Data pasien berhasil ditambahkan.'
        );

        redirect('petugas/patients');
    }

    // Menampilkan form edit pasien
    public function edit($id)
    {
        $patient = $this->patient_model->get_by_id($id);

        if (!$patient) {
            show_404();
        }

        $data = [
            'title'   => 'Edit Pasien - SIMRS',
            'content' => 'petugas/patients/edit',
            'patient' => $patient,
            'action'  => 'petugas/patients/update/' . $id
        ];

        $this->load->view('layouts/main', $data);
    }

    // Memperbarui data pasien
    public function update($id)
    {
        $patient = $this->patient_model->get_by_id($id);

        if (!$patient) {
            show_404();
        }

        $this->_set_validation($id);

        if ($this->form_validation->run() === FALSE) {
            $this->edit($id);
            return;
        }

        $data = [
            'medical_record_number' => $this->input->post('medical_record_number', TRUE),
            'nik'                   => $this->input->post('nik', TRUE),
            'name'                  => $this->input->post('name', TRUE),
            'gender'                => $this->input->post('gender', TRUE),
            'birth_date'            => $this->input->post('birth_date', TRUE),
            'address'               => $this->input->post('address', TRUE),
            'phone'                 => $this->input->post('phone', TRUE),
            'is_active'             => $this->input->post('is_active') === '1',
            'updated_at'            => date('Y-m-d H:i:s')
        ];

        if (!$this->patient_model->update($id, $data)) {
            $this->session->set_flashdata(
                'error',
                'Data pasien gagal diperbarui.'
            );

            redirect('petugas/patients/edit/' . $id);
            return;
        }

        $this->session->set_flashdata(
            'success',
            'Data pasien berhasil diperbarui.'
        );

        redirect('petugas/patients');
    }

    // Menonaktifkan pasien
    public function deactivate($id)
    {
        $patient = $this->patient_model->get_by_id($id);

        if (!$patient) {
            show_404();
        }

        if (!$this->patient_model->deactivate($id)) {
            $this->session->set_flashdata(
                'error',
                'Data pasien gagal dinonaktifkan.'
            );

            redirect('petugas/patients');
            return;
        }

        $this->session->set_flashdata(
            'success',
            'Data pasien berhasil dinonaktifkan.'
        );

        redirect('petugas/patients');
    }

    // Mengatur validasi pasien
    private function _set_validation($id = 0)
    {
        $this->form_validation->set_rules(
            'medical_record_number',
            'Nomor Rekam Medis',
            'required|trim|max_length[20]|callback_check_medical_record_number[' . $id . ']'
        );

        $this->form_validation->set_rules(
            'nik',
            'NIK',
            'required|trim|exact_length[16]|numeric|callback_check_nik[' . $id . ']'
        );

        $this->form_validation->set_rules(
            'name',
            'Nama Pasien',
            'required|trim|max_length[150]'
        );

        $this->form_validation->set_rules(
            'gender',
            'Jenis Kelamin',
            'required|in_list[L,P]'
        );

        $this->form_validation->set_rules(
            'birth_date',
            'Tanggal Lahir',
            'required|callback_check_birth_date'
        );

        // Status hanya diwajibkan ketika mengedit pasien
        if ($id > 0) {
            $this->form_validation->set_rules(
                'is_active',
                'Status Pasien',
                'required|in_list[0,1]'
            );
        }
    }

    // Memeriksa keunikan nomor rekam medis
    public function check_medical_record_number($value, $exclude_id)
    {
        $this->db->where('medical_record_number', $value);

        if ((int) $exclude_id > 0) {
            $this->db->where('id !=', (int) $exclude_id);
        }

        $exists = $this->db->get('patients')->num_rows() > 0;

        if ($exists) {
            $this->form_validation->set_message(
                'check_medical_record_number',
                'Nomor Rekam Medis sudah digunakan.'
            );

            return FALSE;
        }

        return TRUE;
    }

    // Memeriksa keunikan NIK
    public function check_nik($value, $exclude_id)
    {
        $this->db->where('nik', $value);

        if ((int) $exclude_id > 0) {
            $this->db->where('id !=', (int) $exclude_id);
        }

        $exists = $this->db->get('patients')->num_rows() > 0;

        if ($exists) {
            $this->form_validation->set_message(
                'check_nik',
                'NIK sudah terdaftar.'
            );

            return FALSE;
        }

        return TRUE;
    }

    // Memeriksa tanggal lahir
    public function check_birth_date($date)
    {
        if (
            !$date ||
            !preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)
        ) {
            $this->form_validation->set_message(
                'check_birth_date',
                'Format tanggal lahir tidak valid.'
            );

            return FALSE;
        }

        $date_object = DateTime::createFromFormat('!Y-m-d', $date);

        if (
            !$date_object ||
            $date_object->format('Y-m-d') !== $date ||
            $date > date('Y-m-d')
        ) {
            $this->form_validation->set_message(
                'check_birth_date',
                'Tanggal lahir tidak valid atau melebihi hari ini.'
            );

            return FALSE;
        }

        return TRUE;
    }
}
