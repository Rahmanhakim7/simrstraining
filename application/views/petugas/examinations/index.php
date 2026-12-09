<?php

/**
 * @var string|null $keyword
 * @var array $examinations
 */
?>

<div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">

    <!-- Header -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">
        <div>
            <h2 class="text-xl font-bold text-slate-800">
                Pemeriksaan Awal
            </h2>
            <p class="text-sm text-slate-500 mt-1">
                Daftar pasien yang sudah menjalani pemeriksaan awal.
            </p>
        </div>

        <span class="px-4 py-2 bg-green-50 text-green-700 rounded-lg text-sm font-semibold">
            Total: <?= count($examinations); ?> Pemeriksaan
        </span>
    </div>

    <!-- Flash Message -->
    <?php if ($this->session->flashdata('success')) : ?>
        <div class="mb-5 p-4 bg-green-50 border border-green-200 text-green-700 rounded-lg text-sm">
            <?= html_escape($this->session->flashdata('success')); ?>
        </div>
    <?php endif; ?>

    <?php if ($this->session->flashdata('error')) : ?>
        <div class="mb-5 p-4 bg-red-50 border border-red-200 text-red-700 rounded-lg text-sm">
            <?= html_escape($this->session->flashdata('error')); ?>
        </div>
    <?php endif; ?>

    <!-- Search -->
    <form method="GET" action="<?= site_url('petugas/examinations'); ?>"
        class="mb-6 flex flex-col sm:flex-row gap-3">

        <input
            type="text"
            name="keyword"
            value="<?= html_escape($keyword ?? ''); ?>"
            placeholder="Cari nomor pendaftaran, pasien, No. RM, atau petugas..."
            class="w-full px-4 py-3 border border-slate-300 rounded-lg
                   focus:ring-2 focus:ring-blue-500 outline-none">

        <button
            type="submit"
            class="px-5 py-3 bg-slate-800 hover:bg-slate-900
                   text-white rounded-lg text-sm font-semibold transition">
            Cari
        </button>

        <a
            href="<?= site_url('petugas/examinations'); ?>"
            class="px-5 py-3 bg-slate-100 hover:bg-slate-200
                   text-slate-700 rounded-lg text-sm font-semibold text-center transition">
            Reset
        </a>
    </form>

    <!-- Table -->
    <div class="overflow-x-auto">

        <table class="w-full text-sm text-left">

            <thead class="bg-slate-50 text-slate-600">
                <tr>
                    <th class="px-4 py-3">No.</th>
                    <th class="px-4 py-3">No. Pendaftaran</th>
                    <th class="px-4 py-3">Pasien</th>
                    <th class="px-4 py-3">Poliklinik</th>
                    <th class="px-4 py-3">Waktu Pemeriksaan</th>
                    <th class="px-4 py-3">Petugas Pemeriksa</th>
                    <th class="px-4 py-3 text-center">Aksi</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-slate-100">

                <?php if (!empty($examinations)) : ?>

                    <?php $no = 1; ?>

                    <?php foreach ($examinations as $examination) : ?>

                        <tr class="hover:bg-slate-50 transition">

                            <td class="px-4 py-4 text-slate-600">
                                <?= $no++; ?>
                            </td>

                            <td class="px-4 py-4 font-medium text-slate-800">
                                <?= html_escape($examination->registration_number); ?>
                            </td>

                            <td class="px-4 py-4">
                                <p class="font-semibold text-slate-800">
                                    <?= html_escape($examination->patient_name); ?>
                                </p>
                                <p class="text-xs text-slate-500 mt-1">
                                    <?= html_escape($examination->medical_record_number); ?>
                                </p>
                            </td>

                            <td class="px-4 py-4 text-slate-600">
                                <?= html_escape($examination->polyclinic_name); ?>
                            </td>

                            <td class="px-4 py-4 text-slate-600">
                                <?= date('d-m-Y H:i', strtotime($examination->examined_at)); ?>
                            </td>

                            <td class="px-4 py-4 text-slate-600">
                                <?= html_escape($examination->examiner_name); ?>
                            </td>

                            <td class="px-4 py-4 text-center">
                                <a
                                    href="<?= site_url('petugas/examinations/detail/' . $examination->id); ?>"
                                    class="inline-flex px-3 py-2 bg-blue-50 hover:bg-blue-100
                                           text-blue-600 rounded-lg text-xs font-semibold transition">
                                    Detail
                                </a>
                            </td>

                        </tr>

                    <?php endforeach; ?>

                <?php else : ?>

                    <tr>
                        <td colspan="7" class="px-4 py-10 text-center">
                            <p class="text-slate-500 font-medium">
                                Belum ada data pemeriksaan awal.
                            </p>
                            <p class="text-xs text-slate-400 mt-1">
                                Data akan muncul setelah Petugas menyimpan pemeriksaan pasien.
                            </p>
                        </td>
                    </tr>

                <?php endif; ?>

            </tbody>

        </table>

    </div>

</div>