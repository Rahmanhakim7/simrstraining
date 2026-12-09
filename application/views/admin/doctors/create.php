<?php

/**
 * @var array $polyclinics
 */
?>

<div class="max-w-4xl mx-auto">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-slate-800">
            Tambah Dokter
        </h1>
        <p class="text-slate-500 mt-1">
            Tambahkan profil dokter sekaligus akun login.
        </p>
    </div>

    <?php if ($this->session->flashdata('error')): ?>
        <div class="mb-5 rounded-lg bg-red-100 px-4 py-3 text-red-700">
            <?= html_escape($this->session->flashdata('error')); ?>
        </div>
    <?php endif; ?>

    <?= validation_errors('<div class="mb-4 text-sm text-red-600">', '</div>'); ?>

    <form action="<?= site_url('admin/doctors/store'); ?>"
        method="POST"
        class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">

        <h2 class="text-lg font-semibold text-slate-800 mb-4">
            Informasi Profil Dokter
        </h2>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

            <div>
                <label class="block text-sm font-medium mb-2">
                    Nama Dokter
                </label>
                <input
                    type="text"
                    name="name"
                    value="<?= set_value('name'); ?>"
                    required
                    maxlength="150"
                    class="w-full rounded-lg border border-slate-300 px-4 py-2.5">
            </div>

            <div>
                <label class="block text-sm font-medium mb-2">
                    Nomor SIP
                </label>
                <input
                    type="text"
                    name="sip_number"
                    value="<?= set_value('sip_number'); ?>"
                    required
                    maxlength="50"
                    class="w-full rounded-lg border border-slate-300 px-4 py-2.5">
            </div>

            <div>
                <label class="block text-sm font-medium mb-2">
                    Poliklinik
                </label>
                <select
                    name="polyclinic_id"
                    required
                    class="w-full rounded-lg border border-slate-300 px-4 py-2.5">

                    <option value="">Pilih Poliklinik</option>

                    <?php foreach ($polyclinics as $polyclinic): ?>
                        <option
                            value="<?= $polyclinic['id']; ?>"
                            <?= set_select('polyclinic_id', $polyclinic['id']); ?>>

                            <?= html_escape($polyclinic['name']); ?>

                        </option>
                    <?php endforeach; ?>

                </select>
            </div>

            <div>
                <label class="block text-sm font-medium mb-2">
                    Jenis Kelamin
                </label>
                <select
                    name="gender"
                    required
                    class="w-full rounded-lg border border-slate-300 px-4 py-2.5">

                    <option value="">Pilih Jenis Kelamin</option>
                    <option value="L" <?= set_select('gender', 'L'); ?>>
                        Laki-laki
                    </option>
                    <option value="P" <?= set_select('gender', 'P'); ?>>
                        Perempuan
                    </option>

                </select>
            </div>

            <div>
                <label class="block text-sm font-medium mb-2">
                    Nomor Telepon
                </label>
                <input
                    type="text"
                    name="phone"
                    value="<?= set_value('phone'); ?>"
                    maxlength="20"
                    class="w-full rounded-lg border border-slate-300 px-4 py-2.5">
            </div>

            <div>
                <label class="block text-sm font-medium mb-2">
                    Status Dokter
                </label>
                <select
                    name="is_active"
                    required
                    class="w-full rounded-lg border border-slate-300 px-4 py-2.5">

                    <option value="1" <?= set_select('is_active', '1', TRUE); ?>>
                        Aktif
                    </option>
                    <option value="0" <?= set_select('is_active', '0'); ?>>
                        Tidak Aktif
                    </option>

                </select>
            </div>

            <div class="md:col-span-2">
                <label class="block text-sm font-medium mb-2">
                    Alamat
                </label>
                <textarea
                    name="address"
                    rows="3"
                    class="w-full rounded-lg border border-slate-300 px-4 py-2.5"><?= set_value('address'); ?></textarea>
            </div>

        </div>

        <div class="border-t border-slate-200 my-6"></div>

        <h2 class="text-lg font-semibold text-slate-800 mb-2">
            Akun Login Dokter
        </h2>

        <p class="text-sm text-slate-500 mb-4">
            Akun ini digunakan dokter untuk masuk ke aplikasi SIMRS.
        </p>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

            <div class="md:col-span-2">
                <label class="block text-sm font-medium mb-2">
                    Email Login
                </label>
                <input
                    type="email"
                    name="email"
                    value="<?= set_value('email'); ?>"
                    required
                    maxlength="150"
                    class="w-full rounded-lg border border-slate-300 px-4 py-2.5">
            </div>

            <div class="md:col-span-2">
                <label class="block text-sm font-medium mb-2">
                    Password Login
                </label>
                <input
                    type="password"
                    name="password"
                    required
                    minlength="8"
                    maxlength="255"
                    autocomplete="new-password"
                    class="w-full rounded-lg border border-slate-300 px-4 py-2.5">

                <p class="text-xs text-slate-500 mt-1">
                    Minimal 8 karakter.
                </p>
            </div>

        </div>

        <div class="flex justify-end gap-3 mt-8">

            <a href="<?= site_url('admin/doctors'); ?>"
                class="rounded-lg border border-slate-300 px-5 py-2.5 text-slate-700 hover:bg-slate-50">
                Batal
            </a>

            <button
                type="submit"
                class="rounded-lg bg-blue-600 px-5 py-2.5 text-white hover:bg-blue-700">
                Simpan Dokter
            </button>

        </div>

    </form>
</div>