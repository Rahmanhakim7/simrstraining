<div class="space-y-6">

    <!-- Header Halaman -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-2xl font-bold text-slate-800">
                Pendaftaran Rawat Jalan
            </h2>

            <p class="text-sm text-slate-500 mt-1">
                Kelola pendaftaran kunjungan pasien rawat jalan.
            </p>
        </div>

        <a href="<?= site_url('petugas/registrations/create'); ?>"
            class="inline-flex items-center justify-center gap-2 px-4 py-2.5
                   bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium
                   rounded-lg transition">
            <span>+</span>
            Pendaftaran Baru
        </a>
    </div>

    <!-- Notifikasi Berhasil -->
    <?php if ($this->session->flashdata('success')) : ?>
        <div class="p-4 rounded-lg bg-green-100 text-green-700 text-sm">
            <?= html_escape($this->session->flashdata('success')); ?>
        </div>
    <?php endif; ?>

    <!-- Notifikasi Error -->
    <?php if ($this->session->flashdata('error')) : ?>
        <div class="p-4 rounded-lg bg-red-100 text-red-700 text-sm">
            <?= html_escape($this->session->flashdata('error')); ?>
        </div>
    <?php endif; ?>

    <!-- Pencarian -->
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-5">
        <form action="<?= site_url('petugas/registrations'); ?>" method="GET"
            class="flex flex-col sm:flex-row gap-3">

            <input
                type="text"
                name="keyword"
                value="<?= html_escape($keyword ?? ''); ?>"
                placeholder="Cari nomor pendaftaran, nama pasien, No. RM, atau dokter..."
                class="flex-1 px-4 py-2.5 border border-slate-300 rounded-lg
                       text-sm focus:outline-none focus:ring-2
                       focus:ring-blue-500">

            <button type="submit"
                class="px-5 py-2.5 bg-blue-600 hover:bg-blue-700
                       text-white text-sm font-medium rounded-lg transition">
                Cari
            </button>

            <a href="<?= site_url('petugas/registrations'); ?>"
                class="px-5 py-2.5 bg-slate-100 hover:bg-slate-200
                       text-slate-700 text-sm font-medium rounded-lg
                       text-center transition">
                Reset
            </a>
        </form>
    </div>

    <!-- Tabel Pendaftaran -->
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">

        <!-- Judul Tabel -->
        <div class="p-5 border-b border-slate-200">
            <h3 class="font-semibold text-slate-800">
                Daftar Pendaftaran Pasien
            </h3>

            <p class="text-sm text-slate-500 mt-1">
                Informasi ringkas kunjungan rawat jalan pasien.
            </p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">

                <!-- Header Tabel -->
                <thead class="bg-slate-50 text-slate-600">
                    <tr>
                        <th class="px-5 py-3 font-semibold">No.</th>
                        <th class="px-5 py-3 font-semibold">No. Pendaftaran</th>
                        <th class="px-5 py-3 font-semibold">Pasien</th>
                        <th class="px-5 py-3 font-semibold">Poliklinik</th>
                        <th class="px-5 py-3 font-semibold">Dokter</th>
                        <th class="px-5 py-3 font-semibold">Status</th>
                        <th class="px-5 py-3 font-semibold text-center">Aksi</th>
                    </tr>
                </thead>

                <!-- Isi Tabel -->
                <tbody class="divide-y divide-slate-100">

                    <?php if (!empty($registrations)) : ?>

                        <?php $no = 1; ?>

                        <?php foreach ($registrations as $registration) : ?>

                            <tr class="hover:bg-slate-50">

                                <!-- Nomor -->
                                <td class="px-5 py-4 text-slate-600">
                                    <?= $no++; ?>
                                </td>

                                <!-- Nomor Pendaftaran -->
                                <td class="px-5 py-4 font-medium text-slate-800">
                                    <?= html_escape($registration->registration_number); ?>
                                </td>

                                <!-- Pasien -->
                                <td class="px-5 py-4">
                                    <p class="font-medium text-slate-800">
                                        <?= html_escape($registration->patient_name); ?>
                                    </p>

                                    <p class="text-xs text-slate-500 mt-1">
                                        No. RM:
                                        <?= html_escape($registration->medical_record_number); ?>
                                    </p>
                                </td>

                                <!-- Poliklinik -->
                                <td class="px-5 py-4 text-slate-600">
                                    <?= html_escape($registration->polyclinic_name); ?>
                                </td>

                                <!-- Dokter -->
                                <td class="px-5 py-4 text-slate-600">
                                    <?= html_escape($registration->doctor_name); ?>
                                </td>

                                <!-- Status -->
                                <td class="px-5 py-4">
                                    <?php
                                    $status_class = [
                                        'MENUNGGU'  => 'bg-yellow-100 text-yellow-700',
                                        'DIPERIKSA' => 'bg-blue-100 text-blue-700',
                                        'SELESAI'   => 'bg-green-100 text-green-700',
                                        'BATAL'     => 'bg-red-100 text-red-700'
                                    ];

                                    $class = $status_class[$registration->status]
                                        ?? 'bg-slate-100 text-slate-700';
                                    ?>

                                    <span class="inline-flex px-2.5 py-1 rounded-full
                 text-xs font-medium <?= $class; ?>">
                                        <?= html_escape($registration->status); ?>
                                    </span>
                                </td>

                                <!-- Aksi -->
                                <td class="px-5 py-4">
                                    <div class="flex items-center justify-center gap-2 flex-wrap">

                                        <!-- Detail -->
                                        <a href="<?= site_url('petugas/registrations/detail/' . $registration->id); ?>"
                                            class="px-3 py-2 bg-blue-50 hover:bg-blue-100
                                                   text-blue-600 text-xs font-medium
                                                   rounded-lg transition">
                                            Detail
                                        </a>

                                        <?php if ($registration->status === 'MENUNGGU') : ?>

                                            <!-- Edit -->
                                            <a href="<?= site_url('petugas/registrations/edit/' . $registration->id); ?>"
                                                class="px-3 py-2 bg-amber-50 hover:bg-amber-100
                                                       text-amber-600 text-xs font-medium
                                                       rounded-lg transition">
                                                Edit
                                            </a>

                                            <!-- Pemeriksaan Awal -->
                                            <a href="<?= site_url('petugas/registrations/examination/' . $registration->id); ?>"
                                                class="px-3 py-2 bg-green-50 hover:bg-green-100
                                                       text-green-600 text-xs font-medium
                                                       rounded-lg transition">
                                                Pemeriksaan Awal
                                            </a>

                                            <!-- Batalkan -->
                                            <form
                                                action="<?= site_url('petugas/registrations/cancel/' . $registration->id); ?>"
                                                method="POST"
                                                onsubmit="return confirm('Yakin ingin membatalkan pendaftaran ini?');">

                                                <button type="submit"
                                                    class="px-3 py-2 bg-red-50 hover:bg-red-100
                                                           text-red-600 text-xs font-medium
                                                           rounded-lg transition">
                                                    Batalkan
                                                </button>

                                            </form>

                                        <?php endif; ?>

                                    </div>
                                </td>

                            </tr>

                        <?php endforeach; ?>

                    <?php else : ?>

                        <!-- Jika Data Kosong -->
                        <tr>
                            <td colspan="7" class="px-5 py-10 text-center">

                                <p class="text-slate-500 font-medium">
                                    Belum ada data pendaftaran.
                                </p>

                                <p class="text-sm text-slate-400 mt-1">
                                    Data pendaftaran pasien akan ditampilkan di sini.
                                </p>

                            </td>
                        </tr>

                    <?php endif; ?>

                </tbody>
            </table>
        </div>

    </div>

</div>