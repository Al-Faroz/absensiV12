<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="page-header">
    <h3 class="page-title">
        <span class="page-title-icon bg-gradient-primary text-white me-2">
            <i class="mdi mdi-calendar-clock"></i>
        </span> Mapping Jadwal Khusus
    </h3>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="#">Mapping</a></li>
            <li class="breadcrumb-item active" aria-current="page">Jadwal Sesi 1 & Akhir</li>
        </ol>
    </nav>
</div>

<div class="row">
    <div class="col-md-4 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title"><i class="mdi mdi-clock"></i> Setting Waktu</h4>
                <p class="card-description small"> Waktu aktif fitur otomatis </p>

                <form action="<?= base_url('admin/mapping/jadwal-khusus/simpan-waktu') ?>" method="post">
                    <div class="form-group bg-light p-3 rounded border">
                        <label class="font-weight-bold text-primary mb-2">SESI 1 (Jam Pertama)</label>
                        <div class="row">
                            <div class="col-6">
                                <small class="text-muted">Mulai</small>
                                <input type="time" name="sesi_1_mulai" class="form-control form-control-sm" value="<?= $waktu['sesi_1_mulai'] ?? '06:00' ?>" required>
                            </div>
                            <div class="col-6">
                                <small class="text-muted">Selesai</small>
                                <input type="time" name="sesi_1_selesai" class="form-control form-control-sm" value="<?= $waktu['sesi_1_selesai'] ?? '08:00' ?>" required>
                            </div>
                        </div>
                    </div>

                    <div class="form-group bg-light p-3 rounded border">
                        <label class="font-weight-bold text-danger mb-2">SESI 2 (Jam Terakhir)</label>
                        <div class="row">
                            <div class="col-6">
                                <small class="text-muted">Mulai</small>
                                <input type="time" name="sesi_2_mulai" class="form-control form-control-sm" value="<?= $waktu['sesi_2_mulai'] ?? '13:00' ?>" required>
                            </div>
                            <div class="col-6">
                                <small class="text-muted">Selesai</small>
                                <input type="time" name="sesi_2_selesai" class="form-control form-control-sm" value="<?= $waktu['sesi_2_selesai'] ?? '16:00' ?>" required>
                            </div>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-gradient-primary w-100 btn-sm">Simpan Pengaturan</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-8 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h4 class="card-title mb-0"><i class="mdi mdi-table-large"></i> Data Jadwal</h4>
                    <button type="button" class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#modalImport">
                        <i class="mdi mdi-file-excel"></i> Import Excel
                    </button>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover table-striped table-datatable">
                        <thead>
                            <tr>
                                <th>Hari</th>
                                <th>Sesi</th>
                                <th>Guru</th>
                                <th>Kelas</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($jadwal as $j): ?>
                                <tr>
                                    <td>
                                        <?php
                                        $badges = [
                                            'Senin' => 'primary',
                                            'Selasa' => 'secondary',
                                            'Rabu' => 'success',
                                            'Kamis' => 'danger',
                                            'Sabtu' => 'warning',
                                            'Minggu' => 'info'
                                        ];
                                        $bg = $badges[$j['hari']] ?? 'dark';
                                        ?>
                                        <span class="badge badge-<?= $bg ?>"><?= $j['hari'] ?></span>
                                    </td>
                                    <td>
                                        <?= ($j['sesi'] == '1') ? '<span class="text-primary font-weight-bold">AWAL</span>' : '<span class="text-danger font-weight-bold">AKHIR</span>' ?>
                                    </td>
                                    <td><?= $j['nama_guru'] ?></td>
                                    <td><?= $j['nama_kelas'] ?></td>
                                    <td>
                                        <a href="<?= base_url('admin/mapping/jadwal-khusus/hapus/' . $j['id_jadwal']) ?>" onclick="return confirm('Hapus jadwal ini?')" class="btn btn-inverse-danger btn-sm p-2">
                                            <i class="mdi mdi-delete"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <?php if (count($jadwal) > 0): ?>
                    <div class="mt-3">
                        <a href="<?= base_url('admin/mapping/jadwal-khusus/reset') ?>" onclick="return confirm('Yakin ingin MENGHAPUS SEMUA data jadwal periode ini?')" class="text-danger small">
                            <i class="mdi mdi-delete-forever"></i> Reset Semua Data
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalImport" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Import Jadwal Excel</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="<?= base_url('admin/mapping/jadwal-khusus/import') ?>" method="post" enctype="multipart/form-data">
                <div class="modal-body">
                    <div class="alert alert-info small">
                        Pastikan format sesuai template.
                        <a href="<?= base_url('admin/mapping/jadwal-khusus/template') ?>" class="font-weight-bold text-decoration-none">Download Template</a>
                    </div>

                    <div class="form-group mb-3">
                        <label>File Excel (.xlsx)</label>
                        <input type="file" name="file_excel" class="form-control" accept=".xlsx" required>
                    </div>

                    <div class="form-check form-check-flat form-check-primary">
                        <label class="form-check-label">
                            <input type="checkbox" class="form-check-input" name="reset_data" value="1" checked>
                            Hapus data lama sebelum import? (Reset)
                        </label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Proses Import</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?= $this->endSection() ?>