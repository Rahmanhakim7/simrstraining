<div class="space-y-6">

    <!-- Page Heading -->
    <div>
        <h2 class="text-2xl font-bold text-slate-800">
            Dashboard Dokter
        </h2>
        <p class="text-sm text-slate-500 mt-1">
            Ringkasan pelayanan medis dan pemeriksaan pasien rawat jalan.
        </p>
    </div>

    <!-- Statistics -->
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-5">

        <!-- Waiting Patients -->
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-5">
            <p class="text-sm text-slate-500">
                Pasien Menunggu Pemeriksaan Lanjutan
            </p>

            <h3 class="text-3xl font-bold text-slate-800 mt-3">
                <?= number_format($waiting_patients ?? 0); ?>
            </h3>
        </div>

        <!-- Completed Patients -->
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-5">
            <p class="text-sm text-slate-500">
                Pasien Selesai Diperiksa
            </p>

            <h3 class="text-3xl font-bold text-slate-800 mt-3">
                <?= number_format($completed_patients ?? 0); ?>
            </h3>
        </div>

        <!-- Today's Registrations -->
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-5">
            <p class="text-sm text-slate-500">
                Kunjungan Hari Ini
            </p>

            <h3 class="text-3xl font-bold text-slate-800 mt-3">
                <?= number_format($today_registrations ?? 0); ?>
            </h3>
        </div>

    </div>

    <!-- Waiting Patient List -->
    <div class="bg-white rounded-xl shadow-sm border border-slate-200">

        <div class="p-5 border-b border-slate-200">
            <h3 class="text-lg font-semibold text-slate-800">
                Pasien Menunggu Pemeriksaan Lanjutan
            </h3>

            <p class="text-sm text-slate-500 mt-1">
                Daftar pasien yang sudah menjalani pemeriksaan awal.
            </p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">

                <thead class="bg-slate-50 text-slate-600">
                    <tr>
                        <th class="px-5 py-3">No.</th>
                        <th class="px-5 py-3">No. Pendaftaran</th>
                        <th class="px-5 py-3">No. RM</th>
                        <th class="px-5 py-3">Nama Pasien</th>
                        <th class="px-5 py-3">Poliklinik</th>
                        <th class="px-5 py-3">Tanggal Kunjungan</th>
                        <th class="px-5 py-3">Status</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">

                    <?php if (!empty($waiting_registration_list)): ?>

                        <?php $no = 1; ?>

                        <?php foreach ($waiting_registration_list as $registration): ?>

                            <tr class="hover:bg-slate-50">

                                <td class="px-5 py-4">
                                    <?= $no++; ?>
                                </td>

                                <td class="px-5 py-4 font-medium text-slate-700">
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
                                    <?= html_escape($registration->visit_date); ?>
                                </td>

                                <td class="px-5 py-4">
                                    <span class="px-3 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-700">
                                        DIPERIKSA
                                    </span>
                                </td>

                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="7" class="px-5 py-8 text-center text-slate-500">
                                Belum ada pasien yang menunggu pemeriksaan.
                            </td>
                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>
        </div>

    </div>

</div>