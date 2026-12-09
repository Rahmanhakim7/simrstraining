<?php

/**
 * @var object $registration
 */
?>

<div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">

    <!-- Header -->
    <div class="flex items-center justify-between mb-6">
        <div>
            <h2 class="text-xl font-bold text-slate-800">
                Pemeriksaan Awal Pasien
            </h2>
            <p class="text-sm text-slate-500 mt-1">
                Catat keluhan dan tanda-tanda vital pasien.
            </p>
        </div>
    </div>

    <!-- Informasi Pasien -->
    <div class="bg-slate-50 border border-slate-200 rounded-xl p-5 mb-6">

        <h3 class="text-sm font-semibold text-slate-700 mb-4">
            Informasi Pendaftaran dan Pasien
        </h3>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

            <div>
                <p class="text-xs text-slate-500">Nomor Pendaftaran</p>
                <p class="text-sm font-semibold text-slate-800 mt-1">
                    <?= html_escape($registration->registration_number); ?>
                </p>
            </div>

            <div>
                <p class="text-xs text-slate-500">Tanggal Kunjungan</p>
                <p class="text-sm font-semibold text-slate-800 mt-1">
                    <?= date('d-m-Y', strtotime($registration->visit_date)); ?>
                </p>
            </div>

            <div>
                <p class="text-xs text-slate-500">Nama Pasien</p>
                <p class="text-sm font-semibold text-slate-800 mt-1">
                    <?= html_escape($registration->patient_name); ?>
                </p>
            </div>

            <div>
                <p class="text-xs text-slate-500">Nomor Rekam Medis</p>
                <p class="text-sm font-semibold text-slate-800 mt-1">
                    <?= html_escape($registration->medical_record_number); ?>
                </p>
            </div>

            <div>
                <p class="text-xs text-slate-500">Poliklinik</p>
                <p class="text-sm font-semibold text-slate-800 mt-1">
                    <?= html_escape($registration->polyclinic_name); ?>
                </p>
            </div>

            <div>
                <p class="text-xs text-slate-500">Dokter</p>
                <p class="text-sm font-semibold text-slate-800 mt-1">
                    <?= html_escape($registration->doctor_name); ?>
                </p>
            </div>

        </div>
    </div>

    <!-- Form Pemeriksaan -->
    <form
        action="<?= site_url('petugas/registrations/examination/store/' . $registration->id); ?>"
        method="POST">

        <!-- Keluhan -->
        <div class="mb-6">
            <label class="block text-sm font-medium text-slate-700 mb-2">
                Keluhan Pasien
                <span class="text-red-500">*</span>
            </label>

            <textarea
                name="complaint"
                rows="3"
                required
                placeholder="Tuliskan keluhan pasien..."
                class="w-full px-4 py-3 border border-slate-300 rounded-lg
                       focus:ring-2 focus:ring-blue-500 focus:border-blue-500
                       outline-none transition"></textarea>
        </div>

        <!-- Tanda Vital -->
        <div class="mb-6">

            <h3 class="text-lg font-semibold text-slate-800 mb-4">
                Pencatatan Tanda Vital
            </h3>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                <!-- Sistolik -->
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">
                        Tekanan Darah Sistolik (mmHg)
                        <span class="text-red-500">*</span>
                    </label>

                    <input
                        type="number"
                        name="systolic"
                        min="1"
                        max="999"
                        required
                        placeholder="Contoh: 120"
                        class="w-full px-4 py-3 border border-slate-300 rounded-lg
                               focus:ring-2 focus:ring-blue-500 outline-none">
                </div>

                <!-- Diastolik -->
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">
                        Tekanan Darah Diastolik (mmHg)
                        <span class="text-red-500">*</span>
                    </label>

                    <input
                        type="number"
                        name="diastolic"
                        min="1"
                        max="999"
                        required
                        placeholder="Contoh: 80"
                        class="w-full px-4 py-3 border border-slate-300 rounded-lg
                               focus:ring-2 focus:ring-blue-500 outline-none">
                </div>

                <!-- Denyut Nadi -->
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">
                        Denyut Nadi (bpm)
                        <span class="text-red-500">*</span>
                    </label>

                    <input
                        type="number"
                        name="pulse"
                        min="1"
                        max="999"
                        required
                        placeholder="Contoh: 80"
                        class="w-full px-4 py-3 border border-slate-300 rounded-lg
                               focus:ring-2 focus:ring-blue-500 outline-none">
                </div>

                <!-- Suhu -->
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">
                        Suhu Tubuh (°C)
                        <span class="text-red-500">*</span>
                    </label>

                    <input
                        type="number"
                        name="temperature"
                        min="1"
                        max="99"
                        step="0.1"
                        required
                        placeholder="Contoh: 36.5"
                        class="w-full px-4 py-3 border border-slate-300 rounded-lg
                               focus:ring-2 focus:ring-blue-500 outline-none">
                </div>

                <!-- Pernapasan -->
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">
                        Frekuensi Pernapasan (/menit)
                        <span class="text-red-500">*</span>
                    </label>

                    <input
                        type="number"
                        name="respiratory_rate"
                        min="1"
                        max="999"
                        required
                        placeholder="Contoh: 20"
                        class="w-full px-4 py-3 border border-slate-300 rounded-lg
                               focus:ring-2 focus:ring-blue-500 outline-none">
                </div>

                <!-- Berat Badan -->
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">
                        Berat Badan (kg)
                        <span class="text-red-500">*</span>
                    </label>

                    <input
                        type="number"
                        name="weight"
                        min="0.1"
                        max="999.9"
                        step="0.1"
                        required
                        placeholder="Contoh: 60"
                        class="w-full px-4 py-3 border border-slate-300 rounded-lg
                               focus:ring-2 focus:ring-blue-500 outline-none">
                </div>

                <!-- Tinggi Badan -->
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">
                        Tinggi Badan (cm)
                        <span class="text-red-500">*</span>
                    </label>

                    <input
                        type="number"
                        name="height"
                        min="0.1"
                        max="999.9"
                        step="0.1"
                        required
                        placeholder="Contoh: 165"
                        class="w-full px-4 py-3 border border-slate-300 rounded-lg
                               focus:ring-2 focus:ring-blue-500 outline-none">
                </div>

            </div>
        </div>

        <!-- Tombol -->
        <div class="flex justify-end gap-3 pt-5 border-t border-slate-200">

            <a
                href="<?= site_url('petugas/registrations'); ?>"
                class="px-5 py-2.5 bg-slate-100 hover:bg-slate-200
                       text-slate-700 text-sm font-semibold rounded-lg transition">
                Kembali
            </a>

            <button
                type="submit"
                class="px-5 py-2.5 bg-green-600 hover:bg-green-700
                       text-white text-sm font-semibold rounded-lg
                       shadow-sm transition">
                Simpan Pemeriksaan
            </button>

        </div>

    </form>

</div>