<?php

/**
 * @var object $patient
 * @var string $action
 */
?>

<div class="space-y-6">

    <!-- Header -->
    <div>
        <h2 class="text-2xl font-bold text-slate-800">
            Edit Data Pasien
        </h2>

        <p class="text-sm text-slate-500 mt-1">
            Perbarui informasi dan status pasien rumah sakit.
        </p>
    </div>

    <!-- Flash Message -->
    <?php if ($this->session->flashdata('error')): ?>
        <div class="p-4 bg-red-50 border border-red-200 text-red-700 rounded-lg">
            <?= html_escape($this->session->flashdata('error')); ?>
        </div>
    <?php endif; ?>

    <!-- Form -->
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">

        <?= form_open($action); ?>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

            <!-- Nomor Rekam Medis -->
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">
                    Nomor Rekam Medis
                </label>

                <input
                    type="text"
                    name="medical_record_number"
                    value="<?= html_escape(set_value('medical_record_number', $patient->medical_record_number)); ?>"
                    maxlength="20"
                    class="w-full px-4 py-2.5 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">

                <?= form_error('medical_record_number', '<p class="text-red-500 text-sm mt-1">', '</p>'); ?>
            </div>

            <!-- NIK -->
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">
                    NIK
                </label>

                <input
                    type="text"
                    name="nik"
                    value="<?= html_escape(set_value('nik', $patient->nik)); ?>"
                    maxlength="16"
                    class="w-full px-4 py-2.5 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">

                <?= form_error('nik', '<p class="text-red-500 text-sm mt-1">', '</p>'); ?>
            </div>

            <!-- Nama Pasien -->
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">
                    Nama Lengkap
                </label>

                <input
                    type="text"
                    name="name"
                    value="<?= html_escape(set_value('name', $patient->name)); ?>"
                    maxlength="150"
                    class="w-full px-4 py-2.5 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">

                <?= form_error('name', '<p class="text-red-500 text-sm mt-1">', '</p>'); ?>
            </div>

            <!-- Jenis Kelamin -->
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">
                    Jenis Kelamin
                </label>

                <select
                    name="gender"
                    class="w-full px-4 py-2.5 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">

                    <option value="">Pilih Jenis Kelamin</option>

                    <option value="L" <?= set_select('gender', 'L', $patient->gender === 'L'); ?>>
                        Laki-laki
                    </option>

                    <option value="P" <?= set_select('gender', 'P', $patient->gender === 'P'); ?>>
                        Perempuan
                    </option>

                </select>

                <?= form_error('gender', '<p class="text-red-500 text-sm mt-1">', '</p>'); ?>
            </div>

            <!-- Tanggal Lahir -->
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">
                    Tanggal Lahir
                </label>

                <input
                    type="date"
                    name="birth_date"
                    value="<?= html_escape(set_value('birth_date', $patient->birth_date)); ?>"
                    max="<?= date('Y-m-d'); ?>"
                    class="w-full px-4 py-2.5 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">

                <?= form_error('birth_date', '<p class="text-red-500 text-sm mt-1">', '</p>'); ?>
            </div>

            <!-- Nomor Telepon -->
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">
                    Nomor Telepon
                </label>

                <input
                    type="text"
                    name="phone"
                    value="<?= html_escape(set_value('phone', $patient->phone)); ?>"
                    maxlength="20"
                    class="w-full px-4 py-2.5 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <!-- Status Pasien -->
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">
                    Status Pasien
                </label>

                <select name="is_active"
                    class="w-full px-4 py-2.5 border border-slate-300 rounded-lg">

                    <option value="1"
                        <?= set_select(
                            'is_active',
                            '1',
                            (string) $patient->is_active === '1' ||
                                $patient->is_active === TRUE ||
                                $patient->is_active === 't'
                        ); ?>>
                        Aktif
                    </option>

                    <option value="0"
                        <?= set_select(
                            'is_active',
                            '0',
                            (string) $patient->is_active === '0' ||
                                $patient->is_active === FALSE ||
                                $patient->is_active === 'f'
                        ); ?>>
                        Tidak Aktif
                    </option>

                </select>

                <?= form_error('is_active', '<p class="text-red-500 text-sm mt-1">', '</p>'); ?>

                <p class="text-xs text-slate-500 mt-1">
                    Status menentukan apakah pasien masih aktif dalam pelayanan.
                </p>
            </div>

            <!-- Alamat -->
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-slate-700 mb-2">
                    Alamat
                </label>

                <textarea
                    name="address"
                    rows="4"
                    class="w-full px-4 py-2.5 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"><?= html_escape(set_value('address', $patient->address)); ?></textarea>
            </div>

        </div>

        <!-- Tombol -->
        <div class="flex items-center justify-end gap-3 mt-6 pt-5 border-t border-slate-200">

            <a href="<?= site_url('petugas/patients'); ?>"
                class="inline-flex items-center gap-2 px-5 py-2.5 border border-slate-300 text-slate-600 rounded-lg hover:bg-slate-50 transition">

                <i class="fa-solid fa-arrow-left"></i>
                Batal
            </a>

            <button
                type="submit"
                class="inline-flex items-center gap-2 px-5 py-2.5 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">

                <i class="fa-solid fa-floppy-disk"></i>
                Simpan Perubahan
            </button>

        </div>

        <?= form_close(); ?>

    </div>

</div>