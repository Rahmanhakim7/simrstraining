
<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * @property CI_DB_query_builder $db
 */

class Patient_model extends CI_Model
{
    protected $table = 'patients';

    // Menampilkan seluruh pasien dan pencarian
    public function get_all($keyword = NULL)
    {
        if (!empty($keyword)) {
            $this->db->group_start()
                ->like('medical_record_number', $keyword)
                ->or_like('nik', $keyword)
                ->or_like('name', $keyword)
                ->group_end();
        }

        return $this->db
            ->order_by('created_at', 'DESC')
            ->get($this->table)
            ->result();
    }

    // Mengambil pasien berdasarkan ID
    public function get_by_id($id)
    {
        return $this->db
            ->where('id', $id)
            ->get($this->table)
            ->row();
    }

    // Menambahkan pasien baru
    public function insert($data)
    {
        return $this->db->insert($this->table, $data);
    }

    // Memperbarui data pasien
    public function update($id, $data)
    {
        $this->db->where('id', $id);

        return $this->db->update($this->table, $data);
    }

    // Menonaktifkan pasien
    public function deactivate($id)
    {
        $this->db->where('id', $id);
        $this->db->where('is_active', TRUE);

        return $this->db->update($this->table, [
            'is_active'  => FALSE,
            'updated_at' => date('Y-m-d H:i:s')
        ]);
    }

    // Menghapus pasien secara permanen
    public function delete($id)
    {
        return $this->db
            ->where('id', $id)
            ->delete($this->table);
    }
}
