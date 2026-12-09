<div class="space-y-6">

    <!-- Page Heading -->
    <div>
        <h2 class="text-2xl font-bold text-slate-800">
            Pasien Rawat Jalan
        </h2>
        <p class="text-sm text-slate-500 mt-1">
            Daftar pasien yang menunggu pemeriksaan dokter.
        </p>
    </div>

    <!-- Search -->
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-5">
        <form action="<?= site_url('dokter/registrations'); ?>" method="GET"
            class="flex flex-col sm:flex-row gap-3">

            <input
                type="text"
                name="keyword"
                value="<?= html_escape($keyword ?? ''); ?>"
                placeholder="Cari nomor pendaftaran, nomor RM, atau nama pasien..."
                class="flex-1 border border-slate-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">

            <button type="submit"
                class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2.5 rounded-lg text-sm font-medium">
                Cari
            </button>

            <a href="<?= site_url('dokter/registrations'); ?>"
                class="bg-slate-100 hover:bg-slate-200 text-slate-700 px-5 py-2.5 rounded-lg text-sm text-center">
                Reset
            </a>
        </form>
    </div>

    <!-- Table -->
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 text-slate-600 uppercase text-xs">
                    <tr>
                        <th class="px-5 py-4">No.</th>
                        <th class="px-5 py-4">No. Pendaftaran</th>
                        <th class="px-5 py-4">No. RM</th>
                        <th class="px-5 py-4">Nama Pasien</th>
                        <th class="px-5 py-4">Poliklinik</th>
                        <th class="px-5 py-4">Tanggal Kunjungan</th>
                        <th class="px-5 py-4">Keluhan Utama</th>
                        <th class="px-5 py-4 text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">
                    <?php if (!empty($registrations)): ?>
                        <?php $no = 1; ?>
                        <?php foreach ($registrations as $registration): ?>
                            <tr class="hover:bg-slate-50">
                                <td class="px-5 py-4"><?= $no++; ?></td>

                                <td class="px-5 py-4 font-medium text-slate-800">
                                    <?= html_escape($registration->registration_number); ?>
                                </td>

                                <td class="px-5 py-4">
                                    <?= html_escape($registration->medical_record_number); ?>
                                </td>

                                <td class="px-5 py-4">
                                    <?= html_escape($registration->patient_name); ?>
                                </td>

                                <td class="px-5 py-4">
                                    <?= html_escape($registration->polyclinic_name); ?>
                                </td>

                                <td class="px-5 py-4">
                                    <?= date('d-m-Y', strtotime($registration->visit_date)); ?>
                                </td>

                                <td class="px-5 py-4">
                                    <?= html_escape($registration->chief_complaint); ?>
                                </td>

                                <td class="px-5 py-4 text-center">
                                    <a href="<?= site_url('dokter/registrations/examination/' . $registration->id); ?>"
                                        class="inline-flex items-center px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700 transition">
                                        Mulai Pemeriksaan
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="8" class="px-5 py-10 text-center text-slate-500">
                                Belum ada pasien yang menunggu pemeriksaan.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>