<?php

/**
 * @var array $doctors
 */
?>

<div class="mb-6 flex items-center justify-between">
    <div>
        <h1 class="text-2xl font-bold text-slate-800">
            Data Dokter
        </h1>
        <p class="text-sm text-slate-500 mt-1">
            Kelola data dokter rumah sakit.
        </p>
    </div>

    <a
        href="<?= site_url('admin/doctors/create'); ?>"
        class="px-5 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
        + Tambah Dokter
    </a>
</div>

<?php if ($this->session->flashdata('success')): ?>
    <div class="mb-4 p-4 rounded-lg bg-green-100 text-green-700">
        <?= html_escape($this->session->flashdata('success')); ?>
    </div>
<?php endif; ?>

<?php if ($this->session->flashdata('error')): ?>
    <div class="mb-4 p-4 rounded-lg bg-red-100 text-red-700">
        <?= html_escape($this->session->flashdata('error')); ?>
    </div>
<?php endif; ?>

<div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">

    <div class="p-5 border-b border-slate-200">
        <h2 class="font-semibold text-slate-800">
            Daftar Dokter
        </h2>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 text-slate-600">
                <tr>
                    <th class="px-5 py-4">No</th>
                    <th class="px-5 py-4">Nama Dokter</th>
                    <th class="px-5 py-4">Nomor SIP</th>
                    <th class="px-5 py-4">Poliklinik</th>
                    <th class="px-5 py-4">Jenis Kelamin</th>
                    <th class="px-5 py-4">Telepon</th>
                    <th class="px-5 py-4">Status</th>
                    <th class="px-5 py-4">Aksi</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-slate-100">

                <?php if (!empty($doctors)): ?>

                    <?php $no = 1; ?>

                    <?php foreach ($doctors as $doctor): ?>
                        <tr class="hover:bg-slate-50">

                            <td class="px-5 py-4">
                                <?= $no++; ?>
                            </td>

                            <td class="px-5 py-4 font-medium text-slate-800">
                                <?= html_escape($doctor['name']); ?>
                            </td>

                            <td class="px-5 py-4">
                                <?= html_escape($doctor['sip_number']); ?>
                            </td>

                            <td class="px-5 py-4">
                                <?= html_escape($doctor['polyclinic_name']); ?>
                            </td>

                            <td class="px-5 py-4">
                                <?= $doctor['gender'] === 'L' ? 'Laki-laki' : 'Perempuan'; ?>
                            </td>

                            <td class="px-5 py-4">
                                <?= html_escape($doctor['phone'] ?? '-'); ?>
                            </td>

                            <td class="px-5 py-4">
                                <?php if (in_array(strtolower((string) $doctor['is_active']), ['1', 't', 'true', 'yes', 'on'], TRUE)): ?>
                                    <span class="px-3 py-1 rounded-full bg-green-100 text-green-700 text-xs font-medium">
                                        Aktif
                                    </span>
                                <?php else: ?>
                                    <span class="px-3 py-1 rounded-full bg-red-100 text-red-700 text-xs font-medium">
                                        Tidak Aktif
                                    </span>
                                <?php endif; ?>
                            </td>

                            <td class="px-5 py-4">
                                <div class="flex items-center gap-2">

                                    <a
                                        href="<?= site_url('admin/doctors/edit/' . $doctor['id']); ?>"
                                        class="inline-flex items-center gap-1.5 px-3 py-2 rounded-lg bg-yellow-50 text-yellow-600 hover:bg-yellow-100 transition font-medium text-sm">

                                        <i class="fa-solid fa-pen-to-square"></i>
                                        Edit
                                    </a>

                                    <form
                                        action="<?= site_url('admin/doctors/delete/' . $doctor['id']); ?>"
                                        method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus dokter ini?');">

                                        <button
                                            type="submit"
                                            class="inline-flex items-center gap-1.5 px-3 py-2 rounded-lg bg-red-50 text-red-600 hover:bg-red-100 transition font-medium text-sm cursor-pointer">

                                            <i class="fa-solid fa-trash"></i>
                                            Hapus
                                        </button>

                                    </form>

                                </div>
                            </td>

                        </tr>
                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="8" class="px-5 py-10 text-center text-slate-500">
                            Belum ada data dokter.
                        </td>
                    </tr>

                <?php endif; ?>

            </tbody>
        </table>
    </div>

    <div class="p-5 border-t border-slate-200 text-sm text-slate-500">
        Total dokter: <?= count($doctors); ?>
    </div>

</div>