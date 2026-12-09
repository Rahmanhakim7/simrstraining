
<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * @property CI_Session $session
 * @property CI_Input $input
 * @property CI_DB_query_builder $db
 * @property Dokter_dashboard_model $dashboard_model
 * @property Registration_model $registration_model
 * @property Medical_record_model $medical_record_model
 */
class Dokter extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();

        // Memuat session
        $this->load->library('session');

        // Memastikan pengguna sudah login
        if (!$this->session->userdata('is_logged_in')) {
            redirect('login');
            exit;
        }

        // Memastikan hanya role dokter yang bisa mengakses
        if ($this->session->userdata('role') !== 'dokter') {
            show_error('Anda tidak memiliki akses ke halaman ini.', 403);
            exit;
        }

        // Memuat model khusus dashboard dokter
        $this->load->model(
            'Dokter_dashboard_model',
            'dashboard_model'
        );
        $this->load->model('Registration_model', 'registration_model');
        $this->load->model(
            'Medical_record_model',
            'medical_record_model'
        );
    }

    public function dashboard()
    {
        // Mengambil ID user dari session
        $user_id = $this->session->userdata('user_id');

        // Mencari ID dokter berdasarkan akun yang login
        $doctor_id = $this->dashboard_model
            ->get_doctor_id_by_user_id($user_id);

        // Data default dashboard
        $data['waiting_patients'] = 0;
        $data['completed_patients'] = 0;
        $data['today_registrations'] = 0;
        $data['waiting_registration_list'] = array();

        // Mengambil statistik jika akun sudah terhubung
        // dengan data dokter
        if ($doctor_id !== NULL) {

            $data['waiting_patients'] =
                $this->dashboard_model
                ->get_waiting_patients($doctor_id);

            $data['completed_patients'] =
                $this->dashboard_model
                ->get_completed_patients($doctor_id);

            $data['today_registrations'] =
                $this->dashboard_model
                ->get_today_registrations($doctor_id);

            $data['waiting_registration_list'] =
                $this->dashboard_model
                ->get_waiting_registration_list($doctor_id);
        }

        // Data halaman
        $data['title'] = 'Dashboard Dokter';
        $data['content'] = 'dokter/dashboard';

        // Memuat layout utama
        $this->load->view('layouts/main', $data);
    }

    public function registrations()
    {
        // Mengambil user_id dari session login
        $user_id = $this->session->userdata('user_id');

        // Mencari ID dokter berdasarkan akun yang login
        $doctor_id = $this->dashboard_model
            ->get_doctor_id_by_user_id($user_id);

        // Jika akun tidak terhubung dengan profil dokter
        if ($doctor_id === NULL) {
            show_error(
                'Akun Anda belum terhubung dengan data dokter.',
                403
            );
            return;
        }

        // Mengambil keyword pencarian
        $keyword = $this->input->get('keyword', TRUE);

        // Mengambil pendaftaran khusus dokter yang login
        $data['registrations'] =
            $this->registration_model
            ->get_doctor_registrations($doctor_id, $keyword);

        $data['keyword'] = $keyword;

        // Data halaman
        $data['title'] = 'Pasien Rawat Jalan';
        $data['content'] = 'dokter/registrations/index';

        // Memuat layout utama
        $this->load->view('layouts/main', $data);
    }


    public function examination($id)
    {
        $user_id = $this->session->userdata('user_id');

        $doctor_id = $this->dashboard_model
            ->get_doctor_id_by_user_id($user_id);

        if ($doctor_id === NULL) {
            show_error(
                'Akun Anda belum terhubung dengan data dokter.',
                403
            );
            return;
        }

        $registration = $this->registration_model
            ->get_doctor_registration_detail($id, $doctor_id);

        if (!$registration) {
            show_404();
            return;
        }

        // Cek apakah pemeriksaan medis sudah pernah disimpan
        $data['medical_record'] =
            $this->medical_record_model
            ->get_by_registration_id($id);

        $data['registration'] = $registration;
        $data['title'] = 'Pemeriksaan Pasien';
        $data['content'] = 'dokter/registrations/examination';

        $this->load->view('layouts/main', $data);
    }

    public function store_examination($id)
    {
        // Memastikan request menggunakan method POST
        if ($this->input->method(TRUE) !== 'POST') {
            show_404();
            return;
        }

        // Mengambil ID user yang sedang login
        $user_id = $this->session->userdata('user_id');

        // Mengambil ID dokter berdasarkan akun yang login
        $doctor_id = $this->dashboard_model
            ->get_doctor_id_by_user_id($user_id);

        if ($doctor_id === NULL) {
            show_error(
                'Akun Anda belum terhubung dengan data dokter.',
                403
            );
            return;
        }

        // Memastikan pendaftaran milik dokter yang login
        $registration = $this->registration_model
            ->get_doctor_registration_detail($id, $doctor_id);

        if (!$registration) {
            show_404();
            return;
        }

        // Mengambil input dari formulir
        $diagnosis = trim($this->input->post('diagnosis', TRUE));
        $treatment = trim($this->input->post('treatment', TRUE));
        $notes = trim($this->input->post('notes', TRUE));

        // Validasi input
        if ($diagnosis === '' || $treatment === '') {
            $this->session->set_flashdata(
                'error',
                'Diagnosis dan tindakan/pengobatan wajib diisi.'
            );

            redirect('dokter/registrations/examination/' . $id);
            return;
        }

        // Data pemeriksaan medis
        $data = [
            'registration_id' => $id,
            'doctor_id'       => $doctor_id,
            'diagnosis'       => $diagnosis,
            'treatment'       => $treatment,
            'notes'           => $notes !== '' ? $notes : NULL
        ];

        // Memulai database transaction
        $this->db->trans_begin();

        // Menyimpan hasil pemeriksaan medis
        $inserted = $this->medical_record_model->insert($data);

        // Jika penyimpanan rekam medis gagal
        if (!$inserted) {
            $this->db->trans_rollback();

            $this->session->set_flashdata(
                'error',
                'Gagal menyimpan hasil pemeriksaan.'
            );

            redirect('dokter/registrations/examination/' . $id);
            return;
        }

        // Mengubah status pendaftaran menjadi SELESAI
        $updated = $this->db
            ->where('id', $id)
            ->where('doctor_id', $doctor_id)
            ->where('status', 'DIPERIKSA')
            ->update('registrations', [
                'status' => 'SELESAI',
                'updated_at' => date('Y-m-d H:i:s')
            ]);

        // Memeriksa status pendaftaran setelah update
        $updated_registration = $this->db
            ->where('id', $id)
            ->where('doctor_id', $doctor_id)
            ->where('status', 'SELESAI')
            ->get('registrations')
            ->row();

        if (
            !$updated ||
            !$updated_registration ||
            $this->db->trans_status() === FALSE
        ) {
            $this->db->trans_rollback();

            $this->session->set_flashdata(
                'error',
                'Gagal menyimpan hasil pemeriksaan.'
            );

            redirect('dokter/registrations/examination/' . $id);
            return;
        }

        // Menyelesaikan transaction
        $this->db->trans_commit();

        // Menampilkan pesan berhasil
        $this->session->set_flashdata(
            'success',
            'Hasil pemeriksaan berhasil disimpan.'
        );

        // Kembali ke daftar pasien rawat jalan
        redirect('dokter/registrations');
    }

    // Menampilkan riwayat pemeriksaan dokter
    public function history()
    {
        // Mengambil user_id dari session login
        $user_id = $this->session->userdata('user_id');

        // Mencari ID dokter berdasarkan akun yang login
        $doctor_id = $this->dashboard_model
            ->get_doctor_id_by_user_id($user_id);

        // Memastikan akun terhubung dengan data dokter
        if ($doctor_id === NULL) {
            show_error(
                'Akun Anda belum terhubung dengan data dokter.',
                403
            );
            return;
        }

        // Mengambil keyword pencarian
        $keyword = $this->input->get('keyword', TRUE);

        // Mengambil riwayat pemeriksaan dokter
        $data['registrations'] =
            $this->registration_model
            ->get_doctor_completed_registrations($doctor_id, $keyword);

        $data['keyword'] = $keyword;

        // Data halaman
        $data['title'] = 'Riwayat Pemeriksaan';
        $data['content'] = 'dokter/examinations/history';

        // Memuat layout utama
        $this->load->view('layouts/main', $data);
    }
}
