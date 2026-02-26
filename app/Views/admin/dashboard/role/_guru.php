<?php if (empty($jadwal_khusus)): ?>

    <div class="row">
        <div class="col-12 stretch-card grid-margin">
            <div class="card bg-white shadow-sm">
                <div class="card-body p-4 d-flex flex-column flex-md-row align-items-center justify-content-between">

                    <div class="d-flex align-items-center mb-3 mb-md-0">
                        <div class="bg-gradient-success p-3 rounded-circle text-white me-3 shadow-sm">
                            <i class="mdi mdi-teach mdi-24px"></i>
                        </div>
                        <div>
                            <h4 class="font-weight-bold text-dark mb-1">Panel Absensi Guru</h4>
                            <p class="text-muted text-small mb-0">Silakan lakukan absensi harian untuk kelas Anda.</p>
                        </div>
                    </div>

                    <a href="<?= base_url('presensi') ?>" class="btn btn-gradient-success btn-icon-text shadow-sm w-100 w-md-auto">
                        <i class="mdi mdi-calendar-check btn-icon-prepend"></i> Input Presensi
                    </a>

                </div>
            </div>
        </div>
    </div>

<?php endif; ?>