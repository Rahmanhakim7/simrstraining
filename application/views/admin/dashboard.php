<?php

/**
 * @var int $total_doctors
 * @var int $total_polyclinics
 * @var int $total_petugas
 * @var int $active_doctors
 * @var int $inactive_doctors
 * @var int $active_petugas
 * @var int $inactive_petugas
 */
?>

<div class="space-y-8">

    <!-- Header -->
    <div>
        <h2 class="text-2xl font-bold text-slate-800">
            Dashboard Admin
        </h2>
        <p class="text-slate-500 mt-1">
            Selamat datang, Admin! Berikut ringkasan data SIMRS.
        </p>
    </div>

    <!-- Statistik Utama -->
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5">

        <!-- Total Dokter -->
        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-slate-500">Total Dokter</p>
                    <h3 class="text-3xl font-bold text-slate-800 mt-2">
                        <?= number_format($total_doctors); ?>
                    </h3>
                </div>
                <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center">
                    <i class="fa-solid fa-user-doctor text-xl"></i>
                </div>
            </div>
        </div>

        <!-- Total Poliklinik -->
        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-slate-500">Total Poliklinik</p>
                    <h3 class="text-3xl font-bold text-slate-800 mt-2">
                        <?= number_format($total_polyclinics); ?>
                    </h3>
                </div>
                <div class="w-12 h-12 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center">
                    <i class="fa-solid fa-hospital text-xl"></i>
                </div>
            </div>
        </div>

        <!-- Total Petugas -->
        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-slate-500">Total Petugas</p>
                    <h3 class="text-3xl font-bold text-slate-800 mt-2">
                        <?= number_format($total_petugas); ?>
                    </h3>
                </div>
                <div class="w-12 h-12 rounded-xl bg-teal-50 text-teal-600 flex items-center justify-center">
                    <i class="fa-solid fa-users text-xl"></i>
                </div>
            </div>
        </div>

        <!-- Dokter Aktif -->
        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-slate-500">Dokter Aktif</p>
                    <h3 class="text-3xl font-bold text-slate-800 mt-2">
                        <?= number_format($active_doctors); ?>
                    </h3>
                </div>
                <div class="w-12 h-12 rounded-xl bg-green-50 text-green-600 flex items-center justify-center">
                    <i class="fa-solid fa-user-check text-xl"></i>
                </div>
            </div>
        </div>

    </div>

    <!-- Ringkasan Status -->
    <div>
        <h3 class="text-lg font-bold text-slate-800 mb-4">
            Ringkasan Status
        </h3>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">

            <!-- Status Dokter -->
            <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm">

                <div class="flex items-center gap-3 mb-5">
                    <div class="w-10 h-10 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center">
                        <i class="fa-solid fa-user-doctor"></i>
                    </div>
                    <h4 class="font-semibold text-slate-800">
                        Status Dokter
                    </h4>
                </div>

                <div class="space-y-4">

                    <div class="flex items-center justify-between">
                        <span class="text-sm text-slate-500">
                            Dokter Aktif
                        </span>
                        <span class="font-semibold text-green-600">
                            <?= number_format($active_doctors); ?>
                        </span>
                    </div>

                    <div class="flex items-center justify-between">
                        <span class="text-sm text-slate-500">
                            Dokter Nonaktif
                        </span>
                        <span class="font-semibold text-red-600">
                            <?= number_format($inactive_doctors); ?>
                        </span>
                    </div>

                </div>
            </div>

            <!-- Status Petugas -->
            <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm">

                <div class="flex items-center gap-3 mb-5">
                    <div class="w-10 h-10 rounded-lg bg-teal-50 text-teal-600 flex items-center justify-center">
                        <i class="fa-solid fa-users"></i>
                    </div>
                    <h4 class="font-semibold text-slate-800">
                        Status Petugas
                    </h4>
                </div>

                <div class="space-y-4">

                    <div class="flex items-center justify-between">
                        <span class="text-sm text-slate-500">
                            Petugas Aktif
                        </span>
                        <span class="font-semibold text-green-600">
                            <?= number_format($active_petugas); ?>
                        </span>
                    </div>

                    <div class="flex items-center justify-between">
                        <span class="text-sm text-slate-500">
                            Petugas Nonaktif
                        </span>
                        <span class="font-semibold text-red-600">
                            <?= number_format($inactive_petugas); ?>
                        </span>
                    </div>

                </div>
            </div>

        </div>
    </div>

    <!-- Akses Cepat -->
    <div>
        <h3 class="text-lg font-bold text-slate-800 mb-4">
            Akses Cepat
        </h3>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">

            <a href="<?= site_url('admin/doctors'); ?>"
                class="bg-white border border-slate-200 rounded-xl p-5 hover:border-blue-400 hover:shadow-sm transition cursor-pointer">
                <i class="fa-solid fa-user-doctor text-2xl text-blue-600"></i>
                <h4 class="font-semibold text-slate-800 mt-3">
                    Data Dokter
                </h4>
                <p class="text-sm text-slate-500 mt-1">
                    Kelola profil dokter dan akun dokter.
                </p>
            </a>

            <a href="<?= site_url('admin/polyclinics'); ?>"
                class="bg-white border border-slate-200 rounded-xl p-5 hover:border-purple-400 hover:shadow-sm transition cursor-pointer">
                <i class="fa-solid fa-hospital text-2xl text-purple-600"></i>
                <h4 class="font-semibold text-slate-800 mt-3">
                    Data Poliklinik
                </h4>
                <p class="text-sm text-slate-500 mt-1">
                    Kelola data poliklinik rumah sakit.
                </p>
            </a>

            <a href="<?= site_url('admin/users'); ?>"
                class="bg-white border border-slate-200 rounded-xl p-5 hover:border-teal-400 hover:shadow-sm transition cursor-pointer">
                <i class="fa-solid fa-users text-2xl text-teal-600"></i>
                <h4 class="font-semibold text-slate-800 mt-3">
                    Data Pengguna
                </h4>
                <p class="text-sm text-slate-500 mt-1">
                    Kelola akun Petugas dan Dokter.
                </p>
            </a>

        </div>
    </div>

</div>