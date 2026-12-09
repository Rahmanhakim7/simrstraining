<div class="space-y-6">

    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-2xl font-bold text-slate-800">
                Data Pasien
            </h2>
            <p class="text-sm text-slate-500 mt-1">
                Kelola data pasien rumah sakit.
            </p>
        </div>

        <a href="<?= site_url('petugas/patients/create'); ?>"
            class="inline-flex items-center gap-2 px-4 py-2.5 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition cursor-pointer">
            <i class="fa-solid fa-plus"></i>
            Tambah Pasien
        </a>
    </div>

    <!-- Flash Message -->
    <?php if ($this->session->flashdata('success')): ?>
        <div class="p-4 bg-green-50 border border-green-200 text-green-700 rounded-lg">
            <?= html_escape($this->session->flashdata('success')); ?>
        </div>
    <?php endif; ?>

    <?php if ($this->session->flashdata('error')): ?>
        <div class="p-4 bg-red-50 border border-red-200 text-red-700 rounded-lg">
            <?= html_escape($this->session->flashdata('error')); ?>
        </div>
    <?php endif; ?>

    <!-- Search -->
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-5">
        <form action="<?= site_url('petugas/patients'); ?>"
            method="get"
            class="flex gap-3">

            <input
                type="text"
                name="keyword"
                value="<?= html_escape($keyword ?? ''); ?>"
                placeholder="Cari No. RM, NIK, atau nama pasien..."
                class="flex-1 px-4 py-2.5 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">

            <button type="submit"
                class="inline-flex items-center gap-2 px-5 py-2.5 bg-slate-800 text-white rounded-lg hover:bg-slate-700 transition cursor-pointer">
                <i class="fa-solid fa-magnifying-glass"></i>
                Cari
            </button>

            <?php if (!empty($keyword)): ?>
                <a href="<?= site_url('petugas/patients'); ?>"
                    class="inline-flex items-center gap-2 px-4 py-2.5 border border-slate-300 text-slate-600 rounded-lg hover:bg-slate-50 transition">
                    <i class="fa-solid fa-rotate-left"></i>
                    Reset
                </a>
            <?php endif; ?>

        </form>
    </div>

    <!-- Tabel Pasien -->
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">

                <thead class="bg-slate-50 text-slate-600 uppercase text-xs">
                    <tr>
                        <th class="px-5 py-4">No</th>
                        <th class="px-5 py-4">No. RM</th>
                        <th class="px-5 py-4">NIK</th>
                        <th class="px-5 py-4">Nama Pasien</th>
                        <th class="px-5 py-4">Jenis Kelamin</th>
                        <th class="px-5 py-4">Tanggal Lahir</th>
                        <th class="px-5 py-4 text-center">Status</th>
                        <th class="px-5 py-4 text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100 text-slate-700">

                    <?php if (!empty($patients)): ?>

                        <?php $no = 1; ?>

                        <?php foreach ($patients as $patient): ?>

                            <?php
                            // Membaca nilai boolean PostgreSQL
                            $is_active = in_array(
                                $patient->is_active,
                                [TRUE, 't', '1', 1, 'true'],
                                TRUE
                            );
                            ?>

                            <tr class="hover:bg-slate-50 transition">

                                <!-- Nomor -->
                                <td class="px-5 py-4">
                                    <?= $no++; ?>
                                </td>

                                <!-- Nomor Rekam Medis -->
                                <td class="px-5 py-4 font-medium text-slate-800">
                                    <?= html_escape($patient->medical_record_number); ?>
                                </td>

                                <!-- NIK -->
                                <td class="px-5 py-4">
                                    <?= html_escape($patient->nik); ?>
                                </td>

                                <!-- Nama Pasien -->
                                <td class="px-5 py-4 font-medium text-slate-800">
                                    <?= html_escape($patient->name); ?>
                                </td>

                                <!-- Jenis Kelamin -->
                                <td class="px-5 py-4">
                                    <?php if ($patient->gender === 'L'): ?>
                                        Laki-laki
                                    <?php elseif ($patient->gender === 'P'): ?>
                                        Perempuan
                                    <?php else: ?>
                                        -
                                    <?php endif; ?>
                                </td>

                                <!-- Tanggal Lahir -->
                                <td class="px-5 py-4">
                                    <?= html_escape($patient->birth_date); ?>
                                </td>

                                <!-- Status Pasien -->
                                <td class="px-5 py-4 text-center">

                                    <?php if ($is_active): ?>

                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-green-50 text-green-700">
                                            <i class="fa-solid fa-circle-check mr-1.5"></i>
                                            Aktif
                                        </span>

                                    <?php else: ?>

                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-red-50 text-red-700">
                                            <i class="fa-solid fa-circle-xmark mr-1.5"></i>
                                            Tidak Aktif
                                        </span>

                                    <?php endif; ?>

                                </td>

                                <!-- Aksi -->
                                <td class="px-5 py-4">
                                    <div class="flex items-center justify-center gap-2">

                                        <!-- Edit -->
                                        <a href="<?= site_url('petugas/patients/edit/' . $patient->id); ?>"
                                            class="inline-flex items-center gap-1.5 px-3 py-2 rounded-lg bg-yellow-50 text-yellow-600 hover:bg-yellow-100 transition font-medium text-sm cursor-pointer">
                                            <i class="fa-solid fa-pen-to-square"></i>
                                            Edit
                                        </a>

                                        <!-- Nonaktifkan -->
                                        <?php if ($is_active): ?>

                                            <a href="<?= site_url('petugas/patients/deactivate/' . $patient->id); ?>"
                                                onclick="return confirm('Apakah kamu yakin ingin menonaktifkan pasien ini?');"
                                                class="inline-flex items-center gap-1.5 px-3 py-2 rounded-lg bg-red-50 text-red-600 hover:bg-red-100 transition font-medium text-sm cursor-pointer">
                                                <i class="fa-solid fa-user-slash"></i>
                                                Nonaktifkan
                                            </a>

                                        <?php endif; ?>

                                    </div>
                                </td>

                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="8" class="px-5 py-10 text-center text-slate-400">

                                <?php if (!empty($keyword)): ?>
                                    Data pasien tidak ditemukan.
                                <?php else: ?>
                                    Belum ada data pasien.
                                <?php endif; ?>

                            </td>
                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>
        </div>

    </div>

</div>