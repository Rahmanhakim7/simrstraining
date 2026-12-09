<?php

/**
 * @var array $users
 */
?>

<div class="space-y-6">

    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-2xl font-bold text-slate-800">
                Data Pengguna
            </h2>
            <p class="text-sm text-slate-500 mt-1">
                Kelola akun Petugas dan Dokter SIMRS.
            </p>
        </div>

        <a href="<?= site_url('admin/users/create'); ?>"
            class="inline-flex items-center gap-2 px-4 py-2.5 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition cursor-pointer">
            <i class="fa-solid fa-plus"></i>
            Tambah Petugas
        </a>
    </div>

    <!-- Tabel Pengguna -->
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">

                <thead class="bg-slate-50 text-slate-600 uppercase text-xs">
                    <tr>
                        <th class="px-5 py-4">No</th>
                        <th class="px-5 py-4">Nama</th>
                        <th class="px-5 py-4">Email</th>
                        <th class="px-5 py-4">Role</th>
                        <th class="px-5 py-4">Status</th>
                        <th class="px-5 py-4 text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100 text-slate-700">

                    <?php if (!empty($users)): ?>

                        <?php $no = 1; ?>
                        <?php foreach ($users as $user): ?>

                            <?php
                            $is_active = in_array(
                                strtolower((string) $user['status']),
                                ['1', 't', 'true', 'yes', 'on'],
                                TRUE
                            );
                            ?>

                            <tr class="hover:bg-slate-50 transition">

                                <td class="px-5 py-4">
                                    <?= $no++; ?>
                                </td>

                                <td class="px-5 py-4 font-medium text-slate-800">
                                    <?= html_escape($user['name']); ?>
                                </td>

                                <td class="px-5 py-4">
                                    <?= html_escape($user['email']); ?>
                                </td>

                                <td class="px-5 py-4">
                                    <?php if ($user['role'] === 'petugas'): ?>
                                        <span class="px-3 py-1 rounded-full text-xs font-medium bg-blue-50 text-blue-600">
                                            Petugas
                                        </span>
                                    <?php else: ?>
                                        <span class="px-3 py-1 rounded-full text-xs font-medium bg-purple-50 text-purple-600">
                                            Dokter
                                        </span>
                                    <?php endif; ?>
                                </td>

                                <td class="px-5 py-4">
                                    <?php if ($is_active): ?>
                                        <span class="px-3 py-1 rounded-full text-xs font-medium bg-green-50 text-green-600">
                                            Aktif
                                        </span>
                                    <?php else: ?>
                                        <span class="px-3 py-1 rounded-full text-xs font-medium bg-red-50 text-red-600">
                                            Nonaktif
                                        </span>
                                    <?php endif; ?>
                                </td>

                                <td class="px-5 py-4">
                                    <div class="flex items-center justify-center">

                                        <a href="<?= site_url('admin/users/edit/' . $user['id']); ?>"
                                            class="inline-flex items-center gap-1.5 px-3 py-2 rounded-lg bg-yellow-50 text-yellow-600 hover:bg-yellow-100 transition font-medium text-sm cursor-pointer">
                                            <i class="fa-solid fa-pen-to-square"></i>
                                            Edit
                                        </a>

                                    </div>
                                </td>

                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="6" class="px-5 py-10 text-center text-slate-400">
                                Belum ada data pengguna.
                            </td>
                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>
        </div>

    </div>

</div>