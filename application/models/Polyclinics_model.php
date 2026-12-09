
<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Polyclinics_model extends CI_Model
{
    protected $table = 'polyclinics';

    public function __construct()
    {
        parent::__construct();
    }

    // Mengambil semua data poliklinik
    public function get_all()
    {
        return $this->db
            ->order_by('id', 'DESC')
            ->get($this->table)
            ->result_array();
    }

    // Mengambil satu data berdasarkan ID
    public function get_by_id($id)
    {
        return $this->db
            ->where('id', $id)
            ->get($this->table)
            ->row_array();
    }

    // Menambahkan data poliklinik
    public function insert($data)
    {
        return $this->db->insert($this->table, $data);
    }

    // Mengubah data poliklinik
    public function update($id, $data)
    {
        return $this->db
            ->where('id', $id)
            ->update($this->table, $data);
    }

    // Menghapus data poliklinik
    public function delete($id)
    {
        return $this->db
            ->where('id', $id)
            ->delete($this->table);
    }

    // Memeriksa apakah nama poliklinik sudah digunakan
    public function is_name_exists($name, $exclude_id = NULL)
    {
        $this->db->where('name', $name);

        if ($exclude_id !== NULL) {
            $this->db->where('id !=', $exclude_id);
        }

        return $this->db
            ->count_all_results($this->table) > 0;
    }
}
