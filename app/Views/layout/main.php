<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>MIS MTsN 4 Jombang | <?= $title ?? 'Dashboard' ?></title>

    <link rel="stylesheet" href="<?= base_url('assets/purple/vendors/mdi/css/materialdesignicons.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/purple/vendors/css/vendor.bundle.base.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/purple/vendors/select2-bs5/select2-bootstrap-5-theme.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/purple/vendors/select2-bs5/select2.min.css') ?>">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.bootstrap5.min.css">
    <link rel="stylesheet" href="<?= base_url('assets/purple/css/style.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/custom/css/style-custom.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/custom/css/style-custom.css?v=' . time()) ?>">
    <link rel="shortcut icon" href="<?= base_url('assets/purple/images/FavIconLogoMtsn4.png') ?>" />
</head>

<body>
    <div class="container-scroller">

        <?= $this->include('partials/navbar') ?>

        <div class="container-fluid page-body-wrapper">

            <?= $this->include('partials/sidebar') ?>

            <div class="main-panel">
                <div class="content-wrapper">

                    <?php if (session()->getFlashdata('success')): ?>
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <?= session()->getFlashdata('success') ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    <?php endif; ?>

                    <?php if (session()->getFlashdata('error')): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <?= session()->getFlashdata('error') ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    <?php endif; ?>

                    <?= $this->renderSection('content') ?>

                </div>
                <?= $this->include('partials/footer') ?>

            </div>
        </div>
    </div>
    <?= $this->include('partials/scripts') ?>

    <?= $this->renderSection('scripts') ?>

</body>

</html>