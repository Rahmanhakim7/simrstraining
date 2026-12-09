<?php

/**
 * @var array $registrations
 * @var string|null $keyword
 */
?>

<div class="space-y-6">

    <!-- Header halaman -->
    <div>
        <h2 class="text-2xl font-bold text-slate-800">
            Riwayat Pemeriksaan
        </h2>

        <p class="text-sm text-slate-500 mt-1">
            Daftar pemeriksaan pasien yang telah diselesaikan.
        </p>
    </div>

    <!-- Notifikasi -->
    <?php if ($this->session->flashdata('success')): ?>
        <div class="bg-green-100 text-green-700 px-4 py-3 rounded-lg text-sm">
            <?= $this->session->flashdata('success'); ?>
        </div>
    <?php endif; ?>

    <?php if ($this->session->flashdata('error')): ?>
        <div class="bg-red-100 text-red-700 px-4 py-3 rounded-lg text-sm">
            <?= $this->session->flashdata('error'); ?>
        </div>
    <?php endif; ?>

    <!-- Pencarian -->
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-5">

        <form action="<?= site_url('dokter/examinations'); ?>" method="get"
            class="flex flex-col sm:flex-row gap-3">

            <div class="flex-1">
                <input
                    type="text"
                    name="keyword"
                    value="<?= html_escape($keyword ?? ''); ?>"
                    placeholder="Cari nomor pendaftaran, nomor rekam medis, nama pasien, atau diagnosis..."
                    class="w-full border border-slate-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <button
                type="submit"
                class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2.5 rounded-lg text-sm font-medium transition">
                Cari
            </button>

            <?php if (!empty($keyword)): ?>
                <a
                    href="<?= site_url('dokter/examinations'); ?>"
                    class="bg-slate-100 hover:bg-slate-200 text-slate-700 px-5 py-2.5 rounded-lg text-sm font-medium text-center transition">
                    Reset
                </a>
            <?php endif; ?>

        </form>
    </div>

    <!-- Tabel riwayat pemeriksaan -->
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">

        <div class="p-5 border-b border-slate-200">
            <h3 class="font-semibold text-slate-800">
                Daftar Riwayat Pemeriksaan
            </h3>

            <p class="text-sm text-slate-500 mt-1">
                Total <?= count($registrations); ?> pemeriksaan selesai.
            </p>
        </div>

        <div class="overflow-x-auto">

            <table class="w-full text-sm text-left">

                <thead class="bg-slate-50 text-slate-600">
                    <tr>
                        <th class="px-5 py-4 font-semibold">No</th>
                        <th class="px-5 py-4 font-semibold">No. Pendaftaran</th>
                        <th class="px-5 py-4 font-semibold">Tanggal Kunjungan</th>
                        <th class="px-5 py-4 font-semibold">Pasien</th>
                        <th class="px-5 py-4 font-semibold">No. Rekam Medis</th>
                        <th class="px-5 py-4 font-semibold">Poliklinik</th>
                        <th class="px-5 py-4 font-semibold">Diagnosis</th>
                        <th class="px-5 py-4 font-semibold">Tindakan / Pengobatan</th>
                        <th class="px-5 py-4 font-semibold">Tanggal Pemeriksaan</th>
                        <th class="px-5 py-4 font-semibold">Status</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">

                    <?php if (!empty($registrations)): ?>

                        <?php $no = 1; ?>

                        <?php foreach ($registrations as $registration): ?>

                            <tr class="hover:bg-slate-50 transition">

                                <td class="px-5 py-4 text-slate-600">
                                    <?= $no++; ?>
                                </td>

                                <td class="px-5 py-4 font-medium text-slate-800 whitespace-nowrap">
                                    <?= html_escape($registration->registration_number); ?>
                                </td>

                                <td class="px-5 py-4 text-slate-600 whitespace-nowrap">
                                    <?= date('d-m-Y', strtotime($registration->visit_date)); ?>
                                </td>

                                <td class="px-5 py-4 text-slate-800 font-medium">
                                    <?= html_escape($registration->patient_name); ?>
                                </td>

                                <td class="px-5 py-4 text-slate-600 whitespace-nowrap">
                                    <?= html_escape($registration->medical_record_number); ?>
                                </td>

                                <td class="px-5 py-4 text-slate-600">
                                    <?= html_escape($registration->polyclinic_name); ?>
                                </td>

                                <td class="px-5 py-4 text-slate-600 min-w-48">
                                    <?= nl2br(html_escape($registration->diagnosis)); ?>
                                </td>

                                <td class="px-5 py-4 text-slate-600 min-w-48">
                                    <?= nl2br(html_escape($registration->treatment)); ?>
                                </td>

                                <td class="px-5 py-4 text-slate-600 whitespace-nowrap">
                                    <?= date('d-m-Y H:i', strtotime($registration->examined_at)); ?>
                                </td>

                                <td class="px-5 py-4">
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-green-100 text-green-700">
                                        <?= html_escape($registration->status); ?>
                                    </span>
                                </td>

                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="10" class="px-5 py-10 text-center">

                                <div class="flex flex-col items-center gap-2">

                                    <span class="text-slate-400 text-3xl">
                                        —
                                    </span>

                                    <p class="font-medium text-slate-600">
                                        Belum ada riwayat pemeriksaan.
                                    </p>

                                    <p class="text-sm text-slate-400">
                                        Riwayat pemeriksaan yang sudah selesai akan ditampilkan di sini.
                                    </p>

                                </div>

                            </td>
                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>
    </div>

</div>