<?php

/**
 * @var object $examination
 */
?>

<div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">

    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <h2 class="text-xl font-bold text-slate-800">
                Detail Pemeriksaan Awal
            </h2>
            <p class="text-sm text-slate-500 mt-1">
                Informasi pendaftaran dan hasil pemeriksaan pasien.
            </p>
        </div>

        <a href="<?= site_url('petugas/examinations'); ?>"
            class="inline-flex items-center justify-center gap-2 px-4 py-2
                  bg-slate-100 hover:bg-slate-200 text-slate-700
                  rounded-lg text-sm font-semibold transition">
            Kembali
        </a>
    </div>

    <!-- Informasi Pendaftaran -->
    <div class="mb-6">
        <h3 class="text-base font-bold text-slate-800 mb-4">
            Informasi Pendaftaran
        </h3>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

            <div>
                <p class="text-xs text-slate-500 mb-1">Nomor Pendaftaran</p>
                <p class="font-semibold text-slate-800">
                    <?= html_escape($examination->registration_number); ?>
                </p>
            </div>

            <div>
                <p class="text-xs text-slate-500 mb-1">Tanggal Kunjungan</p>
                <p class="font-semibold text-slate-800">
                    <?= date('d-m-Y', strtotime($examination->visit_date)); ?>
                </p>
            </div>

            <div>
                <p class="text-xs text-slate-500 mb-1">Poliklinik</p>
                <p class="font-semibold text-slate-800">
                    <?= html_escape($examination->polyclinic_name); ?>
                </p>
            </div>

            <div>
                <p class="text-xs text-slate-500 mb-1">Dokter</p>
                <p class="font-semibold text-slate-800">
                    <?= html_escape($examination->doctor_name); ?>
                </p>
            </div>

            <div>
                <p class="text-xs text-slate-500 mb-1">Jenis Pembayaran</p>
                <p class="font-semibold text-slate-800">
                    <?= html_escape($examination->payment_type); ?>
                </p>
            </div>

            <div>
                <p class="text-xs text-slate-500 mb-1">Status Pendaftaran</p>
                <span class="inline-flex px-3 py-1 rounded-full text-xs font-semibold
                    <?= $examination->registration_status === 'DIPERIKSA'
                        ? 'bg-blue-50 text-blue-700'
                        : 'bg-slate-100 text-slate-700'; ?>">
                    <?= html_escape($examination->registration_status); ?>
                </span>
            </div>

        </div>
    </div>

    <hr class="border-slate-200 my-6">

    <!-- Identitas Pasien -->
    <div class="mb-6">
        <h3 class="text-base font-bold text-slate-800 mb-4">
            Identitas Pasien
        </h3>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

            <div>
                <p class="text-xs text-slate-500 mb-1">Nama Pasien</p>
                <p class="font-semibold text-slate-800">
                    <?= html_escape($examination->patient_name); ?>
                </p>
            </div>

            <div>
                <p class="text-xs text-slate-500 mb-1">Nomor Rekam Medis</p>
                <p class="font-semibold text-slate-800">
                    <?= html_escape($examination->medical_record_number); ?>
                </p>
            </div>

            <div>
                <p class="text-xs text-slate-500 mb-1">NIK</p>
                <p class="font-semibold text-slate-800">
                    <?= html_escape($examination->nik); ?>
                </p>
            </div>

            <div>
                <p class="text-xs text-slate-500 mb-1">Jenis Kelamin</p>
                <p class="font-semibold text-slate-800">
                    <?= $examination->gender === 'L' ? 'Laki-laki' : 'Perempuan'; ?>
                </p>
            </div>

            <div>
                <p class="text-xs text-slate-500 mb-1">Tanggal Lahir</p>
                <p class="font-semibold text-slate-800">
                    <?= date('d-m-Y', strtotime($examination->birth_date)); ?>
                </p>
            </div>

            <div>
                <p class="text-xs text-slate-500 mb-1">Nomor Telepon</p>
                <p class="font-semibold text-slate-800">
                    <?= html_escape($examination->phone ?? '-'); ?>
                </p>
            </div>

            <div class="md:col-span-2">
                <p class="text-xs text-slate-500 mb-1">Alamat</p>
                <p class="font-semibold text-slate-800">
                    <?= html_escape($examination->address ?? '-'); ?>
                </p>
            </div>

        </div>
    </div>

    <hr class="border-slate-200 my-6">

    <!-- Hasil Pemeriksaan -->
    <div>
        <h3 class="text-base font-bold text-slate-800 mb-4">
            Hasil Pemeriksaan Awal
        </h3>

        <div class="mb-5">
            <p class="text-xs text-slate-500 mb-1">Keluhan Pasien</p>
            <div class="p-4 bg-slate-50 border border-slate-200 rounded-lg">
                <p class="text-sm text-slate-700 whitespace-pre-line">
                    <?= html_escape($examination->complaint); ?>
                </p>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">

            <div class="p-4 bg-blue-50 rounded-lg">
                <p class="text-xs text-slate-500 mb-2">Tekanan Darah</p>
                <p class="text-lg font-bold text-slate-800">
                    <?= html_escape($examination->systolic); ?> /
                    <?= html_escape($examination->diastolic); ?>
                    <span class="text-xs font-medium">mmHg</span>
                </p>
            </div>

            <div class="p-4 bg-blue-50 rounded-lg">
                <p class="text-xs text-slate-500 mb-2">Denyut Nadi</p>
                <p class="text-lg font-bold text-slate-800">
                    <?= html_escape($examination->pulse); ?>
                    <span class="text-xs font-medium">bpm</span>
                </p>
            </div>

            <div class="p-4 bg-blue-50 rounded-lg">
                <p class="text-xs text-slate-500 mb-2">Suhu Tubuh</p>
                <p class="text-lg font-bold text-slate-800">
                    <?= html_escape($examination->temperature); ?>
                    <span class="text-xs font-medium">°C</span>
                </p>
            </div>

            <div class="p-4 bg-blue-50 rounded-lg">
                <p class="text-xs text-slate-500 mb-2">Frekuensi Pernapasan</p>
                <p class="text-lg font-bold text-slate-800">
                    <?= html_escape($examination->respiratory_rate); ?>
                    <span class="text-xs font-medium">x/menit</span>
                </p>
            </div>

            <div class="p-4 bg-blue-50 rounded-lg">
                <p class="text-xs text-slate-500 mb-2">Berat Badan</p>
                <p class="text-lg font-bold text-slate-800">
                    <?= html_escape($examination->weight); ?>
                    <span class="text-xs font-medium">kg</span>
                </p>
            </div>

            <div class="p-4 bg-blue-50 rounded-lg">
                <p class="text-xs text-slate-500 mb-2">Tinggi Badan</p>
                <p class="text-lg font-bold text-slate-800">
                    <?= html_escape($examination->height); ?>
                    <span class="text-xs font-medium">cm</span>
                </p>
            </div>

        </div>
    </div>

    <hr class="border-slate-200 my-6">

    <!-- Petugas -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

        <div>
            <p class="text-xs text-slate-500 mb-1">Petugas Pemeriksa</p>
            <p class="font-semibold text-slate-800">
                <?= html_escape($examination->examiner_name); ?>
            </p>
        </div>

        <div>
            <p class="text-xs text-slate-500 mb-1">Waktu Pemeriksaan</p>
            <p class="font-semibold text-slate-800">
                <?= date('d-m-Y H:i:s', strtotime($examination->examined_at)); ?>
            </p>
        </div>

    </div>

</div>