
<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * @property CI_Loader $load
 * @property CI_Session $session
 * @property CI_Input $input
 * @property Examination_model $examination_model
 */

class Examinations extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();

        $this->load->library('session');
        $this->load->helper(['url', 'form']);
        $this->load->model('Examination_model', 'examination_model');

        // Pastikan pengguna sudah login
        if (!$this->session->userdata('is_logged_in')) {
            redirect('login');
        }

        // Hanya Petugas yang boleh mengakses
        if ($this->session->userdata('role') !== 'petugas') {
            show_error(
                'Kamu tidak memiliki akses ke halaman ini.',
                403
            );
        }
    }

    /**
     * Menampilkan daftar pemeriksaan awal.
     */
    public function index()
    {
        $keyword = $this->input->get('keyword', TRUE);

        $data['title'] = 'Pemeriksaan Awal';
        $data['keyword'] = $keyword;
        $data['examinations'] = $this->examination_model->get_all($keyword);
        $data['content'] = 'petugas/examinations/index';

        $this->load->view('layouts/main', $data);
    }

    /**
     * Menampilkan detail pemeriksaan awal.
     */
    public function detail($id)
    {
        $examination = $this->examination_model->get_by_id($id);

        if (!$examination) {
            show_404();
        }

        $data['title'] = 'Detail Pemeriksaan Awal';
        $data['examination'] = $examination;
        $data['content'] = 'petugas/examinations/detail';

        $this->load->view('layouts/main', $data);
    }
}
