
<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * @property CI_Session $session
 * @property CI_DB_query_builder $db
 */
class Admin extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();

        $this->load->library('session');
        if (!$this->session->userdata('is_logged_in')) {
            redirect('login');
            exit;
        }
        if ($this->session->userdata('role') !== 'admin') {
            show_error('Anda tidak memiliki akses ke halaman ini.', 403);
            exit;
        }
    }


    public function dashboard()
    {
        // Statistik utama
        $total_doctors = $this->db
            ->count_all('doctors');

        $total_polyclinics = $this->db
            ->count_all('polyclinics');

        $total_petugas = $this->db
            ->where('role', 'petugas')
            ->count_all_results('users');

        $active_doctors = $this->db
            ->where('is_active', TRUE)
            ->count_all_results('doctors');

        // Status dokter
        $inactive_doctors = $this->db
            ->where('is_active', FALSE)
            ->count_all_results('doctors');

        // Status akun Petugas
        $active_petugas = $this->db
            ->where('role', 'petugas')
            ->where('status', TRUE)
            ->count_all_results('users');

        $inactive_petugas = $this->db
            ->where('role', 'petugas')
            ->where('status', FALSE)
            ->count_all_results('users');

        $data = [
            'title' => 'Dashboard Admin - SIMRS',
            'content' => 'admin/dashboard',

            'total_doctors' => $total_doctors,
            'total_polyclinics' => $total_polyclinics,
            'total_petugas' => $total_petugas,
            'active_doctors' => $active_doctors,

            'inactive_doctors' => $inactive_doctors,
            'active_petugas' => $active_petugas,
            'inactive_petugas' => $inactive_petugas
        ];

        $this->load->view('layouts/main', $data);
    }
}
