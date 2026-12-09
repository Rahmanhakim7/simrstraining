<?php

/**
 * @var object $registration
 * @var object|null $medical_record
 */
?>
<div class="space-y-6">

    <div>
        <h2 class="text-2xl font-bold text-slate-800">
            Pemeriksaan Pasien
        </h2>
        <p class="text-sm text-slate-500 mt-1">
            Informasi pasien dan hasil pemeriksaan awal.
        </p>
    </div>

    <!-- Informasi Pasien -->
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
        <h3 class="font-semibold text-lg text-slate-800 mb-4">
            Informasi Pasien
        </h3>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
            <div>
                <p class="text-slate-500">Nomor Pendaftaran</p>
                <p class="font-medium text-slate-800">
                    <?= html_escape($registration->registration_number); ?>
                </p>
            </div>

            <div>
                <p class="text-slate-500">Nomor Rekam Medis</p>
                <p class="font-medium text-slate-800">
                    <?= html_escape($registration->medical_record_number); ?>
                </p>
            </div>

            <div>
                <p class="text-slate-500">Nama Pasien</p>
                <p class="font-medium text-slate-800">
                    <?= html_escape($registration->patient_name); ?>
                </p>
            </div>

            <div>
                <p class="text-slate-500">Poliklinik</p>
                <p class="font-medium text-slate-800">
                    <?= html_escape($registration->polyclinic_name); ?>
                </p>
            </div>

            <div>
                <p class="text-slate-500">Tanggal Kunjungan</p>
                <p class="font-medium text-slate-800">
                    <?= html_escape($registration->visit_date); ?>
                </p>
            </div>

            <div>
                <p class="text-slate-500">Keluhan Utama</p>
                <p class="font-medium text-slate-800">
                    <?= html_escape($registration->chief_complaint); ?>
                </p>
            </div>
        </div>
    </div>

    <!-- Pemeriksaan Awal Petugas -->
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
        <h3 class="font-semibold text-lg text-slate-800 mb-4">
            Hasil Pemeriksaan Awal Petugas
        </h3>

        <?php if (!empty($registration->initial_examined_at)): ?>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">

                <div>
                    <p class="text-slate-500">Tekanan Darah</p>
                    <p class="font-medium text-slate-800">
                        <?= html_escape($registration->systolic); ?> /
                        <?= html_escape($registration->diastolic); ?> mmHg
                    </p>
                </div>

                <div>
                    <p class="text-slate-500">Denyut Nadi</p>
                    <p class="font-medium text-slate-800">
                        <?= html_escape($registration->pulse); ?> bpm
                    </p>
                </div>

                <div>
                    <p class="text-slate-500">Suhu Tubuh</p>
                    <p class="font-medium text-slate-800">
                        <?= html_escape($registration->temperature); ?> °C
                    </p>
                </div>

                <div>
                    <p class="text-slate-500">Frekuensi Pernapasan</p>
                    <p class="font-medium text-slate-800">
                        <?= html_escape($registration->respiratory_rate); ?> kali/menit
                    </p>
                </div>

                <div>
                    <p class="text-slate-500">Berat Badan</p>
                    <p class="font-medium text-slate-800">
                        <?= html_escape($registration->weight); ?> kg
                    </p>
                </div>

                <div>
                    <p class="text-slate-500">Tinggi Badan</p>
                    <p class="font-medium text-slate-800">
                        <?= html_escape($registration->height); ?> cm
                    </p>
                </div>

                <div class="md:col-span-2">
                    <p class="text-slate-500">Keluhan Saat Pemeriksaan Awal</p>
                    <p class="font-medium text-slate-800">
                        <?= html_escape($registration->initial_complaint); ?>
                    </p>
                </div>

            </div>

        <?php else: ?>

            <p class="text-sm text-amber-600">
                Data pemeriksaan awal Petugas belum tersedia.
            </p>

        <?php endif; ?>
    </div>

    <!-- Form Pemeriksaan Medis Dokter -->
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
        <h3 class="font-semibold text-lg text-slate-800 mb-4">
            Pemeriksaan Medis Dokter
        </h3>

        <?php if (empty($medical_record)): ?>

            <?= form_open('dokter/registrations/examination/store/' . $registration->id); ?>

            <div class="space-y-5">

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">
                        Diagnosis
                    </label>
                    <textarea
                        name="diagnosis"
                        rows="3"
                        required
                        class="w-full rounded-lg border border-slate-300 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500"
                        placeholder="Masukkan diagnosis pasien..."></textarea>
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">
                        Tindakan / Pengobatan
                    </label>
                    <textarea
                        name="treatment"
                        rows="3"
                        required
                        class="w-full rounded-lg border border-slate-300 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500"
                        placeholder="Masukkan tindakan atau pengobatan..."></textarea>
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">
                        Catatan Tambahan
                    </label>
                    <textarea
                        name="notes"
                        rows="3"
                        class="w-full rounded-lg border border-slate-300 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500"
                        placeholder="Catatan tambahan (opsional)..."></textarea>
                </div>

                <div class="flex justify-end">
                    <button
                        type="submit"
                        class="px-5 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                        Simpan Pemeriksaan
                    </button>
                </div>

            </div>

            <?= form_close(); ?>

        <?php else: ?>

            <div class="space-y-4 text-sm">
                <div>
                    <p class="text-slate-500">Diagnosis</p>
                    <p class="font-medium text-slate-800">
                        <?= html_escape($medical_record->diagnosis); ?>
                    </p>
                </div>

                <div>
                    <p class="text-slate-500">Tindakan / Pengobatan</p>
                    <p class="font-medium text-slate-800">
                        <?= html_escape($medical_record->treatment); ?>
                    </p>
                </div>

                <div>
                    <p class="text-slate-500">Catatan Tambahan</p>
                    <p class="font-medium text-slate-800">
                        <?= html_escape($medical_record->notes ?? '-'); ?>
                    </p>
                </div>
            </div>

        <?php endif; ?>
    </div>


</div>