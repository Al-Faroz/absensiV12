<?php
// 1. CEK DATA BUKU SAKU (Antisipasi jika controller belum mengirim data)
if (!isset($bk_poin)) {
    $bk_poin = 0;
    $bk_status = [
        'color' => 'success',
        'icon' => 'mdi-shield-check',
        'label' => 'AMAN / DISIPLIN',
        'desc' => 'Pertahankan prestasimu dan tetap patuhi tata tertib.'
    ];
    $bk_riwayat = [];
}
?>

<div class="row mb-4">
    <div class="col-12">
        <h4 class="card-title text-primary font-weight-bold">
            <i class="mdi mdi-book-open-variant me-2"></i> Buku Saku Digital
        </h4>
        <p class="text-muted small">Monitoring catatan kedisiplinan dan pelanggaran siswa.</p>
    </div>

    <div class="col-md-5 stretch-card grid-margin">
        <div class="card bg-gradient-<?= $bk_status['color'] ?> card-img-holder text-white shadow">
            <div class="card-body p-4 text-center">
                <img src="<?= base_url('assets/purple/images/dashboard/circle.svg') ?>" class="card-img-absolute" alt="circle-image" style="opacity: 0.3;" />

                <h5 class="font-weight-normal mb-3">Status Kedisiplinan</h5>
                <i class="mdi <?= $bk_status['icon'] ?> mdi-48px mb-2 d-block"></i>

                <h1 class="mb-0 display-4 font-weight-bold"><?= $bk_poin ?></h1>
                <p class="mb-3">Total Poin Pelanggaran</p>

                <div class="bg-white text-<?= $bk_status['color'] ?> rounded p-2 px-3 mt-2 font-weight-bold d-inline-block shadow-sm">
                    <?= $bk_status['label'] ?>
                </div>

                <p class="mt-4 small text-white-50 fst-italic mb-0">
                    "<?= $bk_status['desc'] ?>"
                </p>
            </div>
        </div>
    </div>

    <div class="col-md-7 stretch-card grid-margin">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="card-title text-danger mb-0"><i class="mdi mdi-history me-1"></i> Riwayat Pelanggaran</h5>
                    <span class="badge badge-outline-secondary"><?= count($bk_riwayat) ?> Catatan</span>
                </div>

                <?php if (empty($bk_riwayat)) : ?>
                    <div class="d-flex flex-column align-items-center justify-content-center h-75 text-center py-4">
                        <div class="bg-light rounded-circle p-3 mb-3">
                            <i class="mdi mdi-check-decagram text-success" style="font-size: 48px;"></i>
                        </div>
                        <h4 class="mt-2 text-success font-weight-bold">Kamu Siswa Teladan!</h4>
                        <p class="text-muted small">Tidak ada catatan pelanggaran hingga hari ini.<br>Terus pertahankan sikap baikmu!</p>
                    </div>
                <?php else : ?>
                    <div class="table-responsive" style="max-height: 280px; overflow-y: auto;">
                        <table class="table table-hover table-sm">
                            <thead class="bg-light sticky-top" style="z-index: 1;">
                                <tr>
                                    <th width="20%">Tanggal</th>
                                    <th>Jenis Pelanggaran</th>
                                    <th width="15%" class="text-center">Poin</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($bk_riwayat as $r) : ?>
                                    <tr>
                                        <td class="align-top py-3">
                                            <i class="mdi mdi-calendar-text text-muted me-1"></i>
                                            <span class="font-weight-bold"><?= date('d/m/y', strtotime($r['tanggal'])) ?></span>
                                        </td>
                                        <td class="align-top py-3">
                                            <div class="text-dark font-weight-bold" style="font-size: 0.95em;"><?= $r['nama_pelanggaran'] ?></div>
                                            <div class="text-muted small mt-1 fst-italic">
                                                <i class="mdi mdi-text-short"></i> "<?= $r['catatan'] ?>"
                                            </div>
                                            <div class="mt-2">
                                                <span class="badge badge-inverse-danger" style="font-size: 10px;">
                                                    <i class="mdi mdi-gavel me-1"></i> Sanksi: <?= $r['tindak_lanjut'] ?>
                                                </span>
                                            </div>
                                        </td>
                                        <td class="align-top text-center py-3">
                                            <span class="badge badge-danger font-weight-bold">+<?= $r['poin'] ?></span>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>

            </div>
        </div>
    </div>
</div>

<hr class="my-5 border-secondary opacity-25">

