<?php

/**
 * @var object[] $patients
 * @var object[] $polyclinics
 * @var object[] $doctors
 */
?>

<div class="space-y-6">

    <!-- Header Halaman -->
    <div>
        <h2 class="text-2xl font-bold text-slate-800">
            Pendaftaran Rawat Jalan
        </h2>

        <p class="text-sm text-slate-500 mt-1">
            Formulir pendaftaran kunjungan pasien rawat jalan.
        </p>
    </div>

    <!-- Form Pendaftaran -->
    <div class="bg-white rounded-xl shadow-sm border border-slate-200">

        <div class="p-5 border-b border-slate-200">
            <h3 class="font-semibold text-slate-800">
                Formulir Pendaftaran Pasien
            </h3>
            <p class="text-sm text-slate-500 mt-1">
                Lengkapi informasi pasien dan kunjungan.
            </p>
        </div>

        <form action="<?= site_url('petugas/registrations/store'); ?>"
            method="POST">

            <div class="p-5 space-y-5">

                <!-- Tanggal Kunjungan -->
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">
                        Tanggal Kunjungan
                    </label>

                    <input
                        type="date"
                        name="visit_date"
                        value="<?= date('Y-m-d'); ?>"
                        required
                        class="w-full px-4 py-2.5 border border-slate-300 rounded-lg
                               text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <!-- Pasien -->
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">
                        Pasien
                    </label>

                    <select
                        name="patient_id"
                        required
                        class="w-full px-4 py-2.5 border border-slate-300 rounded-lg
                               text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">

                        <option value="">-- Pilih Pasien --</option>

                        <?php foreach ($patients as $patient) : ?>
                            <option value="<?= $patient->id; ?>">
                                <?= html_escape($patient->medical_record_number); ?>
                                -
                                <?= html_escape($patient->name); ?>
                            </option>
                        <?php endforeach; ?>

                    </select>
                </div>

                <!-- Poliklinik -->
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">
                        Poliklinik
                    </label>

                    <select
                        name="polyclinic_id"
                        id="polyclinic_id"
                        required
                        class="w-full px-4 py-2.5 border border-slate-300 rounded-lg
                               text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">

                        <option value="">-- Pilih Poliklinik --</option>

                        <?php foreach ($polyclinics as $polyclinic) : ?>
                            <option value="<?= $polyclinic->id; ?>">
                                <?= html_escape($polyclinic->name); ?>
                            </option>
                        <?php endforeach; ?>

                    </select>
                </div>

                <!-- Dokter -->
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">
                        Dokter
                    </label>

                    <select
                        name="doctor_id"
                        id="doctor_id"
                        required
                        disabled
                        class="w-full px-4 py-2.5 border border-slate-300 rounded-lg
                               text-sm bg-slate-100 focus:outline-none focus:ring-2 focus:ring-blue-500">

                        <option value="">-- Pilih Poliklinik Terlebih Dahulu --</option>

                    </select>
                </div>

                <!-- Jenis Pembayaran -->
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">
                        Jenis Pembayaran
                    </label>

                    <select
                        name="payment_type"
                        required
                        class="w-full px-4 py-2.5 border border-slate-300 rounded-lg
                               text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">

                        <option value="">-- Pilih Pembayaran --</option>
                        <option value="UMUM">Umum</option>
                        <option value="BPJS">BPJS</option>

                    </select>
                </div>

                <!-- Keluhan Utama -->
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">
                        Keluhan Utama
                    </label>

                    <textarea
                        name="chief_complaint"
                        rows="4"
                        required
                        placeholder="Masukkan keluhan utama pasien..."
                        class="w-full px-4 py-2.5 border border-slate-300 rounded-lg
                               text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"></textarea>
                </div>

            </div>

            <!-- Tombol -->
            <div class="flex flex-col-reverse sm:flex-row sm:justify-end gap-3
                        p-5 border-t border-slate-200">

                <a href="<?= site_url('petugas/registrations'); ?>"
                    class="px-5 py-2.5 bg-slate-100 hover:bg-slate-200
                           text-slate-700 text-sm font-medium rounded-lg
                           text-center transition">
                    Kembali
                </a>

                <button
                    type="submit"
                    class="px-5 py-2.5 bg-blue-600 hover:bg-blue-700
                           text-white text-sm font-medium rounded-lg transition">
                    Simpan Pendaftaran
                </button>

            </div>

        </form>

    </div>

</div>


<script>
    document.addEventListener('DOMContentLoaded', function() {

        const polyclinicSelect = document.getElementById('polyclinic_id');
        const doctorSelect = document.getElementById('doctor_id');

        polyclinicSelect.addEventListener('change', function() {

            const polyclinicId = this.value;

            // Kosongkan dropdown dokter
            doctorSelect.innerHTML = '';

            if (!polyclinicId) {
                doctorSelect.disabled = true;
                doctorSelect.innerHTML = `
                <option value="">-- Pilih Poliklinik Terlebih Dahulu --</option>
            `;
                return;
            }

            // Tampilkan status loading
            doctorSelect.disabled = true;
            doctorSelect.innerHTML = `
            <option value="">Memuat data dokter...</option>
        `;

            // Ambil data dokter berdasarkan poliklinik
            fetch(`<?= site_url('petugas/registrations/doctors/'); ?>${polyclinicId}`)
                .then(response => {
                    if (!response.ok) {
                        throw new Error('Gagal mengambil data dokter.');
                    }

                    return response.json();
                })
                .then(doctors => {

                    doctorSelect.innerHTML = '';

                    if (doctors.length === 0) {
                        doctorSelect.innerHTML = `
                        <option value="">Dokter tidak tersedia</option>
                    `;
                        doctorSelect.disabled = true;
                        return;
                    }

                    doctorSelect.innerHTML = `
                    <option value="">-- Pilih Dokter --</option>
                `;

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

                    doctorSelect.innerHTML = `
                    <option value="">Gagal memuat dokter</option>
                `;

                    doctorSelect.disabled = true;

                });

        });

    });
</script>