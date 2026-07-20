<!doctype html>
<html lang="en" data-bs-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Incident Management System">
    <title><?= esc($pageTitle ?? 'IMS') ?> | IMS</title>
    <?= $this->include('layouts/partials/theme-loader') ?>
    <?= $this->include('layouts/partials/assets') ?>
    <?= $this->renderSection('styles') ?>
</head>
<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">
<div class="app-wrapper">
    <?= $this->include('layouts/partials/header') ?>
    <?= $this->include('layouts/partials/sidebar') ?>

    <main class="app-main">
        <div class="app-content-header">
            <div class="container-fluid">
                <div class="row align-items-center">
                    <div class="col-sm-6">
                        <h3 class="mb-0"><?= esc($pageTitle ?? 'Dashboard') ?></h3>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-end mb-0">
                            <li class="breadcrumb-item"><a href="<?= site_url('/') ?>">Home</a></li>
                            <li class="breadcrumb-item active" aria-current="page"><?= esc($pageTitle ?? 'Dashboard') ?></li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
        <div class="app-content">
            <div class="container-fluid"><?= $this->renderSection('content') ?></div>
        </div>
    </main>

    <?= $this->include('layouts/partials/footer') ?>
</div>
<?= $this->include('layouts/partials/scripts') ?>
<?= $this->renderSection('scripts') ?>
</body>
</html>
