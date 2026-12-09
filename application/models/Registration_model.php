
<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * @property CI_DB_query_builder $db
 */

class Registration_model extends CI_Model
{
    protected $table = 'registrations';

    // Mengambil seluruh data pendaftaran
    public function get_all($keyword = NULL)
    {
        $this->db
            ->select('
                registrations.*,
                patients.name AS patient_name,
                patients.medical_record_number,
                polyclinics.name AS polyclinic_name,
                doctors.name AS doctor_name
            ')
            ->from($this->table)
            ->join('patients', 'patients.id = registrations.patient_id')
            ->join('polyclinics', 'polyclinics.id = registrations.polyclinic_id')
            ->join('doctors', 'doctors.id = registrations.doctor_id');

        if (!empty($keyword)) {
            $this->db->group_start()
                ->like('registrations.registration_number', $keyword)
                ->or_like('patients.name', $keyword)
                ->or_like('patients.medical_record_number', $keyword)
                ->or_like('doctors.name', $keyword)
                ->group_end();
        }

        return $this->db
            ->order_by('registrations.created_at', 'DESC')
            ->get()
            ->result();
    }

    // Mengambil satu pendaftaran berdasarkan ID
    public function get_by_id($id)
    {
        return $this->db
            ->where('id', $id)
            ->get($this->table)
            ->row();
    }

    // Mengambil seluruh pasien yang masih aktif
    public function get_active_patients()
    {
        return $this->db
            ->where('is_active', 'true')
            ->order_by('name', 'ASC')
            ->get('patients')
            ->result();
    }

    // Mengambil seluruh data poliklinik
    public function get_active_polyclinics()
    {
        return $this->db
            ->order_by('name', 'ASC')
            ->get('polyclinics')
            ->result();
    }

    // Mengambil dokter aktif berdasarkan poliklinik
    public function get_active_doctors($polyclinic_id)
    {
        return $this->db
            ->where('polyclinic_id', $polyclinic_id)
            ->where('is_active', 'true')
            ->order_by('name', 'ASC')
            ->get('doctors')
            ->result();
    }

    // Mengambil pasien aktif berdasarkan ID
    public function get_active_patient_by_id($patient_id)
    {
        return $this->db
            ->where('id', $patient_id)
            ->where('is_active', 'true')
            ->get('patients')
            ->row();
    }

    // Mengambil poliklinik berdasarkan ID
    public function get_polyclinic_by_id($polyclinic_id)
    {
        return $this->db
            ->where('id', $polyclinic_id)
            ->get('polyclinics')
            ->row();
    }

    // Mengambil dokter aktif berdasarkan ID dan poliklinik
    public function get_active_doctor_by_id($doctor_id, $polyclinic_id)
    {
        return $this->db
            ->where('id', $doctor_id)
            ->where('polyclinic_id', $polyclinic_id)
            ->where('is_active', 'true')
            ->get('doctors')
            ->row();
    }

    // Menyimpan pendaftaran baru
    public function insert($data)
    {
        return $this->db->insert($this->table, $data);
    }

    // Memperbarui data pendaftaran
    public function update($id, $data)
    {
        $this->db->where('id', $id);

        return $this->db->update($this->table, $data);
    }
    // Mengambil detail pendaftaran beserta data pasien, poliklinik, dan dokter
    public function get_detail_by_id($id)
    {
        return $this->db
            ->select('
            registrations.*,
            patients.medical_record_number,
            patients.nik,
            patients.name AS patient_name,
            patients.gender,
            patients.birth_date,
            patients.address,
            patients.phone,
            polyclinics.name AS polyclinic_name,
            doctors.name AS doctor_name
        ')
            ->from($this->table)
            ->join('patients', 'patients.id = registrations.patient_id')
            ->join('polyclinics', 'polyclinics.id = registrations.polyclinic_id')
            ->join('doctors', 'doctors.id = registrations.doctor_id')
            ->where('registrations.id', $id)
            ->get()
            ->row();
    }

    // Mengambil pendaftaran pasien khusus dokter yang sedang login
    public function get_doctor_registrations($doctor_id, $keyword = NULL)
    {
        $this->db
            ->select('
                registrations.*,
                patients.name AS patient_name,
                patients.medical_record_number,
                polyclinics.name AS polyclinic_name,
                doctors.name AS doctor_name
            ')
            ->from($this->table)
            ->join('patients', 'patients.id = registrations.patient_id')
            ->join('polyclinics', 'polyclinics.id = registrations.polyclinic_id')
            ->join('doctors', 'doctors.id = registrations.doctor_id');

        // Membatasi data berdasarkan dokter yang login
        $this->db->where('registrations.doctor_id', $doctor_id);

        // Hanya pasien yang sudah menjalani pemeriksaan awal
        $this->db->where('registrations.status', 'DIPERIKSA');

        // Fitur pencarian
        if (!empty($keyword)) {
            $this->db->group_start()
                ->like('registrations.registration_number', $keyword)
                ->or_like('patients.name', $keyword)
                ->or_like('patients.medical_record_number', $keyword)
                ->group_end();
        }

        return $this->db
            ->order_by('registrations.visit_date', 'ASC')
            ->order_by('registrations.created_at', 'ASC')
            ->get()
            ->result();
    }
    // Mengambil detail pendaftaran beserta pemeriksaan awal
    // khusus untuk dokter yang sedang login
    public function get_doctor_registration_detail($registration_id, $doctor_id)
    {
        return $this->db
            ->select('
            registrations.*,
            patients.medical_record_number,
            patients.nik,
            patients.name AS patient_name,
            patients.gender,
            patients.birth_date,
            patients.address,
            patients.phone,
            polyclinics.name AS polyclinic_name,
            doctors.name AS doctor_name,
            examinations.complaint AS initial_complaint,
            examinations.systolic,
            examinations.diastolic,
            examinations.pulse,
            examinations.temperature,
            examinations.respiratory_rate,
            examinations.weight,
            examinations.height,
            examinations.examined_at AS initial_examined_at
        ')
            ->from($this->table)
            ->join('patients', 'patients.id = registrations.patient_id')
            ->join('polyclinics', 'polyclinics.id = registrations.polyclinic_id')
            ->join('doctors', 'doctors.id = registrations.doctor_id')
            ->join(
                'examinations',
                'examinations.registration_id = registrations.id',
                'left'
            )
            ->where('registrations.id', $registration_id)
            ->where('registrations.doctor_id', $doctor_id)
            ->where('registrations.status', 'DIPERIKSA')
            ->get()
            ->row();
    }

    // Mengambil riwayat pemeriksaan yang sudah selesai
    // berdasarkan dokter yang sedang login
    public function get_doctor_completed_registrations($doctor_id, $keyword = NULL)
    {
        $this->db->select('
        registrations.id,
        registrations.registration_number,
        registrations.visit_date,
        registrations.status,
        patients.name AS patient_name,
        patients.medical_record_number,
        polyclinics.name AS polyclinic_name,
        medical_records.diagnosis,
        medical_records.treatment,
        medical_records.examined_at
    ');

        $this->db->from('registrations');

        $this->db->join(
            'patients',
            'patients.id = registrations.patient_id'
        );

        $this->db->join(
            'polyclinics',
            'polyclinics.id = registrations.polyclinic_id'
        );

        $this->db->join(
            'medical_records',
            'medical_records.registration_id = registrations.id'
        );

        // Hanya mengambil riwayat milik dokter yang login
        $this->db->where('registrations.doctor_id', $doctor_id);

        // Hanya mengambil pendaftaran yang sudah selesai
        $this->db->where('registrations.status', 'SELESAI');

        // Pencarian riwayat
        if (!empty($keyword)) {
            $this->db->group_start();
            $this->db->like('registrations.registration_number', $keyword);
            $this->db->or_like('patients.medical_record_number', $keyword);
            $this->db->or_like('patients.name', $keyword);
            $this->db->or_like('medical_records.diagnosis', $keyword);
            $this->db->group_end();
        }

        $this->db->order_by('medical_records.examined_at', 'DESC');

        return $this->db->get()->result();
    }
}
