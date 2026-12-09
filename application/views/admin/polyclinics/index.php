<?php

/**
 * @var array $polyclinics
 */
?>

<div class="mb-6 flex items-center justify-between">
    <div>
        <h1 class="text-2xl font-bold text-slate-800">
            Data Poliklinik
        </h1>
        <p class="text-sm text-slate-500 mt-1">
            Kelola data poliklinik rumah sakit.
        </p>
    </div>

    <a href="<?= site_url('admin/polyclinics/create'); ?>"
        class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg transition">
        + Tambah Poliklinik
    </a>
</div>

<?php if ($this->session->flashdata('success')): ?>
    <div class="mb-4 p-4 rounded-lg bg-green-100 text-green-700 text-sm">
        <?= html_escape($this->session->flashdata('success')); ?>
    </div>
<?php endif; ?>

<?php if ($this->session->flashdata('error')): ?>
    <div class="mb-4 p-4 rounded-lg bg-red-100 text-red-700 text-sm">
        <?= html_escape($this->session->flashdata('error')); ?>
    </div>
<?php endif; ?>

<div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">

    <div class="p-5 border-b border-slate-200">
        <h2 class="font-semibold text-slate-800">
            Daftar Poliklinik
        </h2>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 text-slate-600">
                <tr>
                    <th class="px-6 py-4 font-semibold">No</th>
                    <th class="px-6 py-4 font-semibold">Nama Poliklinik</th>
                    <th class="px-6 py-4 font-semibold">Deskripsi</th>
                    <th class="px-6 py-4 font-semibold">Lokasi</th>
                    <th class="px-6 py-4 font-semibold text-center">Aksi</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-slate-100">

                <?php if (!empty($polyclinics)): ?>

                    <?php $no = 1; ?>

                    <?php foreach ($polyclinics as $polyclinic): ?>
                        <tr class="hover:bg-slate-50">

                            <td class="px-6 py-4">
                                <?= $no++; ?>
                            </td>

                            <td class="px-6 py-4 font-medium text-slate-800">
                                <?= html_escape($polyclinic['name']); ?>
                            </td>

                            <td class="px-6 py-4 text-slate-600">
                                <?= html_escape($polyclinic['description'] ?? '-'); ?>
                            </td>

                            <td class="px-6 py-4 text-slate-600">
                                <?= html_escape($polyclinic['location'] ?? '-'); ?>
                            </td>

                            <td class="px-6 py-4">
                                <div class="flex items-center justify-center gap-2">

                                    <a href="<?= site_url('admin/polyclinics/edit/' . $polyclinic['id']); ?>"
                                        class="px-3 py-2 bg-amber-100 text-amber-700 rounded-lg hover:bg-amber-200 transition">
                                        Edit
                                    </a>

                                    <form action="<?= site_url('admin/polyclinics/delete/' . $polyclinic['id']); ?>"
                                        method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus poliklinik ini?')">

                                        <button type="submit"
                                            class="cursor-pointer px-3 py-2 bg-red-100 text-red-700 rounded-lg hover:bg-red-200 transition">
                                            Hapus
                                        </button>

                                    </form>

                                </div>
                            </td>

                        </tr>
                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="5" class="px-6 py-10 text-center text-slate-500">
                            Belum ada data poliklinik.
                        </td>
                    </tr>

                <?php endif; ?>

            </tbody>
        </table>
    </div>

    <div class="px-6 py-4 border-t border-slate-200 text-sm text-slate-500">
        Total poliklinik: <?= count($polyclinics); ?>
    </div>

</div>