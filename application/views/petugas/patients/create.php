<?php

/**
 * @var string $action
 * @var object|null $patient
 */
?>

<div class="mb-6">
    <h2 class="text-xl font-semibold text-gray-800">
        Tambah Pasien
    </h2>
    <p class="text-sm text-gray-500 mt-1">
        Masukkan informasi pasien baru ke dalam sistem.
    </p>
</div>

<div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">

    <?php echo form_open($action); ?>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

        <!-- Nomor Rekam Medis -->
        <div>
            <label for="medical_record_number"
                class="block text-sm font-medium text-gray-700 mb-2">
                Nomor Rekam Medis <span class="text-red-500">*</span>
            </label>

            <input
                type="text"
                name="medical_record_number"
                id="medical_record_number"
                maxlength="20"
                value="<?php echo set_value('medical_record_number'); ?>"
                placeholder="Contoh: RM001"
                class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-blue-500 focus:outline-none">

            <?php echo form_error(
                'medical_record_number',
                '<small class="text-red-500 mt-1 block">',
                '</small>'
            ); ?>
        </div>

        <!-- NIK -->
        <div>
            <label for="nik"
                class="block text-sm font-medium text-gray-700 mb-2">
                NIK <span class="text-red-500">*</span>
            </label>

            <input
                type="text"
                name="nik"
                id="nik"
                maxlength="16"
                inputmode="numeric"
                value="<?php echo set_value('nik'); ?>"
                placeholder="Masukkan 16 digit NIK"
                class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-blue-500 focus:outline-none">

            <?php echo form_error(
                'nik',
                '<small class="text-red-500 mt-1 block">',
                '</small>'
            ); ?>
        </div>

        <!-- Nama Pasien -->
        <div>
            <label for="name"
                class="block text-sm font-medium text-gray-700 mb-2">
                Nama Lengkap <span class="text-red-500">*</span>
            </label>

            <input
                type="text"
                name="name"
                id="name"
                maxlength="150"
                value="<?php echo set_value('name'); ?>"
                placeholder="Masukkan nama lengkap"
                class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-blue-500 focus:outline-none">

            <?php echo form_error(
                'name',
                '<small class="text-red-500 mt-1 block">',
                '</small>'
            ); ?>
        </div>

        <!-- Jenis Kelamin -->
        <div>
            <label for="gender"
                class="block text-sm font-medium text-gray-700 mb-2">
                Jenis Kelamin <span class="text-red-500">*</span>
            </label>

            <select
                name="gender"
                id="gender"
                class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                <option value="">Pilih jenis kelamin</option>
                <option value="L" <?php echo set_select('gender', 'L'); ?>>
                    Laki-laki
                </option>
                <option value="P" <?php echo set_select('gender', 'P'); ?>>
                    Perempuan
                </option>
            </select>

            <?php echo form_error(
                'gender',
                '<small class="text-red-500 mt-1 block">',
                '</small>'
            ); ?>
        </div>

        <!-- Tanggal Lahir -->
        <div>
            <label for="birth_date"
                class="block text-sm font-medium text-gray-700 mb-2">
                Tanggal Lahir <span class="text-red-500">*</span>
            </label>

            <input
                type="date"
                name="birth_date"
                id="birth_date"
                max="<?php echo date('Y-m-d'); ?>"
                value="<?php echo set_value('birth_date'); ?>"
                class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-blue-500 focus:outline-none">

            <?php echo form_error(
                'birth_date',
                '<small class="text-red-500 mt-1 block">',
                '</small>'
            ); ?>
        </div>

        <!-- Nomor Telepon -->
        <div>
            <label for="phone"
                class="block text-sm font-medium text-gray-700 mb-2">
                Nomor Telepon
            </label>

            <input
                type="text"
                name="phone"
                id="phone"
                maxlength="20"
                value="<?php echo set_value('phone'); ?>"
                placeholder="Masukkan nomor telepon"
                class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-blue-500 focus:outline-none">
        </div>

        <!-- Alamat -->
        <div class="md:col-span-2">
            <label for="address"
                class="block text-sm font-medium text-gray-700 mb-2">
                Alamat
            </label>

            <textarea
                name="address"
                id="address"
                rows="3"
                placeholder="Masukkan alamat lengkap pasien"
                class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-blue-500 focus:outline-none"><?php echo set_value('address'); ?></textarea>
        </div>

    </div>

    <!-- Tombol -->
    <div class="flex justify-end gap-3 mt-7 pt-5 border-t border-gray-200">

        <a href="<?php echo site_url('petugas/patients'); ?>"
            class="px-5 py-2.5 rounded-lg border border-gray-300 text-gray-700 hover:bg-gray-50 transition">
            Batal
        </a>

        <button
            type="submit"
            class="px-5 py-2.5 rounded-lg bg-blue-600 text-white hover:bg-blue-700 transition">
            Simpan Pasien
        </button>

    </div>

    <?php echo form_close(); ?>

</div>