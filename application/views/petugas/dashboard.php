<div class="space-y-6">

    <!-- Page Heading -->
    <div>
        <h2 class="text-2xl font-bold text-slate-800">
            Dashboard Petugas
        </h2>
        <p class="text-sm text-slate-500 mt-1">
            Selamat datang di Sistem Pendaftaran dan Pelayanan Rawat Jalan SIMRS.
        </p>
    </div>

    <!-- Statistics -->
    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-5">

        <!-- Total Pasien -->
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-5">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-slate-500">Total Pasien</p>
                    <h3 class="text-3xl font-bold text-slate-800 mt-2">
                        <?= number_format($total_patients ?? 0) ?>
                    </h3>
                </div>

                <div class="w-12 h-12 rounded-lg bg-blue-100 flex items-center justify-center">
                    <span class="text-blue-600 text-xl">👥</span>
                </div>
            </div>

            <p class="text-xs text-slate-400 mt-4">
                Jumlah seluruh pasien terdaftar
            </p>
        </div>

        <!-- Pendaftaran Hari Ini -->
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-5">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-slate-500">Pendaftaran Hari Ini</p>
                    <h3 class="text-3xl font-bold text-slate-800 mt-2">
                        <?= number_format($today_registrations ?? 0) ?>
                    </h3>
                </div>

                <div class="w-12 h-12 rounded-lg bg-green-100 flex items-center justify-center">
                    <span class="text-green-600 text-xl">📋</span>
                </div>
            </div>

            <p class="text-xs text-slate-400 mt-4">
                Jumlah pasien yang mendaftar hari ini
            </p>
        </div>

        <!-- Menunggu Pemeriksaan -->
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-5">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-slate-500">Menunggu Pemeriksaan</p>
                    <h3 class="text-3xl font-bold text-slate-800 mt-2">
                        <?= number_format($waiting_registrations ?? 0) ?>
                    </h3>
                </div>

                <div class="w-12 h-12 rounded-lg bg-yellow-100 flex items-center justify-center">
                    <span class="text-yellow-600 text-xl">⏳</span>
                </div>
            </div>

            <p class="text-xs text-slate-400 mt-4">
                Pasien yang belum diperiksa dokter
            </p>
        </div>

        <!-- Pemeriksaan Awal -->
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-5">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-slate-500">Pemeriksaan Awal</p>
                    <h3 class="text-3xl font-bold text-slate-800 mt-2">
                        <?= number_format($total_examinations ?? 0) ?>
                    </h3>
                </div>

                <div class="w-12 h-12 rounded-lg bg-purple-100 flex items-center justify-center">
                    <span class="text-purple-600 text-xl">🩺</span>
                </div>
            </div>

            <p class="text-xs text-slate-400 mt-4">
                Pasien yang sudah menjalani pemeriksaan awal
            </p>
        </div>

    </div>

    <!-- Recent Registrations -->
    <div class="bg-white rounded-xl shadow-sm border border-slate-200">

        <div class="p-5 border-b border-slate-200">
            <h3 class="text-lg font-semibold text-slate-800">
                Pendaftaran Terbaru
            </h3>

            <p class="text-sm text-slate-500 mt-1">
                Informasi pendaftaran pasien rawat jalan terbaru.
            </p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">

                <thead class="bg-slate-50 text-slate-600">
                    <tr>
                        <th class="px-5 py-4 font-semibold">No.</th>
                        <th class="px-5 py-4 font-semibold">No. RM</th>
                        <th class="px-5 py-4 font-semibold">Nama Pasien</th>
                        <th class="px-5 py-4 font-semibold">Poliklinik</th>
                        <th class="px-5 py-4 font-semibold">Tanggal</th>
                        <th class="px-5 py-4 font-semibold">Status</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">

                    <?php if (!empty($recent_registrations)): ?>

                        <?php $no = 1; ?>

                        <?php foreach ($recent_registrations as $registration): ?>

                            <?php
                            $status_class = [
                                'MENUNGGU' => 'bg-yellow-100 text-yellow-700',
                                'DIPERIKSA' => 'bg-blue-100 text-blue-700',
                                'SELESAI' => 'bg-green-100 text-green-700',
                                'BATAL' => 'bg-red-100 text-red-700',
                            ];

                            $badge_class = $status_class[$registration->status]
                                ?? 'bg-slate-100 text-slate-700';
                            ?>

                            <tr class="hover:bg-slate-50 transition">

                                <!-- Nomor -->
                                <td class="px-5 py-4 text-slate-600">
                                    <?= $no++ ?>
                                </td>

                                <!-- Nomor Rekam Medis -->
                                <td class="px-5 py-4 text-slate-600">
                                    <?= html_escape($registration->medical_record_number) ?>
                                </td>

                                <!-- Nama Pasien -->
                                <td class="px-5 py-4 font-medium text-slate-700">
                                    <?= html_escape($registration->patient_name) ?>
                                </td>

                                <!-- Poliklinik -->
                                <td class="px-5 py-4 text-slate-600">
                                    <?= html_escape($registration->polyclinic_name) ?>
                                </td>

                                <!-- Tanggal Kunjungan -->
                                <td class="px-5 py-4 text-slate-600">
                                    <?= date('d-m-Y', strtotime($registration->visit_date)) ?>
                                </td>

                                <!-- Status -->
                                <td class="px-5 py-4">
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold <?= $badge_class ?>">
                                        <?= html_escape($registration->status) ?>
                                    </span>
                                </td>

                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="6" class="px-5 py-10 text-center text-slate-400">
                                Belum ada data pendaftaran.
                            </td>
                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>
        </div>

    </div>

</div>