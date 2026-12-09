<?php

/**
 * @var object $registration
 */
?>

<div class="space-y-6">

    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-2xl font-bold text-slate-800">
                Detail Pendaftaran
            </h2>

            <p class="text-sm text-slate-500 mt-1">
                Informasi lengkap pendaftaran kunjungan rawat jalan.
            </p>
        </div>

        <a href="<?= site_url('petugas/registrations'); ?>"
            class="inline-flex items-center justify-center gap-2 px-5 py-2.5
           bg-slate-900 hover:bg-black
           text-white text-sm font-semibold
           rounded-lg shadow-md hover:shadow-lg
           transition-all duration-200
           hover:-translate-y-0.5 active:translate-y-0">

            <span>&larr;</span>
            Kembali
        </a>
    </div>

    <!-- Informasi Pendaftaran -->
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6">

        <h3 class="font-semibold text-slate-800 mb-5">
            Informasi Pendaftaran
        </h3>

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

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

            <div>
                <p class="text-sm text-slate-500">Nomor Pendaftaran</p>
                <p class="font-medium text-slate-800 mt-1">
                    <?= html_escape($registration->registration_number); ?>
                </p>
            </div>

            <div>
                <p class="text-sm text-slate-500">Tanggal Kunjungan</p>
                <p class="font-medium text-slate-800 mt-1">
                    <?= date('d-m-Y', strtotime($registration->visit_date)); ?>
                </p>
            </div>

            <div>
                <p class="text-sm text-slate-500">Jenis Pembayaran</p>
                <p class="font-medium text-slate-800 mt-1">
                    <?= html_escape($registration->payment_type); ?>
                </p>
            </div>

            <div>
                <p class="text-sm text-slate-500">Status Pendaftaran</p>
                <span class="inline-flex px-2.5 py-1 mt-1 rounded-full
                             text-xs font-medium <?= $class; ?>">
                    <?= html_escape($registration->status); ?>
                </span>
            </div>

            <div class="md:col-span-2">
                <p class="text-sm text-slate-500">Keluhan Utama</p>
                <p class="font-medium text-slate-800 mt-1">
                    <?= nl2br(html_escape($registration->chief_complaint)); ?>
                </p>
            </div>

        </div>
    </div>

    <!-- Informasi Pasien -->
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6">

        <h3 class="font-semibold text-slate-800 mb-5">
            Informasi Pasien
        </h3>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

            <div>
                <p class="text-sm text-slate-500">Nomor Rekam Medis</p>
                <p class="font-medium text-slate-800 mt-1">
                    <?= html_escape($registration->medical_record_number); ?>
                </p>
            </div>

            <div>
                <p class="text-sm text-slate-500">NIK</p>
                <p class="font-medium text-slate-800 mt-1">
                    <?= html_escape($registration->nik); ?>
                </p>
            </div>

            <div>
                <p class="text-sm text-slate-500">Nama Pasien</p>
                <p class="font-medium text-slate-800 mt-1">
                    <?= html_escape($registration->patient_name); ?>
                </p>
            </div>

            <div>
                <p class="text-sm text-slate-500">Jenis Kelamin</p>
                <p class="font-medium text-slate-800 mt-1">
                    <?= $registration->gender === 'L' ? 'Laki-laki' : 'Perempuan'; ?>
                </p>
            </div>

            <div>
                <p class="text-sm text-slate-500">Tanggal Lahir</p>
                <p class="font-medium text-slate-800 mt-1">
                    <?= date('d-m-Y', strtotime($registration->birth_date)); ?>
                </p>
            </div>

            <div>
                <p class="text-sm text-slate-500">Nomor Telepon</p>
                <p class="font-medium text-slate-800 mt-1">
                    <?= html_escape($registration->phone ?? '-'); ?>
                </p>
            </div>

            <div class="md:col-span-2">
                <p class="text-sm text-slate-500">Alamat</p>
                <p class="font-medium text-slate-800 mt-1">
                    <?= html_escape($registration->address ?? '-'); ?>
                </p>
            </div>

        </div>
    </div>

    <!-- Informasi Pelayanan -->
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6">

        <h3 class="font-semibold text-slate-800 mb-5">
            Informasi Pelayanan
        </h3>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

            <div>
                <p class="text-sm text-slate-500">Poliklinik</p>
                <p class="font-medium text-slate-800 mt-1">
                    <?= html_escape($registration->polyclinic_name); ?>
                </p>
            </div>

            <div>
                <p class="text-sm text-slate-500">Dokter</p>
                <p class="font-medium text-slate-800 mt-1">
                    <?= html_escape($registration->doctor_name); ?>
                </p>
            </div>

        </div>
    </div>

</div>