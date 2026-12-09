
<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Doctors_model extends CI_Model
{
    protected $table = 'doctors';

    public function __construct()
    {
        parent::__construct();
    }

    public function insert_with_user($user_data, $doctor_data)
    {
        $this->db->trans_begin();

        // Hash password sebelum disimpan
        $user_data['password'] = password_hash(
            $user_data['password'],
            PASSWORD_DEFAULT
        );

        // Membuat akun pengguna dengan role dokter
        $query = $this->db->query(
            "INSERT INTO users (name, email, password, role, status)
         VALUES (?, ?, ?, 'dokter', TRUE)
         RETURNING id",
            [
                $user_data['name'],
                $user_data['email'],
                $user_data['password']
            ]
        );

        if (!$query) {
            $this->db->trans_rollback();
            return FALSE;
        }
        // Jika akun gagal dibuat, batalkan transaksi
        $user = $query->row_array();

        if (!$user || !isset($user['id'])) {
            $this->db->trans_rollback();
            return FALSE;
        }

        // Menghubungkan profil dokter dengan akun pengguna
        $doctor_data['user_id'] = $user['id'];

        // Menyimpan profil dokter
        $this->db->insert('doctors', $doctor_data);

        // Memeriksa apakah seluruh proses berhasil
        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            return FALSE;
        }

        $this->db->trans_commit();

        return TRUE;
    }

    public function get_all()
    {
        return $this->db
            ->select('doctors.*, polyclinics.name AS polyclinic_name')
            ->from($this->table)
            ->join('polyclinics', 'polyclinics.id = doctors.polyclinic_id')
            ->order_by('doctors.id', 'DESC')
            ->get()
            ->result_array();
    }

    // Mengambil satu dokter berdasarkan ID
    public function get_by_id($id)
    {
        return $this->db
            ->where('id', $id)
            ->get($this->table)
            ->row_array();
    }

    // Menambahkan dokter
    public function insert($data)
    {
        return $this->db->insert($this->table, $data);
    }

    // Memperbarui dokter
    public function update($id, $data)
    {
        return $this->db
            ->where('id', $id)
            ->update($this->table, $data);
    }

    // Menghapus dokter
    public function delete($id)
    {
        return $this->db
            ->where('id', $id)
            ->delete($this->table);
    }

    // Memeriksa nomor SIP agar tidak duplikat
    public function is_sip_exists($sip_number, $exclude_id = NULL)
    {
        $this->db->where('sip_number', $sip_number);

        if ($exclude_id !== NULL) {
            $this->db->where('id !=', $exclude_id);
        }

        return $this->db
            ->count_all_results($this->table) > 0;
    }
}
