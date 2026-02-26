<?= $this->extend('layout/main'); ?>

<?= $this->section('content'); ?>

<style>
    .compact-mode {
        font-size: 0.875rem;
    }

    .card-class {
        transition: transform 0.2s;
        cursor: pointer;
        border-radius: 10px;
    }

    .card-class:hover {
        transform: translateY(-5px);
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1) !important;
    }

    .icon-wrapper {
        width: 50px;
        height: 50px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
    }
</style>

<div class="compact-mode">
    <div class="page-header mb-3">
        <h3 class="page-title text-base">
            <span class="page-title-icon bg-gradient-primary text-white me-2">
                <i class="mdi mdi-account-group"></i>
            </span> Mapping Rombel
        </h3>
        <span class="badge badge-gradient-success p-2 shadow-sm">
            <i class="mdi mdi-calendar-check me-1"></i>
            <?= $ta_aktif['tahun']; ?> (<?= $ta_aktif['semester']; ?>)
        </span>
    </div>

    <div class="row">
        <div class="col-12"><?php if (session()->getFlashdata('success')) : ?><div class="alert alert-success alert-dismissible fade show p-2 small" role="alert"><i class="mdi mdi-check-circle me-1"></i><?= session()->getFlashdata('success'); ?><button type="button" class="btn-close p-2 small" data-bs-dismiss="alert" aria-label="Close"></button></div><?php endif; ?></div>
    </div>

    <div class="row">
        <?php foreach ($kelas as $k) : ?>
            <div class="col-xl-3 col-md-6 mb-3"> <a href="<?= base_url('admin/mapping/anggota-kelas/manage/' . $k['id_kelas']); ?>" class="text-decoration-none">
                    <div class="card card-class shadow-sm border-0">
                        <div class="card-body p-3">
                            <div class="d-flex align-items-center">
                                <?php
                                $bg_icon = 'bg-gradient-info';
                                if ($k['tingkat'] == '9') $bg_icon = 'bg-gradient-danger';
                                if ($k['tingkat'] == '8') $bg_icon = 'bg-gradient-warning';
                                ?>
                                <div class="icon-wrapper <?= $bg_icon ?> text-white me-3 shadow-sm">
                                    <i class="mdi mdi-google-classroom mdi-24px"></i>
                                </div>

                                <div class="overflow-hidden">
                                    <h6 class="font-weight-bold text-dark mb-1 text-truncate">Kelas <?= $k['nama_kelas']; ?></h6>
                                    <p class="text-muted text-small mb-0">
                                        <i class="mdi mdi-account-multiple me-1"></i>
                                        <b><?= isset($jumlah[$k['id_kelas']]) ? $jumlah[$k['id_kelas']] : 0; ?></b> Siswa
                                    </p>
                                </div>

                                <div class="ms-auto">
                                    <i class="mdi mdi-chevron-right text-muted"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
        <?php endforeach; ?>
    </div>
</div>
<?= $this->endSection(); ?>