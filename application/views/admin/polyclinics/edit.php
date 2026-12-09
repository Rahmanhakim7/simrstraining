<?php

/**
 * @var array $polyclinic
 */
?>

<div class="mb-6">
    <h1 class="text-2xl font-bold text-slate-800">
        Edit Poliklinik
    </h1>
    <p class="text-sm text-slate-500 mt-1">
        Perbarui informasi poliklinik.
    </p>
</div>

<div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 max-w-2xl">

    <?php if ($this->session->flashdata('error')): ?>
        <div class="mb-4 p-3 rounded-lg bg-red-100 text-red-700 text-sm">
            <?= html_escape($this->session->flashdata('error')); ?>
        </div>
    <?php endif; ?>

    <?= validation_errors(
        '<div class="mb-4 p-3 rounded-lg bg-red-100 text-red-700 text-sm">',
        '</div>'
    ); ?>

    <form
        action="<?= site_url('admin/polyclinics/update/' . $polyclinic['id']); ?>"
        method="POST"
        class="space-y-5">

        <div>
            <label class="block text-sm font-medium text-slate-700 mb-2">
                Nama Poliklinik
            </label>

            <input
                type="text"
                name="name"
                value="<?= html_escape(set_value('name', $polyclinic['name'])); ?>"
                maxlength="100"
                required
                class="w-full px-4 py-3 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                placeholder="Contoh: Poliklinik Umum">
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-700 mb-2">
                Deskripsi
            </label>

            <textarea
                name="description"
                rows="4"
                class="w-full px-4 py-3 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                placeholder="Deskripsi poliklinik..."><?= html_escape(set_value('description', $polyclinic['description'])); ?></textarea>
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-700 mb-2">
                Lokasi
            </label>

            <input
                type="text"
                name="location"
                value="<?= html_escape(set_value('location', $polyclinic['location'])); ?>"
                maxlength="150"
                class="w-full px-4 py-3 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                placeholder="Contoh: Gedung A Lantai 1">
        </div>

        <div class="flex items-center gap-3 pt-3">
            <button
                type="submit"
                class="px-5 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                Simpan Perubahan
            </button>

            <a
                href="<?= site_url('admin/polyclinics'); ?>"
                class="px-5 py-3 bg-slate-200 text-slate-700 rounded-lg hover:bg-slate-300 transition">
                Batal
            </a>
        </div>

    </form>
</div>