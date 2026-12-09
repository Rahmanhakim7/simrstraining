
<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Dokter_dashboard_model extends CI_Model
{
    // Mencari data dokter berdasarkan akun yang sedang login
    public function get_doctor_id_by_user_id($user_id)
    {
        $this->db->select('id');
        $this->db->from('doctors');
        $this->db->where('user_id', $user_id);

        $doctor = $this->db->get()->row();

        return $doctor ? $doctor->id : NULL;
    }

    // Jumlah pasien yang menunggu pemeriksaan dokter
    public function get_waiting_patients($doctor_id)
    {
        $this->db->from('registrations');
        $this->db->where('doctor_id', $doctor_id);
        $this->db->where('status', 'DIPERIKSA');

        return $this->db->count_all_results();
    }

    // Jumlah pasien yang sudah selesai diperiksa
    public function get_completed_patients($doctor_id)
    {
        $this->db->from('registrations');
        $this->db->where('doctor_id', $doctor_id);
        $this->db->where('status', 'SELESAI');

        return $this->db->count_all_results();
    }

    // Jumlah kunjungan dokter hari ini

    public function get_today_registrations($doctor_id)
    {
        $this->db->from('registrations');
        $this->db->where('doctor_id', $doctor_id);
        $this->db->where(
            'visit_date = CURRENT_DATE',
            NULL,
            FALSE
        );
        $this->db->where_in('status', ['DIPERIKSA', 'SELESAI']);

        return $this->db->count_all_results();
    }


    // Daftar pasien yang menunggu pemeriksaan dokter
    public function get_waiting_registration_list($doctor_id, $limit = 5)
    {
        $this->db->select('
            r.id,
            r.registration_number,
            r.visit_date,
            r.chief_complaint,
            p.medical_record_number,
            p.name AS patient_name,
            pc.name AS polyclinic_name
        ');

        $this->db->from('registrations r');
        $this->db->join('patients p', 'p.id = r.patient_id');
        $this->db->join('polyclinics pc', 'pc.id = r.polyclinic_id');

        $this->db->where('r.doctor_id', $doctor_id);
        $this->db->where('r.status', 'DIPERIKSA');

        $this->db->order_by('r.visit_date', 'ASC');
        $this->db->order_by('r.created_at', 'ASC');
        $this->db->limit($limit);

        return $this->db->get()->result();
    }
}
