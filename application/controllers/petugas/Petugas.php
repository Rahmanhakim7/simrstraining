
<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * @property CI_Session $session
 * @property Petugas_dashboard_model $dashboard_model
 */
class Petugas extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();

        $this->load->library('session');

        // Proteksi login
        if (!$this->session->userdata('is_logged_in')) {
            redirect('login');
            exit;
        }

        // Proteksi role
        if ($this->session->userdata('role') !== 'petugas') {
            show_error('Anda tidak memiliki akses ke halaman ini.', 403);
            exit;
        }

        // Load model dashboard
        $this->load->model(
            'Petugas_dashboard_model',
            'dashboard_model'
        );
    }

    public function dashboard()
    {
        $data['title'] = 'Dashboard Petugas';

        // Statistik dashboard
        $data['total_patients'] =
            $this->dashboard_model->get_total_patients();

        $data['today_registrations'] =
            $this->dashboard_model->get_today_registrations();

        $data['waiting_registrations'] =
            $this->dashboard_model->get_waiting_registrations();

        $data['total_examinations'] =
            $this->dashboard_model->get_total_examinations();

        // Lima pendaftaran terbaru
        $data['recent_registrations'] =
            $this->dashboard_model->get_recent_registrations(5);

        // View
        $data['content'] = 'petugas/dashboard';

        $this->load->view('layouts/main', $data);
    }
}
