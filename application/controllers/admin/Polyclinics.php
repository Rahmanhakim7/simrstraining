
<?php
defined('BASEPATH') or exit('No direct script access allowed');
/**
 * @property CI_Loader $load
 * @property CI_Session $session
 * @property CI_Form_validation $form_validation
 * @property CI_Input $input
 * @property Polyclinics_model $Polyclinics_model
 */
class Polyclinics extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();

        $this->load->model('Polyclinics_model');
        $this->load->library('session');
        $this->load->library('form_validation');

        if (!$this->session->userdata('is_logged_in')) {
            redirect('login');
            exit;
        }

        if ($this->session->userdata('role') !== 'admin') {
            show_error('Anda tidak memiliki akses ke halaman ini.', 403);
            exit;
        }
    }

    public function index()
    {
        $data = [
            'title'       => 'Data Poliklinik - SIMRS',
            'content'     => 'admin/polyclinics/index',
            'polyclinics' => $this->Polyclinics_model->get_all()
        ];

        $this->load->view('layouts/main', $data);
    }

    // Menampilkan form tambah
    public function create()
    {
        $data = [
            'title'   => 'Tambah Poliklinik - SIMRS',
            'content' => 'admin/polyclinics/create'
        ];

        $this->load->view('layouts/main', $data);
    }

    // Menyimpan data poliklinik
    public function store()
    {
        $this->form_validation->set_rules(
            'name',
            'Nama Poliklinik',
            'required|trim|max_length[100]'
        );

        $this->form_validation->set_rules(
            'location',
            'Lokasi',
            'trim|max_length[150]'
        );

        if ($this->form_validation->run() === FALSE) {
            $this->create();
            return;
        }

        $name = trim($this->input->post('name', TRUE));

        if ($this->Polyclinics_model->is_name_exists($name)) {
            $this->session->set_flashdata(
                'error',
                'Nama poliklinik sudah terdaftar.'
            );

            redirect('admin/polyclinics/create');
            return;
        }

        $data = [
            'name'        => $name,
            'description' => $this->input->post('description', TRUE),
            'location'    => $this->input->post('location', TRUE)
        ];

        $this->Polyclinics_model->insert($data);

        $this->session->set_flashdata(
            'success',
            'Data poliklinik berhasil ditambahkan.'
        );

        redirect('admin/polyclinics');
    }

    // Menampilkan form edit
    public function edit($id)
    {
        $polyclinic = $this->Polyclinics_model->get_by_id($id);

        if (!$polyclinic) {
            show_404();
        }

        $data = [
            'title'      => 'Edit Poliklinik - SIMRS',
            'content'    => 'admin/polyclinics/edit',
            'polyclinic' => $polyclinic
        ];

        $this->load->view('layouts/main', $data);
    }

    // Memperbarui data poliklinik
    public function update($id)
    {
        $polyclinic = $this->Polyclinics_model->get_by_id($id);

        if (!$polyclinic) {
            show_404();
        }

        $this->form_validation->set_rules(
            'name',
            'Nama Poliklinik',
            'required|trim|max_length[100]'
        );

        $this->form_validation->set_rules(
            'location',
            'Lokasi',
            'trim|max_length[150]'
        );

        if ($this->form_validation->run() === FALSE) {
            $this->edit($id);
            return;
        }

        $name = trim($this->input->post('name', TRUE));

        if ($this->Polyclinics_model->is_name_exists($name, $id)) {
            $this->session->set_flashdata(
                'error',
                'Nama poliklinik sudah digunakan.'
            );

            redirect('admin/polyclinics/edit/' . $id);
            return;
        }

        $data = [
            'name'        => $name,
            'description' => $this->input->post('description', TRUE),
            'location'    => $this->input->post('location', TRUE),
            'updated_at'  => date('Y-m-d H:i:s')
        ];

        $this->Polyclinics_model->update($id, $data);

        $this->session->set_flashdata(
            'success',
            'Data poliklinik berhasil diperbarui.'
        );

        redirect('admin/polyclinics');
    }

    // Menghapus data poliklinik
    public function delete($id)
    {
        $polyclinic = $this->Polyclinics_model->get_by_id($id);

        if (!$polyclinic) {
            show_404();
        }

        if (!$this->Polyclinics_model->delete($id)) {
            $this->session->set_flashdata(
                'error',
                'Poliklinik tidak dapat dihapus karena masih digunakan oleh dokter.'
            );

            redirect('admin/polyclinics');
            return;
        }

        $this->session->set_flashdata(
            'success',
            'Data poliklinik berhasil dihapus.'
        );

        redirect('admin/polyclinics');
    }
}
