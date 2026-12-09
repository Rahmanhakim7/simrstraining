<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * @property CI_DB_query_builder $db
 */
class Medical_record_model extends CI_Model
{
    protected $table = 'medical_records';

    public function __construct()
    {
        parent::__construct();
    }

    // Menyimpan hasil pemeriksaan medis dokter
    public function insert($data)
    {
        return $this->db->insert($this->table, $data);
    }

    // Mengambil hasil pemeriksaan berdasarkan pendaftaran
    public function get_by_registration_id($registration_id)
    {
        return $this->db
            ->where('registration_id', $registration_id)
            ->get($this->table)
            ->row();
    }
}
