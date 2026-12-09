<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SIMRS Rawat Jalan</title>

    <link rel="stylesheet" href="<?= base_url('assets/css/output.css'); ?>">
</head>

<body class="min-h-screen bg-slate-100 flex items-center justify-center p-4">

    <div class="w-full max-w-md">

        <!-- Header -->
        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center w-16 h-16 bg-emerald-600 rounded-2xl mb-4 shadow-lg shadow-emerald-600/20">
                <svg xmlns="http://www.w3.org/2000/svg"
                    class="w-9 h-9 text-white"
                    fill="none"
                    viewBox="0 0 24 24"
                    stroke="currentColor"
                    stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M12 4v16m8-8H4" />
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M19 5a2 2 0 0 1 2 2v10a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V7a2 2 0 0 1 2-2h14Z" />
                </svg>
            </div>

            <h1 class="text-2xl font-bold text-slate-800">
                SIMRS Rawat Jalan
            </h1>

            <p class="text-sm text-slate-500 mt-2">
                Sistem Pendaftaran dan Pelayanan Rawat Jalan
            </p>
        </div>

        <!-- Login Card -->
        <div class="bg-white rounded-2xl shadow-xl shadow-slate-200/60 border border-slate-200 p-7 sm:p-8">

            <div class="mb-7">
                <h2 class="text-xl font-semibold text-slate-800">
                    Selamat Datang
                </h2>

                <p class="text-sm text-slate-500 mt-1">
                    Silakan masuk menggunakan akun Anda.
                </p>
            </div>

            <!-- Pesan Error -->
            <?php if ($this->session->flashdata('error')): ?>
                <div class="mb-5 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                    <?= html_escape($this->session->flashdata('error')); ?>
                </div>
            <?php endif; ?>

            <?= validation_errors('<div class="mb-5 text-sm text-red-600">', '</div>'); ?>

            <!-- Form Login -->
            <form action="<?= base_url('login/process'); ?>" method="POST">

                <!-- Email -->
                <div class="mb-5">
                    <label for="email" class="block text-sm font-medium text-slate-700 mb-2">
                        Email
                    </label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="<?= html_escape(set_value('email')); ?>"
                        placeholder="nama@email.com"
                        autocomplete="username"
                        required
                        class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm text-slate-800 outline-none transition focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10">
                </div>

                <!-- Password -->
                <div class="mb-6">
                    <label for="password" class="block text-sm font-medium text-slate-700 mb-2">
                        Password
                    </label>

                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Masukkan password"
                        autocomplete="current-password"
                        required
                        class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm text-slate-800 outline-none transition focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10">
                </div>

                <!-- Button -->
                <button
                    type="submit"
                    class="w-full rounded-xl bg-emerald-600 py-3.5 text-sm font-semibold text-white shadow-lg shadow-emerald-600/20 transition hover:bg-emerald-700 active:scale-[0.99]">
                    Masuk ke Sistem
                </button>

            </form>

        </div>

        <!-- Footer -->
        <p class="text-center text-xs text-slate-400 mt-6">
            &copy; <?= date('Y'); ?> SIMRS Rawat Jalan. All rights reserved.
        </p>

    </div>

</body>

</html>