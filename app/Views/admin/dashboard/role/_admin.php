<div class="row">
    <div class="col-md-4 stretch-card grid-margin">
        <div class="card bg-gradient-danger card-img-holder text-white" style="height: 140px;">
            <div class="card-body p-3"> <img src="<?= base_url('assets/purple/images/dashboard/circle.svg'); ?>" class="card-img-absolute" alt="circle-image" />

                <h5 class="font-weight-normal mb-1">Siswa Aktif
                    <i class="mdi mdi-account-multiple mdi-24px float-end opacity-50"></i>
                </h5>
                <h2 class="mb-2 font-weight-bold"><?= $total_siswa ?></h2> <a href="<?= base_url('admin/master/siswa') ?>" class="text-white text-small text-decoration-none">
                    Lihat Detail <i class="mdi mdi-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>

    <div class="col-md-4 stretch-card grid-margin">
        <div class="card bg-gradient-info card-img-holder text-white" style="height: 140px;">
            <div class="card-body p-3">
                <img src="<?= base_url('assets/purple/images/dashboard/circle.svg'); ?>" class="card-img-absolute" alt="circle-image" />

                <h5 class="font-weight-normal mb-1">Total Guru
                    <i class="mdi mdi-teach mdi-24px float-end opacity-50"></i>
                </h5>
                <h2 class="mb-2 font-weight-bold"><?= $total_guru ?></h2>

                <a href="<?= base_url('admin/master/guru') ?>" class="text-white text-small text-decoration-none">
                    Lihat Detail <i class="mdi mdi-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>

    <div class="col-md-4 stretch-card grid-margin">
        <div class="card bg-gradient-success card-img-holder text-white" style="height: 140px;">
            <div class="card-body p-3">
                <img src="<?= base_url('assets/purple/images/dashboard/circle.svg'); ?>" class="card-img-absolute" alt="circle-image" />

                <h5 class="font-weight-normal mb-1">Total Kelas
                    <i class="mdi mdi-home-modern mdi-24px float-end opacity-50"></i>
                </h5>
                <h2 class="mb-2 font-weight-bold"><?= $total_kelas ?></h2>

                <a href="<?= base_url('admin/master/kelas') ?>" class="text-white text-small text-decoration-none">
                    Lihat Detail <i class="mdi mdi-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>
</div>

<?php if (isset($perlu_backup_warning) && $perlu_backup_warning): ?>
    <div class="row">
        <div class="col-12 grid-margin stretch-card">
            <div class="card bg-warning text-white shadow-sm">
                <div class="card-body p-3 d-flex align-items-center">
                    <i class="mdi mdi-alert-circle mdi-24px me-3"></i>
                    <div>
                        <h6 class="font-weight-bold mb-0">Peringatan Backup!</h6>
                        <p class="text-small mb-0">
                            Database belum dibackup > 7 hari.
                            <a href="<?= base_url('admin/backup') ?>" class="text-white font-weight-bold text-decoration-underline">Backup Sekarang</a>.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>