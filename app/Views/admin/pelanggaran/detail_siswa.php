<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="page-header">
    <h3 class="page-title">
        <span class="page-title-icon bg-gradient-danger text-white me-2">
            <i class="mdi mdi-clipboard-alert"></i>
        </span> Riwayat Pelanggaran
    </h3>
    <nav aria-label="breadcrumb">
        <a href="<?= base_url('admin/pelanggaran') ?>" class="btn btn-secondary btn-sm"><i class="mdi mdi-arrow-left"></i> Kembali</a>
    </nav>
</div>

<div class="row">
    <div class="col-md-4 mb-4">
        <div class="card shadow-sm">
            <div class="card-body text-center">
                <?php
                // Tentukan Warna Status berdasarkan Poin
                $bg_status = 'bg-success';
                $lbl_status = 'AMAN';
                if ($total_poin >= 100) {
                    $bg_status = 'bg-danger';
                    $lbl_status = 'DO / SKORS';
                } elseif ($total_poin >= 50) {
                    $bg_status = 'bg-danger';
                    $lbl_status = 'SP 1 (SURAT PERINGATAN)';
                } elseif ($total_poin >= 20) {
                    $bg_status = 'bg-warning';
                    $lbl_status = 'PEMBINAAN';
                }
                ?>

                <div class="mb-3">
                    <div class="avatar-char bg-gradient-primary text-white rounded-circle mx-auto d-flex align-items-center justify-content-center" style="width:80px; height:80px; font-size:32px; font-weight:bold;">
                        <?= substr($siswa['nama_lengkap'], 0, 1) ?>
                    </div>
                </div>

                <h4 class="font-weight-bold"><?= $siswa['nama_lengkap'] ?></h4>
                <p class="text-muted mb-1"><?= $siswa['nis_lokal'] ?></p>
                <p class="badge bg-light text-dark border">Kelas <?= $siswa['nama_kelas'] ?? '-' ?></p>

                <div class="card bg-light border-0 p-3 mb-3 mt-3">
                    <h2 class="text-danger font-weight-bold mb-0"><?= $total_poin ?></h2>
                    <small class="text-muted">Total Poin Pelanggaran</small>
                </div>

                <span class="badge <?= $bg_status ?> w-100 p-3 mb-3" style="font-size: 14px;"><?= $lbl_status ?></span>

                <hr>
                <a href="<?= base_url('admin/pelanggaran/export/' . $siswa['id_siswa']) ?>" class="btn btn-outline-success w-100">
                    <i class="mdi mdi-file-excel"></i> DOWNLOAD RAPORT
                </a>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-body">
                <h4 class="card-title text-primary"><i class="mdi mdi-history"></i> Detail Kasus</h4>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="bg-light">
                            <tr>
                                <th>Tanggal</th>
                                <th>Pelanggaran</th>
                                <th class="text-center">Poin</th>
                                <th>Tindak Lanjut</th>
                                <th>Opsi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($riwayat)): ?>
                                <tr>
                                    <td colspan="5" class="text-center py-5">
                                        <i class="mdi mdi-check-decagram mdi-48px text-success"></i>
                                        <h5 class="mt-3 text-muted">Tidak ada catatan pelanggaran.</h5>
                                        <small>Siswa ini bersih dari catatan kedisiplinan.</small>
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($riwayat as $r): ?>
                                    <tr>
                                        <td><?= date('d/m/Y', strtotime($r['tanggal'])) ?></td>
                                        <td>
                                            <span class="font-weight-bold text-dark"><?= $r['nama_pelanggaran'] ?></span><br>
                                            <small class="text-muted"><i class="mdi mdi-text"></i> "<?= $r['catatan'] ?>"</small><br>
                                            <small class="text-info" style="font-size: 10px;">Pencatat: <?= $r['pencatat'] ?? 'Admin' ?></small>
                                        </td>
                                        <td class="text-center">
                                            <span class="badge badge-danger" style="font-size: 14px;">+<?= $r['poin'] ?></span>
                                        </td>
                                        <td>
                                            <div class="text-wrap" style="min-width: 150px;">
                                                <i class="mdi mdi-gavel text-warning"></i> <?= $r['tindak_lanjut'] ?>
                                            </div>
                                        </td>
                                        <td>
                                            <a href="<?= base_url('admin/pelanggaran/hapus/' . $r['id_kasus']) ?>" class="btn btn-sm btn-inverse-danger" onclick="return confirm('Hapus data ini? Poin akan berkurang otomatis.')" title="Hapus Kasus">
                                                <i class="mdi mdi-delete"></i>
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>