<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="page-header mb-4">
    <h3 class="page-title">
        <span class="page-title-icon bg-gradient-danger text-white me-2">
            <i class="mdi mdi-alert-circle"></i>
        </span> Buku Saku Digital (BK)
    </h3>
</div>

<?php if (session()->getFlashdata('success')) : ?>
    <div class="alert alert-success"><i class="mdi mdi-check"></i> <?= session()->getFlashdata('success'); ?></div>
<?php endif; ?>
<?php if (session()->getFlashdata('error')) : ?>
    <div class="alert alert-danger"><i class="mdi mdi-alert"></i> <?= session()->getFlashdata('error'); ?></div>
<?php endif; ?>

<div class="row">
    <div class="col-md-5">

        <div class="card shadow-sm mb-4">
            <div class="card-body">
                <h4 class="card-title text-danger"><i class="mdi mdi-pen-plus"></i> Input Pelanggaran</h4>
                <p class="card-description small">Catat pelanggaran siswa di sini.</p>

                <form action="<?= base_url('admin/pelanggaran/simpan') ?>" method="post">
                    <?= csrf_field() ?>

                    <div class="form-group mb-3">
                        <label class="font-weight-bold">Cari Siswa</label>
                        <select class="form-control" id="cari_siswa" name="id_siswa" style="width: 100%;" required></select>
                        <small class="text-muted">Ketik Nama atau NIS siswa...</small>
                    </div>

                    <div class="form-group mb-3">
                        <label class="font-weight-bold">Tanggal Kejadian</label>
                        <input type="date" name="tanggal" class="form-control" value="<?= $tgl_skrg ?>" required>
                    </div>

                    <div class="form-group mb-3">
                        <label class="font-weight-bold">Jenis Pelanggaran</label>
                        <select class="form-select" name="id_jenis" required>
                            <option value="">-- Pilih Pelanggaran --</option>
                            <?php
                            $curr_cat = '';
                            foreach ($pelanggaran as $p):
                                if ($curr_cat != $p['kategori']) {
                                    if ($curr_cat != '') echo '</optgroup>';
                                    echo '<optgroup label="' . $p['kategori'] . '">';
                                    $curr_cat = $p['kategori'];
                                }
                            ?>
                                <option value="<?= $p['id_jenis'] ?>">
                                    [<?= $p['poin'] ?> Poin] <?= $p['nama_pelanggaran'] ?>
                                </option>
                            <?php endforeach;
                            echo '</optgroup>'; ?>
                        </select>
                    </div>

                    <div class="form-group mb-3">
                        <label class="font-weight-bold">Catatan Detail (Kronologi)</label>
                        <textarea class="form-control" name="catatan" rows="3" placeholder="Contoh: Merokok di warung belakang sekolah jam istirahat ke-2..."></textarea>
                    </div>

                    <div class="form-group mb-4">
                        <label class="font-weight-bold text-success">Tindak Lanjut / Sanksi Langsung</label>
                        <input type="text" name="tindak_lanjut" class="form-control border-success" placeholder="Contoh: Ditegur lisan, Sita HP, Panggil Wali Kelas..." required>
                    </div>

                    <button type="submit" class="btn btn-gradient-danger w-100 btn-lg font-weight-bold">
                        <i class="mdi mdi-content-save"></i> SIMPAN KASUS
                    </button>
                </form>
            </div>
        </div>

        <div class="card shadow-sm">
            <div class="card-body">
                <h4 class="card-title text-info"><i class="mdi mdi-magnify"></i> Cari & Export Data</h4>

                <form action="<?= base_url('admin/pelanggaran/cari_redirect') ?>" method="post">
                    <?= csrf_field() ?>
                    <div class="form-group mb-3">
                        <label>Lihat Riwayat Siswa</label>
                        <select class="form-control" id="cari_siswa_history" name="id_siswa_cari" style="width: 100%;" required></select>
                    </div>
                    <button type="submit" class="btn btn-info btn-sm w-100 mb-3">
                        <i class="mdi mdi-account-search"></i> LIHAT DETAIL SISWA
                    </button>
                </form>

                <hr>

                <label>Rekapitulasi Data</label>
                <a href="<?= base_url('admin/pelanggaran/export') ?>" class="btn btn-success btn-sm w-100">
                    <i class="mdi mdi-file-excel"></i> EXPORT SEMUA DATA (EXCEL)
                </a>
            </div>
        </div>

    </div>

    <div class="col-md-7">

        <div class="card bg-gradient-warning mb-4 shadow text-white">
            <div class="card-body p-3">
                <h5 class="font-weight-bold mb-3"><i class="mdi mdi-star-circle"></i> Top 5 Siswa Poin Tertinggi</h5>
                <div class="table-responsive">
                    <table class="table table-borderless table-sm text-white mb-0">
                        <thead>
                            <tr class="border-bottom border-light">
                                <th>Nama Siswa</th>
                                <th>Kelas</th>
                                <th class="text-end">Total Poin</th>
                                <th class="text-end">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($top_siswa)): ?>
                                <tr>
                                    <td colspan="4" class="text-center">Belum ada data pelanggaran.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($top_siswa as $top):
                                    // Logic Status SP (Hardcoded)
                                    $status = '<span class="badge badge-success">Aman</span>';
                                    if ($top['total_poin'] >= 100) $status = '<span class="badge badge-danger">DO/Skors</span>';
                                    elseif ($top['total_poin'] >= 50) $status = '<span class="badge badge-danger">SP 1</span>';
                                    elseif ($top['total_poin'] >= 20) $status = '<span class="badge badge-warning">Pembinaan</span>';
                                ?>
                                    <tr>
                                        <td class="font-weight-bold"><?= $top['nama_lengkap'] ?></td>
                                        <td><?= $top['nama_kelas'] ?></td>
                                        <td class="text-end font-weight-bold" style="font-size: 1.1em;"><?= $top['total_poin'] ?></td>
                                        <td class="text-end"><?= $status ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="card shadow-sm">
            <div class="card-body">
                <h4 class="card-title text-primary"><i class="mdi mdi-history"></i> Kasus Hari Ini (<?= date('d-m-Y') ?>)</h4>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="bg-light">
                            <tr>
                                <th>Jam</th>
                                <th>Siswa</th>
                                <th>Pelanggaran</th>
                                <th>Poin</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($kasus_harian)): ?>
                                <tr>
                                    <td colspan="5" class="text-center py-4 text-muted">
                                        <i class="mdi mdi-check-circle mdi-36px"></i><br>
                                        Belum ada pelanggaran tercatat hari ini.
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($kasus_harian as $k): ?>
                                    <tr>
                                        <td><?= date('H:i', strtotime($k['created_at'])) ?></td>
                                        <td>
                                            <div class="font-weight-bold"><?= $k['nama_lengkap'] ?></div>
                                            <small class="text-muted"><?= $k['nama_kelas'] ?></small>
                                        </td>
                                        <td>
                                            <div class="text-danger"><?= $k['nama_pelanggaran'] ?></div>
                                            <small class="text-muted">"<?= substr($k['catatan'], 0, 30) ?>..."</small>
                                        </td>
                                        <td><span class="badge badge-danger">+<?= $k['poin'] ?></span></td>
                                        <td>
                                            <a href="<?= base_url('admin/pelanggaran/hapus/' . $k['id_kasus']) ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Hapus kasus ini?')"><i class="mdi mdi-delete"></i></a>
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

<?= $this->section('scripts') ?>
<script>
    $(document).ready(function() {
        // Konfigurasi Select2 Umum
        var select2Config = {
            theme: 'bootstrap-5',
            placeholder: 'Ketik Nama / NIS Siswa...',
            minimumInputLength: 3,
            allowClear: true,
            ajax: {
                url: '<?= base_url("admin/pelanggaran/ajax_cari_siswa") ?>',
                dataType: 'json',
                delay: 250,
                data: function(params) {
                    return {
                        q: params.term
                    };
                },
                processResults: function(data) {
                    return {
                        results: data.results
                    };
                },
                cache: true
            }
        };

        // Terapkan Select2 pada kedua dropdown
        $('#cari_siswa').select2(select2Config);
        $('#cari_siswa_history').select2(select2Config);
    });
</script>
<?= $this->endSection() ?>