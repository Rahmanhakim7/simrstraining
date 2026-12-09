
<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Petugas_dashboard_model extends CI_Model
{
    // Total seluruh pasien
    public function get_total_patients()
    {
        return $this->db->count_all('patients');
    }

    // Total pendaftaran yang dibuat hari ini
    public function get_today_registrations()
    {
        $this->db->from('registrations');
        $this->db->where(
            'created_at::date = CURRENT_DATE',
            NULL,
            FALSE
        );

        return $this->db->count_all_results();
    }

    // Total pendaftaran yang masih menunggu
    public function get_waiting_registrations()
    {
        $this->db->where('status', 'MENUNGGU');

        return $this->db->count_all_results('registrations');
    }

    // Total pemeriksaan awal
    public function get_total_examinations()
    {
        return $this->db->count_all('examinations');
    }

    // Lima pendaftaran terbaru
    public function get_recent_registrations($limit = 5)
    {
        $this->db->select('
            r.id,
            r.registration_number,
            r.visit_date,
            r.status,
            p.medical_record_number,
            p.name AS patient_name,
            pc.name AS polyclinic_name
        ');

        $this->db->from('registrations r');
        $this->db->join('patients p', 'p.id = r.patient_id');
        $this->db->join('polyclinics pc', 'pc.id = r.polyclinic_id');
        $this->db->order_by('r.created_at', 'DESC');
        $this->db->limit($limit);

        return $this->db->get()->result();
    }
}
