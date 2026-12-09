<div class="max-w-3xl mx-auto space-y-6">

    <div>
        <h2 class="text-2xl font-bold text-slate-800">
            Tambah Petugas
        </h2>
        <p class="text-sm text-slate-500 mt-1">
            Buat akun baru untuk petugas rumah sakit.
        </p>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">

        <?php if ($this->session->flashdata('error')): ?>
            <div class="mb-5 p-3 rounded-lg bg-red-50 text-red-600 text-sm">
                <?= html_escape($this->session->flashdata('error')); ?>
            </div>
        <?php endif; ?>

        <?= validation_errors(
            '<div class="mb-3 text-sm text-red-600">',
            '</div>'
        ); ?>

        <form action="<?= site_url('admin/users/store'); ?>" method="POST">

            <div class="space-y-5">

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">
                        Nama Petugas
                    </label>
                    <input type="text" name="name"
                        value="<?= set_value('name'); ?>"
                        class="w-full px-4 py-3 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                        placeholder="Masukkan nama petugas">
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">
                        Email
                    </label>
                    <input type="email" name="email"
                        value="<?= set_value('email'); ?>"
                        class="w-full px-4 py-3 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                        placeholder="petugas@simrs.local">
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">
                        Password
                    </label>
                    <input type="password" name="password"
                        class="w-full px-4 py-3 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                        placeholder="Minimal 8 karakter">
                </div>

            </div>

            <div class="flex justify-end gap-3 mt-8">

                <a href="<?= site_url('admin/users'); ?>"
                    class="px-4 py-2.5 rounded-lg bg-slate-100 text-slate-600 hover:bg-slate-200 transition cursor-pointer">
                    Kembali
                </a>

                <button type="submit"
                    class="px-4 py-2.5 rounded-lg bg-blue-600 text-white hover:bg-blue-700 transition cursor-pointer">
                    Simpan Petugas
                </button>

            </div>

        </form>
    </div>
</div>