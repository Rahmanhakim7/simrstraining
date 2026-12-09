<nav class="w-full h-16 bg-white border-b border-gray-200 flex items-center justify-between px-6">
    <div>
        <h1 class="text-lg font-semibold text-gray-800">
            Sistem Informasi Rumah Sakit
        </h1>
    </div>
    <div class="flex items-center gap-4">
        <div class="text-right">
            <p class="text-sm font-semibold text-gray-800">
                <?= html_escape($this->session->userdata('name')); ?>
            </p>
            <p class="text-xs text-gray-500 capitalize">
                <?= html_escape($this->session->userdata('role')); ?>
            </p>
        </div>
        <a href="<?= site_url('logout'); ?>"
            onclick="return confirm('Apakah kamu yakin ingin logout?')"
            class="px-4 py-2 bg-red-500 hover:bg-red-600 text-white text-sm rounded-lg transition">
            Logout
        </a>
    </div>
</nav>