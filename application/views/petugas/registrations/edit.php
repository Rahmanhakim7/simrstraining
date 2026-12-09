<?php

/**
 * @var object $registration
 * @var object[] $patients
 * @var object[] $polyclinics
 * @var object[] $doctors
 */
?>

<div class="space-y-6">

    <!-- Header -->
    <div>
        <h2 class="text-2xl font-bold text-slate-800">
            Edit Pendaftaran
        </h2>

        <p class="text-sm text-slate-500 mt-1">
            Perbarui informasi pendaftaran kunjungan pasien rawat jalan.
        </p>
    </div>

    <!-- Notifikasi Error -->
    <?php if ($this->session->flashdata('error')) : ?>
        <div class="p-4 rounded-lg bg-red-100 text-red-700 text-sm">
            <?= html_escape($this->session->flashdata('error')); ?>
        </div>
    <?php endif; ?>

    <!-- Form Edit -->
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">

        <form
            action="<?= site_url('petugas/registrations/update/' . $registration->id); ?>"
            method="POST"
            class="space-y-5">

            <!-- Nomor Pendaftaran -->
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">
                    Nomor Pendaftaran
                </label>

                <input
                    type="text"
                    value="<?= html_escape($registration->registration_number); ?>"
                    readonly
                    class="w-full px-4 py-2.5 bg-slate-100 border border-slate-300
                           rounded-lg text-sm text-slate-600 cursor-not-allowed">
            </div>
            <!-- Status Pendaftaran -->
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">
                    Status Pendaftaran
                </label>

                <?php
                $status_class = [
                    'MENUNGGU'  => 'bg-yellow-100 text-yellow-700',
                    'DIPERIKSA' => 'bg-blue-100 text-blue-700',
                    'SELESAI'   => 'bg-green-100 text-green-700',
                    'BATAL'     => 'bg-red-100 text-red-700'
                ];

                $class = $status_class[$registration->status]
                    ?? 'bg-slate-100 text-slate-700';
                ?>

                <div class="w-full px-4 py-2.5 bg-slate-100 border border-slate-300
                rounded-lg flex items-center">

                    <span class="inline-flex px-3 py-1 rounded-full
                     text-xs font-semibold <?= $class; ?>">
                        <?= html_escape($registration->status); ?>
                    </span>

                </div>
            </div>

            <!-- Tanggal Kunjungan -->
            <div>
                <label for="visit_date"
                    class="block text-sm font-medium text-slate-700 mb-2">
                    Tanggal Kunjungan
                </label>

                <input
                    type="date"
                    id="visit_date"
                    name="visit_date"
                    value="<?= html_escape($registration->visit_date); ?>"
                    required
                    class="w-full px-4 py-2.5 border border-slate-300 rounded-lg
                           text-sm focus:outline-none focus:ring-2
                           focus:ring-blue-500">
            </div>

            <!-- Pasien -->
            <div>
                <label for="patient_id"
                    class="block text-sm font-medium text-slate-700 mb-2">
                    Pasien
                </label>

                <select
                    id="patient_id"
                    name="patient_id"
                    required
                    class="w-full px-4 py-2.5 border border-slate-300 rounded-lg
                           text-sm focus:outline-none focus:ring-2
                           focus:ring-blue-500">

                    <option value="">Pilih Pasien</option>

                    <?php foreach ($patients as $patient) : ?>
                        <option
                            value="<?= $patient->id; ?>"
                            <?= (string) $registration->patient_id === (string) $patient->id
                                ? 'selected' : ''; ?>>

                            <?= html_escape(
                                $patient->medical_record_number . ' - ' . $patient->name
                            ); ?>

                        </option>
                    <?php endforeach; ?>

                </select>
            </div>

            <!-- Poliklinik -->
            <div>
                <label for="polyclinic_id"
                    class="block text-sm font-medium text-slate-700 mb-2">
                    Poliklinik
                </label>

                <select
                    id="polyclinic_id"
                    name="polyclinic_id"
                    required
                    class="w-full px-4 py-2.5 border border-slate-300 rounded-lg
                           text-sm focus:outline-none focus:ring-2
                           focus:ring-blue-500">

                    <option value="">Pilih Poliklinik</option>

                    <?php foreach ($polyclinics as $polyclinic) : ?>
                        <option
                            value="<?= $polyclinic->id; ?>"
                            <?= (string) $registration->polyclinic_id === (string) $polyclinic->id
                                ? 'selected' : ''; ?>>

                            <?= html_escape($polyclinic->name); ?>

                        </option>
                    <?php endforeach; ?>

                </select>
            </div>

            <!-- Dokter -->
            <div>
                <label for="doctor_id"
                    class="block text-sm font-medium text-slate-700 mb-2">
                    Dokter
                </label>

                <select
                    id="doctor_id"
                    name="doctor_id"
                    required
                    class="w-full px-4 py-2.5 border border-slate-300 rounded-lg
                           text-sm focus:outline-none focus:ring-2
                           focus:ring-blue-500">

                    <option value="">Pilih Dokter</option>

                    <?php foreach ($doctors as $doctor) : ?>
                        <option
                            value="<?= $doctor->id; ?>"
                            <?= (string) $registration->doctor_id === (string) $doctor->id
                                ? 'selected' : ''; ?>>

                            <?= html_escape($doctor->name); ?>

                        </option>
                    <?php endforeach; ?>

                </select>
            </div>

            <!-- Jenis Pembayaran -->
            <div>
                <label for="payment_type"
                    class="block text-sm font-medium text-slate-700 mb-2">
                    Jenis Pembayaran
                </label>

                <select
                    id="payment_type"
                    name="payment_type"
                    required
                    class="w-full px-4 py-2.5 border border-slate-300 rounded-lg
                           text-sm focus:outline-none focus:ring-2
                           focus:ring-blue-500">

                    <option value="">Pilih Pembayaran</option>

                    <option value="UMUM"
                        <?= $registration->payment_type === 'UMUM' ? 'selected' : ''; ?>>
                        Umum
                    </option>

                    <option value="BPJS"
                        <?= $registration->payment_type === 'BPJS' ? 'selected' : ''; ?>>
                        BPJS
                    </option>

                </select>
            </div>

            <!-- Keluhan Utama -->
            <div>
                <label for="chief_complaint"
                    class="block text-sm font-medium text-slate-700 mb-2">
                    Keluhan Utama
                </label>

                <textarea
                    id="chief_complaint"
                    name="chief_complaint"
                    rows="4"
                    required
                    placeholder="Masukkan keluhan utama pasien..."
                    class="w-full px-4 py-2.5 border border-slate-300 rounded-lg
                           text-sm focus:outline-none focus:ring-2
                           focus:ring-blue-500"><?= html_escape($registration->chief_complaint); ?></textarea>
            </div>

            <!-- Tombol -->
            <div class="flex flex-col sm:flex-row justify-end gap-3 pt-4 border-t border-slate-200">

                <a href="<?= site_url('petugas/registrations'); ?>"
                    class="inline-flex items-center justify-center gap-2 px-5 py-2.5
                           bg-slate-900 hover:bg-black text-white text-sm
                           font-semibold rounded-lg shadow-md hover:shadow-lg
                           transition-all duration-200 hover:-translate-y-0.5">
                    Batal
                </a>

                <button
                    type="submit"
                    class="inline-flex items-center justify-center gap-2 px-5 py-2.5
                           bg-blue-600 hover:bg-blue-700 text-white text-sm
                           font-semibold rounded-lg shadow-md hover:shadow-lg
                           transition-all duration-200 hover:-translate-y-0.5">
                    Simpan Perubahan
                </button>

            </div>

        </form>

    </div>

