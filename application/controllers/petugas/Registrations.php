
<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * @property CI_Loader $load
 * @property CI_Session $session
 * @property CI_DB_query_builder $db
 * @property CI_Input $input
 * @property CI_Output $output
 * @property Registration_model $registration_model
 * @property Examination_model $examination_model
 */

class Registrations extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();

        // Load library dan helper
        $this->load->library('session');
        $this->load->helper(['url', 'form']);

        // Load model
        $this->load->model('Registration_model', 'registration_model');
        $this->load->model('Examination_model', 'examination_model');

        // Cek login
        if (!$this->session->userdata('is_logged_in')) {
            redirect('login');
        }

        // Cek hak akses Petugas
        if ($this->session->userdata('role') !== 'petugas') {
            show_error('Kamu tidak memiliki akses ke halaman ini.', 403);
        }
    }


    public function index()
    {
        $keyword = $this->input->get('keyword', TRUE);

        $data['title'] = 'Pendaftaran Rawat Jalan';
        $data['keyword'] = $keyword;
        $data['registrations'] = $this->registration_model->get_all($keyword);

        // Kirim nama view, bukan hasil HTML view
        $data['content'] = 'petugas/registrations/index';

        $this->load->view('layouts/main', $data);
    }

    public function create()
    {
        $data['title'] = 'Pendaftaran Baru';

        // Mengambil data pasien yang masih aktif
        $data['patients'] = $this->registration_model->get_active_patients();

        // Mengambil seluruh data poliklinik
        $data['polyclinics'] = $this->registration_model->get_active_polyclinics();

        // Dokter akan dimuat setelah poliklinik dipilih
        $data['doctors'] = [];

        $data['content'] = 'petugas/registrations/create';

        $this->load->view('layouts/main', $data);
    }


    public function store()
    {
        // Pastikan request berasal dari form POST
        if ($this->input->method(TRUE) !== 'POST') {
            show_404();
            return;
        }

        // Ambil data dari form
        $visit_date      = $this->input->post('visit_date', TRUE);
        $patient_id      = $this->input->post('patient_id', TRUE);
        $polyclinic_id   = $this->input->post('polyclinic_id', TRUE);
        $doctor_id       = $this->input->post('doctor_id', TRUE);
        $payment_type    = $this->input->post('payment_type', TRUE);
        $chief_complaint = trim($this->input->post('chief_complaint', TRUE));

        // Validasi kolom wajib
        if (
            empty($visit_date) ||
            empty($patient_id) ||
            empty($polyclinic_id) ||
            empty($doctor_id) ||
            empty($payment_type) ||
            empty($chief_complaint)
        ) {
            $this->session->set_flashdata(
                'error',
                'Semua kolom wajib diisi.'
            );

            redirect('petugas/registrations/create');
            return;
        }

        // Validasi ID harus berupa angka positif
        foreach ([$patient_id, $polyclinic_id, $doctor_id] as $id) {
            if (!ctype_digit((string) $id) || (int) $id < 1) {
                $this->session->set_flashdata(
                    'error',
                    'Data pasien, poliklinik, atau dokter tidak valid.'
                );

                redirect('petugas/registrations/create');
                return;
            }
        }

        // Validasi format tanggal
        $date = DateTime::createFromFormat('!Y-m-d', $visit_date);

        if (!$date || $date->format('Y-m-d') !== $visit_date) {
            $this->session->set_flashdata(
                'error',
                'Tanggal kunjungan tidak valid.'
            );

            redirect('petugas/registrations/create');
            return;
        }

        // Validasi jenis pembayaran
        if (!in_array($payment_type, ['UMUM', 'BPJS'], TRUE)) {
            $this->session->set_flashdata(
                'error',
                'Jenis pembayaran tidak valid.'
            );

            redirect('petugas/registrations/create');
            return;
        }

        // Pastikan pasien masih aktif
        $patient = $this->registration_model
            ->get_active_patient_by_id($patient_id);

        if (!$patient) {
            $this->session->set_flashdata(
                'error',
                'Pasien tidak ditemukan atau sudah tidak aktif.'
            );

            redirect('petugas/registrations/create');
            return;
        }

        // Pastikan poliklinik tersedia
        $polyclinic = $this->registration_model
            ->get_polyclinic_by_id($polyclinic_id);

        if (!$polyclinic) {
            $this->session->set_flashdata(
                'error',
                'Poliklinik tidak ditemukan.'
            );

            redirect('petugas/registrations/create');
            return;
        }

        // Pastikan dokter aktif dan sesuai poliklinik
        $doctor = $this->registration_model
            ->get_active_doctor_by_id($doctor_id, $polyclinic_id);

        if (!$doctor) {
            $this->session->set_flashdata(
                'error',
                'Dokter tidak ditemukan atau tidak sesuai dengan poliklinik.'
            );

            redirect('petugas/registrations/create');
            return;
        }

        // Buat nomor pendaftaran
        $registration_number = 'REG-' .
            date('Ymd') . '-' .
            strtoupper(bin2hex(random_bytes(4)));

        // Siapkan data pendaftaran
        $data = [
            'registration_number' => $registration_number,
            'visit_date'          => $visit_date,
            'patient_id'          => $patient_id,
            'polyclinic_id'       => $polyclinic_id,
            'doctor_id'           => $doctor_id,
            'payment_type'        => $payment_type,
            'chief_complaint'     => $chief_complaint,
            'status'              => 'MENUNGGU'
        ];

        // Simpan ke database
        $result = $this->registration_model->insert($data);

        if ($result) {
            $this->session->set_flashdata(
                'success',
                'Pendaftaran pasien berhasil disimpan.'
            );

            redirect('petugas/registrations');
            return;
        }

        // Jika penyimpanan gagal
        $this->session->set_flashdata(
            'error',
            'Pendaftaran gagal disimpan. Periksa kembali data pendaftaran.'
        );

        redirect('petugas/registrations/create');
    }


    // Mengambil dokter berdasarkan poliklinik
    public function doctors_by_polyclinic($polyclinic_id)
    {
        $doctors = $this->registration_model->get_active_doctors($polyclinic_id);

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($doctors));
    }

    // Menampilkan detail pendaftaran
    public function detail($id)
    {
        $registration = $this->registration_model->get_detail_by_id($id);

        // Jika data pendaftaran tidak ditemukan
        if (!$registration) {
            show_404();
        }

        $data['title'] = 'Detail Pendaftaran';
        $data['registration'] = $registration;
        $data['content'] = 'petugas/registrations/detail';

        $this->load->view('layouts/main', $data);
    }


    // Menampilkan form edit pendaftaran
    public function edit($id)
    {
        $registration = $this->registration_model->get_by_id($id);
        if (!$registration) {
            show_404();
        }
        if ($registration->status !== 'MENUNGGU') {
            $this->session->set_flashdata(
                'error',
                'Pendaftaran tidak dapat diedit karena sudah diproses.'
            );
            redirect('petugas/registrations');
        }
        $data['title'] = 'Edit Pendaftaran';
        $data['registration'] = $registration;
        $data['patients'] = $this->registration_model->get_active_patients();
        $data['polyclinics'] = $this->registration_model->get_active_polyclinics();
        $data['doctors'] = $this->registration_model->get_active_doctors(
            $registration->polyclinic_id
        );
        $data['content'] = 'petugas/registrations/edit';
        $this->load->view('layouts/main', $data);
    }

    // Memperbarui data pendaftaran
    public function update($id)
    {
        // Hanya menerima request POST
        if ($this->input->method(TRUE) !== 'POST') {
            show_404();
        }

        $registration = $this->registration_model->get_by_id($id);

        if (!$registration) {
            show_404();
        }

        // Pastikan status masih MENUNGGU
        if ($registration->status !== 'MENUNGGU') {
            $this->session->set_flashdata(
                'error',
                'Pendaftaran tidak dapat diedit karena sudah diproses.'
            );

            redirect('petugas/registrations');
        }

        // Ambil input form
        $visit_date = trim($this->input->post('visit_date', TRUE));
        $patient_id = $this->input->post('patient_id');
        $polyclinic_id = $this->input->post('polyclinic_id');
        $doctor_id = $this->input->post('doctor_id');
        $payment_type = $this->input->post('payment_type', TRUE);
        $chief_complaint = trim($this->input->post('chief_complaint', TRUE));

        // Validasi tanggal
        $date = DateTime::createFromFormat('!Y-m-d', $visit_date);

        $valid_date = $date && $date->format('Y-m-d') === $visit_date;

        // Validasi input
        if (
            !$valid_date ||
            !ctype_digit((string) $patient_id) || (int) $patient_id < 1 ||
            !ctype_digit((string) $polyclinic_id) || (int) $polyclinic_id < 1 ||
            !ctype_digit((string) $doctor_id) || (int) $doctor_id < 1 ||
            !in_array($payment_type, ['UMUM', 'BPJS'], TRUE) ||
            $chief_complaint === ''
        ) {
            $this->session->set_flashdata(
                'error',
                'Data pendaftaran tidak valid. Silakan periksa kembali.'
            );

            redirect('petugas/registrations/edit/' . $id);
        }

        // Pastikan pasien masih aktif
        $patient = $this->registration_model->get_active_patient_by_id(
            $patient_id
        );

        if (!$patient) {
            $this->session->set_flashdata(
                'error',
                'Pasien tidak ditemukan atau sudah tidak aktif.'
            );

            redirect('petugas/registrations/edit/' . $id);
        }

        // Pastikan poliklinik tersedia
        $polyclinic = $this->registration_model->get_polyclinic_by_id(
            $polyclinic_id
        );

        if (!$polyclinic) {
            $this->session->set_flashdata(
                'error',
                'Poliklinik tidak ditemukan.'
            );

            redirect('petugas/registrations/edit/' . $id);
        }

        // Pastikan dokter aktif dan sesuai dengan poliklinik
        $doctor = $this->registration_model->get_active_doctor_by_id(
            $doctor_id,
            $polyclinic_id
        );

        if (!$doctor) {
            $this->session->set_flashdata(
                'error',
                'Dokter tidak ditemukan atau tidak sesuai dengan poliklinik.'
            );

            redirect('petugas/registrations/edit/' . $id);
        }

        // Data yang diperbarui
        $data = [
            'visit_date' => $visit_date,
            'patient_id' => $patient_id,
            'polyclinic_id' => $polyclinic_id,
            'doctor_id' => $doctor_id,
            'payment_type' => $payment_type,
            'chief_complaint' => $chief_complaint
        ];
        if ($this->registration_model->update($id, $data)) {
            $this->session->set_flashdata(
                'success',
                'Data pendaftaran berhasil diperbarui.'
            );
            redirect('petugas/registrations');
        }
        $this->session->set_flashdata(
            'error',
            'Gagal memperbarui pendaftaran. Pastikan data tidak bertentangan dengan pendaftaran lain.'
        );
        redirect('petugas/registrations/edit/' . $id);
    }

    public function cancel($id)
    {
        // Pembatalan hanya boleh melalui POST
        if ($this->input->method(TRUE) !== 'POST') {
            show_404();
        }

        // Ambil data pendaftaran
        $registration = $this->registration_model->get_by_id($id);

        if (!$registration) {
            show_404();
        }

        // Hanya pendaftaran MENUNGGU yang boleh dibatalkan
        if ($registration->status !== 'MENUNGGU') {
            $this->session->set_flashdata(
                'error',
                'Pendaftaran tidak dapat dibatalkan karena sudah diproses.'
            );

            redirect('petugas/registrations');
        }

        // Ubah status menjadi BATAL
        $updated = $this->registration_model->update($id, [
            'status' => 'BATAL'
        ]);

        if ($updated) {
            $this->session->set_flashdata(
                'success',
                'Pendaftaran berhasil dibatalkan.'
            );
        } else {
            $this->session->set_flashdata(
                'error',
                'Pendaftaran gagal dibatalkan.'
            );
        }

        redirect('petugas/registrations');
    }

    public function examination($id)
    {
        // Ambil data pendaftaran beserta informasi pasien
        $registration = $this->registration_model->get_detail_by_id($id);

        if (!$registration) {
            show_404();
        }

        // Pemeriksaan awal hanya untuk pendaftaran MENUNGGU
        if ($registration->status !== 'MENUNGGU') {
            $this->session->set_flashdata(
                'error',
                'Pendaftaran ini tidak dapat menjalani pemeriksaan awal.'
            );

            redirect('petugas/registrations');
        }

        $data['title'] = 'Pemeriksaan Awal';
        $data['registration'] = $registration;
        $data['content'] = 'petugas/examinations/create';

        $this->load->view('layouts/main', $data);
    }


    /**
     * Menyimpan pemeriksaan awal pasien.
     */
    public function store_examination($id)
    {
        // Hanya menerima POST
        if ($this->input->method(TRUE) !== 'POST') {
            show_404();
        }

        // Ambil data pendaftaran
        $registration = $this->registration_model->get_by_id($id);

        if (!$registration) {
            show_404();
        }

        // Pemeriksaan hanya untuk status MENUNGGU
        if ($registration->status !== 'MENUNGGU') {
            $this->session->set_flashdata(
                'error',
                'Pendaftaran ini tidak dapat menjalani pemeriksaan awal.'
            );

            redirect('petugas/registrations');
        }

        // Cek apakah pemeriksaan sudah pernah dilakukan
        $existing = $this->examination_model
            ->get_by_registration_id($id);

        if ($existing) {
            $this->session->set_flashdata(
                'error',
                'Pemeriksaan awal untuk pendaftaran ini sudah tersedia.'
            );

            redirect('petugas/examinations');
        }

        // Ambil input form
        $complaint = trim((string) $this->input->post('complaint', TRUE));

        $systolic = $this->input->post('systolic');
        $diastolic = $this->input->post('diastolic');
        $pulse = $this->input->post('pulse');
        $temperature = $this->input->post('temperature');
        $respiratory_rate = $this->input->post('respiratory_rate');
        $weight = $this->input->post('weight');
        $height = $this->input->post('height');

        // Pastikan input numerik dan bukan array
        $numeric_values = [
            $systolic,
            $diastolic,
            $pulse,
            $temperature,
            $respiratory_rate,
            $weight,
            $height
        ];

        foreach ($numeric_values as $value) {
            if (!is_scalar($value) || !is_numeric($value)) {
                $this->session->set_flashdata(
                    'error',
                    'Semua tanda vital wajib diisi dengan angka yang valid.'
                );

                redirect('petugas/registrations/examination/' . $id);
            }
        }

        // Validasi nilai
        if (
            $complaint === '' ||
            (int) $systolic < 1 || (int) $systolic > 32767 ||
            (int) $diastolic < 1 || (int) $diastolic > 32767 ||
            (int) $pulse < 1 || (int) $pulse > 32767 ||
            (float) $temperature <= 0 || (float) $temperature > 99 ||
            (int) $respiratory_rate < 1 ||
            (int) $respiratory_rate > 32767 ||
            (float) $weight <= 0 || (float) $weight > 999.9 ||
            (float) $height <= 0 || (float) $height > 999.9
        ) {
            $this->session->set_flashdata(
                'error',
                'Data pemeriksaan tidak valid. Silakan periksa kembali.'
            );

            redirect('petugas/registrations/examination/' . $id);
        }

        // Siapkan data pemeriksaan
        $data = [
            'registration_id'  => $id,
            'complaint'        => $complaint,
            'systolic'         => (int) $systolic,
            'diastolic'        => (int) $diastolic,
            'pulse'            => (int) $pulse,
            'temperature'      => (float) $temperature,
            'respiratory_rate' => (int) $respiratory_rate,
            'weight'           => (float) $weight,
            'height'           => (float) $height,
            'examined_by'      => $this->session->userdata('user_id')
        ];

        // Simpan pemeriksaan dan ubah status dalam satu transaksi
        $this->db->trans_begin();

        $this->examination_model->insert($data);

        $this->registration_model->update($id, [
            'status' => 'DIPERIKSA'
        ]);

        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();

            $this->session->set_flashdata(
                'error',
                'Pemeriksaan awal gagal disimpan.'
            );

            redirect('petugas/registrations/examination/' . $id);
        }

        $this->db->trans_commit();

        $this->session->set_flashdata(
            'success',
            'Pemeriksaan awal berhasil disimpan.'
        );

        redirect('petugas/examinations');
    }
}