<div class="row mb-3">
    <div class="col-12">
        <h4 class="card-title text-info font-weight-bold">
            <i class="mdi mdi-chart-bar me-2"></i> Statistik Kehadiran
        </h4>
        <p class="text-muted small">Rekapitulasi absensi semester ini.</p>
    </div>
</div>

<div class="row">
    <div class="col-md-4 stretch-card grid-margin">
        <div class="card bg-gradient-warning card-img-holder text-white shadow-sm">
            <div class="card-body p-3">
                <img src="<?= base_url('assets/purple/images/dashboard/circle.svg') ?>" class="card-img-absolute" alt="circle-image" />
                <h6 class="font-weight-normal mb-2">SAKIT <i class="mdi mdi-hospital float-end mdi-24px"></i></h6>
                <h2 class="mb-0 font-weight-bold"><?= $rekap_absen['S'] ?? 0 ?> <small style="font-size: 14px;">Hari</small></h2>
            </div>
        </div>
    </div>

    <div class="col-md-4 stretch-card grid-margin">
        <div class="card bg-gradient-info card-img-holder text-white shadow-sm">
            <div class="card-body p-3">
                <img src="<?= base_url('assets/purple/images/dashboard/circle.svg') ?>" class="card-img-absolute" alt="circle-image" />
                <h6 class="font-weight-normal mb-2">IZIN <i class="mdi mdi-information-outline float-end mdi-24px"></i></h6>
                <h2 class="mb-0 font-weight-bold"><?= $rekap_absen['I'] ?? 0 ?> <small style="font-size: 14px;">Hari</small></h2>
            </div>
        </div>
    </div>

    <div class="col-md-4 stretch-card grid-margin">
        <div class="card bg-gradient-danger card-img-holder text-white shadow-sm">
            <div class="card-body p-3">
                <img src="<?= base_url('assets/purple/images/dashboard/circle.svg') ?>" class="card-img-absolute" alt="circle-image" />
                <h6 class="font-weight-normal mb-2">ALPHA <i class="mdi mdi-alert-circle float-end mdi-24px"></i></h6>
                <h2 class="mb-0 font-weight-bold"><?= $rekap_absen['A'] ?? 0 ?> <small style="font-size: 14px;">Hari</small></h2>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12 stretch-card grid-margin">
        <div class="card shadow-sm border-0">
            <div class="card-body p-4">
                <h5 class="card-title text-primary mb-3"><i class="mdi mdi-calendar-clock me-2"></i> Rincian Ketidakhadiran (Bulan Ini)</h5>

                <div class="table-responsive">
                    <table class="table table-hover table-bordered">
                        <thead class="bg-light">
                            <tr>
                                <th class="font-weight-bold">Tanggal</th>
                                <th class="text-center font-weight-bold">Status</th>
                                <th class="font-weight-bold">Sesi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($rincian_absen)): ?>
                                <?php foreach ($rincian_absen as $r):
                                    // Logic Badge Warna Absensi
                                    $badge = 'secondary';
                                    $label = $r['status'];
                                    if ($r['status'] == 'S') {
                                        $badge = 'warning';
                                        $label = 'SAKIT';
                                    }
                                    if ($r['status'] == 'I') {
                                        $badge = 'info';
                                        $label = 'IZIN';
                                    }
                                    if ($r['status'] == 'A') {
                                        $badge = 'danger';
                                        $label = 'ALPHA';
                                    }
                                    if ($r['status'] == 'T') {
                                        $badge = 'secondary';
                                        $label = 'TERLAMBAT';
                                    }
                                ?>
                                    <tr>
                                        <td>
                                            <i class="mdi mdi-calendar-blank text-primary me-1"></i>
                                            <?= date('d/m/Y', strtotime($r['tanggal'])) ?>
                                        </td>
                                        <td class="text-center">
                                            <span class="badge badge-<?= $badge ?> w-75"><?= $label ?></span>
                                        </td>
                                        <td>
                                            <span class="text-muted"><?= $r['sesi'] ? 'Sesi ' . $r['sesi'] : '-' ?></span>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="3" class="text-center text-muted py-5">
                                        <div class="mb-2"><i class="mdi mdi-thumb-up-outline text-success mdi-36px"></i></div>
                                        <h6 class="font-weight-bold">Absensi Bersih!</h6>
                                        <span class="small">Tidak ada catatan Sakit/Izin/Alpha bulan ini.</span>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>