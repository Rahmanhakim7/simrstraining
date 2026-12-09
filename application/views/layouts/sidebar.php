<?php
$role = $this->session->userdata('role');
?>
<aside class="w-64 shrink-0 min-h-screen bg-slate-900 text-white flex flex-col">
    <div class="h-16 flex items-center px-6 border-b border-slate-700">
        <h1 class="text-xl font-bold tracking-wide">
            SIMRS
        </h1>
    </div>
    <nav class="flex-1 p-4 space-y-2">
        <a href="<?= site_url($role . '/dashboard'); ?>"
            class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-slate-700 transition">
            <span>Dashboard</span>
        </a>
        <?php if ($role === 'admin'): ?>

            <p class="text-xs text-slate-400 uppercase mt-6 mb-2 px-4">
                Master Data
            </p>

            <a href="<?= site_url('admin/doctors'); ?>"
                class="block px-4 py-3 rounded-lg hover:bg-slate-700 transition">
                Data Dokter
            </a>

            <a href="<?= site_url('admin/polyclinics'); ?>"
                class="block px-4 py-3 rounded-lg hover:bg-slate-700 transition">
                Data Poliklinik
            </a>

            <p class="text-xs text-slate-400 uppercase mt-6 mb-2 px-4">
                Manajemen
            </p>

            <a href="<?= site_url('admin/users'); ?>"
                class="block px-4 py-3 rounded-lg hover:bg-slate-700 transition">
                Data Pengguna
            </a>
        <?php elseif ($role === 'petugas'): ?>

            <p class="text-xs text-slate-400 uppercase mt-6 mb-2 px-4">
                Pelayanan
            </p>

            <a href="<?= site_url('petugas/patients'); ?>"
                class="block px-4 py-3 rounded-lg hover:bg-slate-700 transition">
                Data Pasien
            </a>

            <a href="<?= site_url('petugas/registrations'); ?>"
                class="block px-4 py-3 rounded-lg hover:bg-slate-700 transition">
                Pendaftaran Rawat Jalan
            </a>

            <a href="<?= site_url('petugas/examinations'); ?>"
                class="block px-4 py-3 rounded-lg hover:bg-slate-700 transition">
                Pemeriksaan Awal
            </a>


        <?php elseif ($role === 'dokter'): ?>

            <p class="text-xs text-slate-400 uppercase mt-6 mb-2 px-4">
                Pelayanan Medis
            </p>

            <a href="<?= site_url('dokter/registrations'); ?>"
                class="block px-4 py-3 rounded-lg hover:bg-slate-700 transition">
                Pasien Rawat Jalan
            </a>

            <a href="<?= site_url('dokter/examinations'); ?>"
                class="block px-4 py-3 rounded-lg hover:bg-slate-700 transition">
                Riwayat Pemeriksaan
            </a>

        <?php endif; ?>
    </nav>
    <div class="p-4 border-t border-slate-700">
        <p class="text-xs text-slate-400">
            Sistem Informasi Rumah Sakit
        </p>
    </div>

</aside>