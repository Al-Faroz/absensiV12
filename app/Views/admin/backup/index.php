<?= $this->extend('layout/main'); ?>
<?= $this->section('content'); ?>

<style>
    .compact-mode {
        font-size: 0.875rem;
    }

    .compact-mode .btn {
        font-size: 0.812rem;
    }

    .icon-box {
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
                <i class="mdi mdi-database-check"></i>
            </span> Database Management
        </h3>
        <p class="mb-0 text-muted small d-none d-md-block">Kelola cadangan data sistem agar aman.</p>
    </div>

    <?php if (session()->getFlashdata('success')): ?>
        <div class="row">
            <div class="col-12">
                <div class="alert alert-success alert-dismissible fade show p-2 small" role="alert"><i class="mdi mdi-check-circle me-1"></i><?= session()->getFlashdata('success') ?><button type="button" class="btn-close p-2 small" data-bs-dismiss="alert" aria-label="Close"></button></div>
            </div>
        </div>
    <?php endif; ?>

    <div class="row">

        <div class="col-md-6 grid-margin stretch-card">
            <div class="card shadow-sm">
                <div class="card-body p-3">
                    <div class="d-flex align-items-start mb-3">
                        <div class="icon-box bg-gradient-primary text-white me-3 shadow-sm">
                            <i class="mdi mdi-database mdi-24px"></i>
                        </div>
                        <div>
                            <h6 class="card-title mb-1 text-primary">Master Backup (Full)</h6>
                            <p class="text-muted text-small mb-0">Mencadangkan seluruh tabel: <b>Siswa, Guru, Kelas, dan Presensi</b>.</p>
                        </div>
                    </div>

                    <div class="bg-light p-3 rounded mb-3 border">
                        <div class="d-flex justify-content-between align-items-center">
                            <small class="text-muted">Status Backup Terakhir:</small>
                            <span class="badge badge-outline-dark">
                                <?= $last_full ?: 'Belum Pernah' ?>
                            </span>
                        </div>
                    </div>

                    <a href="<?= base_url('admin/backup/downloadFull') ?>" class="btn btn-gradient-primary btn-sm w-100">
                        <i class="mdi mdi-cloud-download me-1"></i> Download Full SQL
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-6 grid-margin stretch-card">
            <div class="card shadow-sm border-0">
                <div class="card-body p-3">
                    <div class="d-flex align-items-start mb-3">
                        <div class="icon-box bg-gradient-info text-white me-3 shadow-sm">
                            <i class="mdi mdi-table-clock mdi-24px"></i>
                        </div>
                        <div>
                            <h6 class="card-title mb-1 text-info">Maintenance Presensi</h6>
                            <p class="text-muted text-small mb-0">Kelola khusus tabel riwayat absensi (ringan).</p>
                        </div>
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <a href="<?= base_url('admin/backup/downloadPresensi') ?>" class="btn btn-inverse-info btn-sm w-100">
                                <i class="mdi mdi-file-export me-1"></i> Export SQL
                            </a>
                        </div>
                        <div class="col-6">
                            <a href="<?= base_url('admin/backup/deletePresensi') ?>"
                                onclick="return confirm('BAHAYA: Anda akan menghapus SELURUH RIWAYAT ABSENSI siswa. Lanjutkan?')"
                                class="btn btn-inverse-danger btn-sm w-100"
                                title="Hapus Riwayat Absen">
                                <i class="mdi mdi-eraser me-1"></i> Kosongkan
                            </a>
                        </div>
                    </div>

                    <form action="<?= base_url('admin/backup/restorePresensi') ?>" method="post" enctype="multipart/form-data">
                        <?= csrf_field() ?>
                        <div class="form-group mb-0">
                            <label class="form-label small font-weight-bold text-dark mb-1">Restore Data Presensi:</label>
                            <div class="input-group">
                                <input type="file" name="file_sql" class="form-control form-control-sm" accept=".sql" required>
                                <button type="submit" class="btn btn-gradient-success btn-sm">
                                    <i class="mdi mdi-backup-restore"></i>
                                </button>
                            </div>
                            <small class="text-muted" style="font-size: 0.7rem;">*Hanya file .sql hasil export presensi.</small>
                        </div>
                    </form>
                </div>
            </div>
        </div>

    </div>
</div>

<?= $this->endSection(); ?>