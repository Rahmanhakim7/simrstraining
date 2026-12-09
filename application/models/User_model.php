
<?php
defined('BASEPATH') or exit('No direct script access allowed');

class User_model extends CI_Model
{
    protected $table = 'users';

    public function __construct()
    {
        parent::__construct();
    }

    // Mengambil pengguna berdasarkan email
    public function get_by_email($email)
    {
        return $this->db
            ->where('email', $email)
            ->get($this->table)
            ->row_array();
    }

    // Mengambil pengguna berdasarkan ID
    public function get_by_id($id)
    {
        return $this->db
            ->where('id', $id)
            ->get($this->table)
            ->row_array();
    }

    // Mengambil semua pengguna selain Admin
    public function get_all()
    {
        return $this->db
            ->where_in('role', ['petugas', 'dokter'])
            ->order_by('id', 'DESC')
            ->get($this->table)
            ->result_array();
    }

    // Mengambil pengguna berdasarkan role
    public function get_by_role($role)
    {
        return $this->db
            ->where('role', $role)
            ->get($this->table)
            ->result_array();
    }

    // Memeriksa apakah email sudah digunakan
    public function is_email_exists($email, $exclude_id = NULL)
    {
        $this->db->where('email', $email);

        if ($exclude_id !== NULL) {
            $this->db->where('id !=', $exclude_id);
        }

        return $this->db
            ->count_all_results($this->table) > 0;
    }

    // Menambahkan akun pengguna
    public function insert($data)
    {
        $data['password'] = password_hash(
            $data['password'],
            PASSWORD_DEFAULT
        );

        return $this->db->insert($this->table, $data);
    }

    // Memperbarui akun pengguna
    public function update($id, $data)
    {
        if (!empty($data['password'])) {
            $data['password'] = password_hash(
                $data['password'],
                PASSWORD_DEFAULT
            );
        } else {
            unset($data['password']);
        }

        return $this->db
            ->where('id', $id)
            ->update($this->table, $data);
    }
}
