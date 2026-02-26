<div class="row">
    <div class="col-12 grid-margin stretch-card">
        <div class="card border-0 shadow-sm border-start border-4 border-primary">
            <div class="card-body p-3 d-flex align-items-center justify-content-between">

                <div class="d-flex align-items-center">
                    <div class="bg-light p-2 rounded-circle me-3 d-none d-md-block">
                        <i class="mdi mdi-google-classroom text-primary mdi-24px"></i>
                    </div>
                    <div>
                        <h5 class="font-weight-bold text-primary mb-0">
                            Wali Kelas: <?= $walas['nama_kelas'] ?? '-' ?>
                        </h5>
                        <p class="mb-0 text-muted text-small">Monitoring absensi kelas perwalian.</p>
                    </div>
                </div>

                <a href="<?= base_url('laporan/matrix?id_kelas=' . ($walas['id_kelas'] ?? '')) ?>" class="btn btn-inverse-primary btn-sm btn-icon-text">
                    <i class="mdi mdi-table btn-icon-prepend"></i> Matriks
                </a>
            </div>
        </div>
    </div>
</div>