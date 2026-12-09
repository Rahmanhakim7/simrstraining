
<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Examination_model extends CI_Model
{
    /**
     * Mengambil seluruh data pemeriksaan awal.
     */
    public function get_all($keyword = NULL)
    {
        $this->db->select('
            e.id,
            e.registration_id,
            e.complaint,
            e.systolic,
            e.diastolic,
            e.pulse,
            e.temperature,
            e.respiratory_rate,
            e.weight,
            e.height,
            e.examined_at,
            r.registration_number,
            r.visit_date,
            p.name AS patient_name,
            p.medical_record_number,
            pc.name AS polyclinic_name,
            d.name AS doctor_name,
            u.name AS examiner_name
        ');

        $this->db->from('examinations e');
        $this->db->join(
            'registrations r',
            'r.id = e.registration_id'
        );
        $this->db->join(
            'patients p',
            'p.id = r.patient_id'
        );
        $this->db->join(
            'polyclinics pc',
            'pc.id = r.polyclinic_id'
        );
        $this->db->join(
            'doctors d',
            'd.id = r.doctor_id'
        );
        $this->db->join(
            'users u',
            'u.id = e.examined_by'
        );

        if (!empty($keyword)) {
            $this->db->group_start();
            $this->db->like('r.registration_number', $keyword);
            $this->db->or_like('p.name', $keyword);
            $this->db->or_like('p.medical_record_number', $keyword);
            $this->db->or_like('u.name', $keyword);
            $this->db->group_end();
        }

        $this->db->order_by('e.examined_at', 'DESC');

        return $this->db->get()->result();
    }

    /**
     * Mengambil detail pemeriksaan berdasarkan ID.
     */
    public function get_by_id($id)
    {
        $this->db->select('
            e.*,
            r.registration_number,
            r.visit_date,
            r.payment_type,
            r.status AS registration_status,
            p.name AS patient_name,
            p.medical_record_number,
            p.nik,
            p.gender,
            p.birth_date,
            p.address,
            p.phone,
            pc.name AS polyclinic_name,
            d.name AS doctor_name,
            u.name AS examiner_name
        ');

        $this->db->from('examinations e');
        $this->db->join(
            'registrations r',
            'r.id = e.registration_id'
        );
        $this->db->join(
            'patients p',
            'p.id = r.patient_id'
        );
        $this->db->join(
            'polyclinics pc',
            'pc.id = r.polyclinic_id'
        );
        $this->db->join(
            'doctors d',
            'd.id = r.doctor_id'
        );
        $this->db->join(
            'users u',
            'u.id = e.examined_by'
        );

        $this->db->where('e.id', $id);

        return $this->db->get()->row();
    }

    /**
     * Mengecek apakah pendaftaran sudah memiliki pemeriksaan.
     */
    public function get_by_registration_id($registration_id)
    {
        return $this->db
            ->where('registration_id', $registration_id)
            ->get('examinations')
            ->row();
    }

    /**
     * Menyimpan pemeriksaan awal.
     */
    public function insert($data)
    {
        return $this->db->insert('examinations', $data);
    }
}