</div>

<!-- AJAX Dokter berdasarkan Poliklinik -->
<script>
    document.addEventListener('DOMContentLoaded', function() {

        const polyclinicSelect = document.getElementById('polyclinic_id');
        const doctorSelect = document.getElementById('doctor_id');

        const doctorUrl = "<?= site_url('petugas/registrations/doctors/'); ?>";

        polyclinicSelect.addEventListener('change', function() {

            const polyclinicId = this.value;

            doctorSelect.innerHTML = '<option value="">Memuat dokter...</option>';
            doctorSelect.disabled = true;

            if (!polyclinicId) {
                doctorSelect.innerHTML = '<option value="">Pilih Poliklinik Terlebih Dahulu</option>';
                return;
            }

            fetch(doctorUrl + polyclinicId)
                .then(response => {
                    if (!response.ok) {
                        throw new Error('Gagal mengambil data dokter.');
                    }

                    return response.json();
                })
                .then(doctors => {

                    doctorSelect.innerHTML = '<option value="">Pilih Dokter</option>';

                    if (doctors.length === 0) {
                        doctorSelect.innerHTML =
                            '<option value="">Tidak ada dokter aktif</option>';
                    }

                    doctors.forEach(doctor => {

                        const option = document.createElement('option');

                        option.value = doctor.id;
                        option.textContent = doctor.name;

                        doctorSelect.appendChild(option);
                    });

                    doctorSelect.disabled = false;
                })
                .catch(error => {

                    console.error(error);

                    doctorSelect.innerHTML =
                        '<option value="">Gagal memuat dokter</option>';

                    doctorSelect.disabled = false;
                });

        });

    });
</script>