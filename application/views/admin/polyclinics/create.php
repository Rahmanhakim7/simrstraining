<div class="mb-6">
    <h1 class="text-2xl font-bold text-slate-800">
        Tambah Poliklinik
    </h1>
    <p class="text-sm text-slate-500 mt-1">
        Tambahkan data poliklinik baru ke sistem SIMRS.
    </p>
</div>

<div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 max-w-3xl">

    <?php if ($this->session->flashdata('error')): ?>
        <div class="mb-5 p-4 rounded-lg bg-red-100 text-red-700 text-sm">
            <?= html_escape($this->session->flashdata('error')); ?>
        </div>
    <?php endif; ?>

    <?= validation_errors('<div class="mb-4 text-sm text-red-600">', '</div>'); ?>

    <form action="<?= site_url('admin/polyclinics/store'); ?>" method="POST">

        <!-- Nama Poliklinik -->
        <div class="mb-5">
            <label for="name" class="block text-sm font-medium text-slate-700 mb-2">
                Nama Poliklinik <span class="text-red-500">*</span>
            </label>

            <input
                type="text"
                id="name"
                name="name"
                value="<?= html_escape(set_value('name')); ?>"
                placeholder="Contoh: Poliklinik Umum"
                required
                maxlength="100"
                class="w-full px-4 py-3 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
        </div>

        <!-- Deskripsi -->
        <div class="mb-5">
            <label for="description" class="block text-sm font-medium text-slate-700 mb-2">
                Deskripsi
            </label>

            <textarea
                id="description"
                name="description"
                rows="4"
                placeholder="Masukkan deskripsi poliklinik..."
                class="w-full px-4 py-3 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"><?= html_escape(set_value('description')); ?></textarea>
        </div>

        <!-- Lokasi -->
        <div class="mb-6">
            <label for="location" class="block text-sm font-medium text-slate-700 mb-2">
                Lokasi
            </label>

            <input
                type="text"
                id="location"
                name="location"
                value="<?= html_escape(set_value('location')); ?>"
                placeholder="Contoh: Lantai 1, Gedung A"
                maxlength="150"
                class="w-full px-4 py-3 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
        </div>

        <!-- Tombol -->
        <div class="flex items-center justify-end gap-3 border-t border-slate-200 pt-5">

            <a href="<?= site_url('admin/polyclinics'); ?>"
                class="px-5 py-2.5 text-sm font-medium text-slate-600 bg-slate-100 hover:bg-slate-200 rounded-lg transition">
                Batal
            </a>

            <button
                type="submit"
                class="px-5 py-2.5 text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 rounded-lg transition">
                Simpan Poliklinik
            </button>

        </div>

    </form>

</div>