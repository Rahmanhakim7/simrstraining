
<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * @property User_model $User_model
 * @property CI_Session $session
 * @property CI_Form_validation $form_validation
 * @property CI_Input $input
 */

class Auth extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('User_model');
        $this->load->library('session');
        $this->load->library('form_validation');
    }
    public function index()
    {
        if ($this->session->userdata('is_logged_in')) {
            redirect('dashboard');
            return;
        }

        $this->load->view('auth/login');
    }

    public function login()
    {
        $this->form_validation->set_rules(
            'email',
            'Email',
            'required|valid_email'
        );
        $this->form_validation->set_rules(
            'password',
            'Password',
            'required'
        );
        if ($this->form_validation->run() === FALSE) {
            $this->session->set_flashdata(
                'error',
                'Email atau password wajib diisi dengan benar.'
            );
            redirect('login');
            return;
        }

        $email = $this->input->post('email', TRUE);
        $password = $this->input->post('password');
        $user = $this->User_model->get_by_email($email);
        if (!$user || !password_verify($password, $user['password'])) {
            $this->session->set_flashdata(
                'error',
                'Email atau password salah.'
            );
            redirect('login');
            return;
        }
        $isActive = in_array(
            strtolower((string) $user['status']),
            ['1', 't', 'true', 'yes', 'on'],
            TRUE
        );
        if (!$isActive) {
            $this->session->set_flashdata(
                'error',
                'Akun kamu sedang tidak aktif.'
            );

            redirect('login');
            return;
        }
        $this->session->sess_regenerate(TRUE);

        $session_data = [
            'user_id'      => $user['id'],
            'name'         => $user['name'],
            'email'        => $user['email'],
            'role'         => $user['role'],
            'is_logged_in' => TRUE
        ];

        $this->session->set_userdata($session_data);

        // Redirect berdasarkan role
        switch (strtoupper($user['role'])) {
            case 'ADMIN':
                redirect('admin/dashboard');
                break;

            case 'PETUGAS':
                redirect('petugas/dashboard');
                break;

            case 'DOKTER':
                redirect('dokter/dashboard');
                break;

            default:
                $this->session->sess_destroy();

                show_error('Role pengguna tidak dikenali.', 403);
        }
    }

    // Logout
    public function logout()
    {
        $this->session->sess_destroy();

        redirect('login');
    }
}
