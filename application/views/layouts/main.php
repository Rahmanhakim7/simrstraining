<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($title) ? html_escape($title) : 'SIMRS'; ?></title>
    <link rel="stylesheet" href="<?= base_url('assets/css/output.css'); ?>">
</head>

<body class="bg-slate-100 min-h-screen">

    <div class="flex min-h-screen">
        <?php $this->load->view('layouts/sidebar'); ?>
        <div class="flex-1 flex flex-col min-w-0">

            <?php $this->load->view('layouts/navbar'); ?>

            <main class="flex-1 p-6">

                <?php
                if (isset($content)) {
                    $this->load->view($content);
                }
                ?>

            </main>

            <?php $this->load->view('layouts/footer'); ?>

        </div>

    </div>

</body>

</html>