<?= $this->extend('layout/main'); ?>

<?= $this->section('content'); ?>

<style>
    .compact-mode {
        font-size: 0.875rem;
    }

    .compact-mode .btn {
        font-size: 0.812rem;
    }

    .table-sm td,
    .table-sm th {
        padding: 0.5rem 0.5rem;
        vertical-align: middle;
    }
</style>

<div class="compact-mode">

    <div class="page-header mb-3">
        <h3 class="page-title text-base">
            <span class="page-title-icon bg-gradient-primary text-white me-2">
                <i class="mdi mdi-account-star"></i>
            </span> Wali Kelas
        </h3>
        <span class="badge badge-gradient-success p-2 shadow-sm">
            <i class="mdi mdi-calendar-check me-1"></i>
            <?= $ta_aktif['tahun']; ?> (<?= $ta_aktif['semester']; ?>)
        </span>
    </div>

    <div class="row">
        <div class="col-12"><?php if (session()->getFlashdata('success')) : ?><div class="alert alert-success alert-dismissible fade show p-2 small" role="alert"><i class="mdi mdi-check-circle me-1"></i><?= session()->getFlashdata('success'); ?><button type="button" class="btn-close p-2 small" data-bs-dismiss="alert" aria-label="Close"></button></div><?php endif; ?></div>
    </div>

    <div class="card shadow-sm">
        <div class="card-body p-3">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="card-title mb-0 text-dark">Daftar Penugasan</h6>

                <button type="button" class="btn btn-gradient-primary btn-sm btn-icon-text shadow-sm" data-bs-toggle="modal" data-bs-target="#modalTambah">
                    <i class="mdi mdi-plus-circle btn-icon-prepend"></i> Set Walas
                </button>
            </div>

            <div class="table-responsive">
                <table class="table table-hover table-sm table-striped" id="tableWali">
                    <thead class="table-light">
                        <tr>
                            <th width="5%" class="text-center d-none d-md-table-cell">No</th>
                            <th width="20%">Kelas</th>
                            <th>Guru Wali Kelas</th>
                            <th width="15%" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1;
                        foreach ($mapping as $m) : ?>
                            <tr>
                                <td class="text-center d-none d-md-table-cell"><?= $no++; ?></td>
                                <td>
                                    <span class="badge badge-outline-primary font-weight-bold">
                                        <?= $m['nama_kelas']; ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <i class="mdi mdi-account-tie text-muted me-2 d-none d-md-block"></i>
                                        <div>
                                            <span class="font-weight-bold d-block text-truncate" style="max-width: 200px;">
                                                <?= $m['nama_guru']; ?>
                                            </span>
                                            <small class="text-muted" style="font-size: 0.75rem;">
                                                NIP. <?= $m['nip']; ?>
                                            </small>
                                        </div>
                                    </div>
                                </td>
                                <td class="text-center">
                                    <a href="<?= base_url('admin/mapping/wali-kelas/hapus/' . $m['id_mapping_wali']); ?>"
                                        class="btn btn-inverse-danger btn-sm p-2"
                                        onclick="return confirm('Lepas jabatan <?= $m['nama_guru']; ?> dari kelas <?= $m['nama_kelas']; ?>?')"
                                        title="Lepas Jabatan">
                                        <i class="mdi mdi-link-variant-off"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalTambah" tabindex="-1" aria-labelledby="modalTambahLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form action="<?= base_url('admin/mapping/wali-kelas/store'); ?>" method="post">
                <?= csrf_field(); ?>
                <input type="hidden" name="id_ta" value="<?= $ta_aktif['id_tahun']; ?>">

                <div class="modal-header bg-gradient-primary py-2">
                    <h5 class="modal-title text-white text-base" id="modalTambahLabel">
                        <i class="mdi mdi-account-star me-2"></i>Set Wali Kelas Baru
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body">
                    <div class="alert alert-info p-2 small mb-3">
                        <i class="mdi mdi-information me-1"></i>
                        Hanya menampilkan <b>Kelas Kosong</b> & <b>Guru Non-Job</b> di tahun ini.
                    </div>

                    <div class="form-group mb-3">
                        <label class="form-label small font-weight-bold">Pilih Kelas Kosong</label>
                        <select name="id_kelas" class="form-select form-select-sm" required>
                            <option value="">-- Pilih Kelas --</option>
                            <?php foreach ($kelas as $k) : ?>
                                <option value="<?= $k['id_kelas']; ?>"><?= $k['nama_kelas']; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group mb-3">
                        <label class="form-label small font-weight-bold">Pilih Guru (Calon Walas)</label>
                        <select name="id_guru" class="form-select form-select-sm" required>
                            <option value="">-- Pilih Guru --</option>
                            <?php foreach ($guru as $g) : ?>
                                <option value="<?= $g['id_guru']; ?>"><?= $g['nama_guru']; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="modal-footer p-2 bg-light">
                    <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-gradient-primary btn-sm px-4">
                        <i class="mdi mdi-content-save me-1"></i> Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?= $this->endSection(); ?>

<?= $this->section('scripts'); ?>
<script>
    $(document).ready(function() {
        if ($.fn.DataTable) {
            $('#tableWali').DataTable({
                "language": {
                    "search": "",
                    "searchPlaceholder": "Cari Walas...",
                    "lengthMenu": "_MENU_",
                    "paginate": {
                        "next": ">",
                        "previous": "<"
                    }
                },
                "dom": 'ftp', // Bersih tanpa 'Show Entries' text
                "pageLength": 10,
                "columnDefs": [{
                    "orderable": false,
                    "targets": 3
                }]
            });
        }
    });
</script>
<?= $this->endSection(); ?>