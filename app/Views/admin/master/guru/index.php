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

    .mobile-info {
        font-size: 0.75rem;
        color: #6c757d;
        display: block;
        margin-top: 2px;
    }
</style>

<div class="compact-mode">
    <div class="page-header mb-3">
        <h3 class="page-title text-base">
            <span class="page-title-icon bg-gradient-primary text-white me-2"><i class="mdi mdi-teach"></i></span> Data Guru
        </h3>
        <div class="d-flex d-md-none">
            <a href="<?= base_url('admin/master/guru/tambah'); ?>" class="btn btn-gradient-primary btn-sm p-2"><i class="mdi mdi-plus"></i></a>
        </div>
    </div>

    <div class="row">
        <div class="col-12"><?php if (session()->getFlashdata('success')) : ?><div class="alert alert-success alert-dismissible fade show p-2 small" role="alert"><i class="mdi mdi-check-circle me-1"></i><?= session()->getFlashdata('success'); ?><button type="button" class="btn-close p-2 small" data-bs-dismiss="alert" aria-label="Close"></button></div><?php endif; ?></div>
    </div>

    <div class="row">
        <div class="col-12 grid-margin stretch-card">
            <div class="card shadow-sm">
                <div class="card-body p-3">

                    <div class="d-none d-md-flex justify-content-between align-items-center mb-3">
                        <h4 class="card-title mb-0 text-primary">Daftar Pengajar</h4>
                        <div>
                            <a href="<?= base_url('admin/master/guru/export'); ?>" class="btn btn-gradient-danger btn-sm"><i class="mdi mdi-download me-1"></i> Export</a>

                            <a href="<?= base_url('admin/master/guru/downloadTemplate'); ?>" class="btn btn-gradient-success btn-sm"><i class="mdi mdi-file-excel me-1"></i> Template</a>
                            <button type="button" class="btn btn-gradient-info btn-sm" data-bs-toggle="modal" data-bs-target="#modalImport"><i class="mdi mdi-upload me-1"></i> Import</button>
                            <a href="<?= base_url('admin/master/guru/tambah'); ?>" class="btn btn-gradient-primary btn-sm"><i class="mdi mdi-plus me-1"></i> Tambah</a>
                        </div>
                    </div>

                    <div class="d-md-none mb-3 d-flex gap-2">
                        <button type="button" class="btn btn-gradient-info btn-sm flex-fill" data-bs-toggle="modal" data-bs-target="#modalImport"><i class="mdi mdi-upload"></i> Import</button>
                        <a href="<?= base_url('admin/master/guru/export'); ?>" class="btn btn-gradient-danger btn-sm flex-fill"><i class="mdi mdi-download"></i> Export</a>
                    </div>

                    <div class="d-md-none mb-3 d-flex gap-2">
                        <button type="button" class="btn btn-gradient-info btn-sm flex-fill" data-bs-toggle="modal" data-bs-target="#modalImport"><i class="mdi mdi-upload"></i> Import</button>
                        <a href="<?= base_url('admin/master/guru/downloadTemplate'); ?>" class="btn btn-outline-success btn-sm flex-fill"><i class="mdi mdi-file-excel"></i> Template</a>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-hover table-sm" id="dataTable">
                            <thead class="table-light">
                                <tr>
                                    <th width="5%" class="text-center d-none d-md-table-cell">No</th>
                                    <th class="d-none d-md-table-cell">NIP/NIK</th>
                                    <th>Nama Lengkap</th>
                                    <th class="d-none d-md-table-cell">L/P</th>
                                    <th class="d-none d-md-table-cell">Status</th>
                                    <th width="15%" class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $no = 1;
                                foreach ($guru as $g) : ?>
                                    <tr>
                                        <td class="text-center d-none d-md-table-cell"><?= $no++; ?></td>
                                        <td class="d-none d-md-table-cell"><span class="badge badge-gradient-dark py-1"><?= $g['nip']; ?></span></td>
                                        <td>
                                            <span class="font-weight-bold"><?= $g['nama_guru']; ?></span>
                                            <div class="d-md-none mobile-info">
                                                <?= $g['nip'] ?> | <?= $g['jk'] ?> |
                                                <?= (isset($g['username'])) ? '<span class="text-success">Aktif</span>' : '<span class="text-warning">No User</span>' ?>
                                            </div>
                                        </td>
                                        <td class="d-none d-md-table-cell"><span class="badge badge-outline-<?= ($g['jk'] == 'L') ? 'info' : 'danger' ?> py-1"><?= $g['jk'] ?></span></td>
                                        <td class="d-none d-md-table-cell"><?= (isset($g['username'])) ? '<span class="badge badge-success py-1">Aktif</span>' : '<span class="badge badge-warning py-1">No User</span>' ?></td>
                                        <td class="text-center">
                                            <div class="btn-group">
                                                <a href="<?= base_url('admin/master/guru/edit/' . $g['id_guru']); ?>" class="btn btn-inverse-warning btn-sm p-2"><i class="mdi mdi-pencil"></i></a>
                                                <a href="<?= base_url('admin/master/guru/reset/' . $g['id_guru']); ?>" class="btn btn-inverse-info btn-sm p-2" onclick="return confirm('Reset ke NIP?')"><i class="mdi mdi-key-variant"></i></a>
                                                <form action="<?= base_url('admin/master/guru/hapus/' . $g['id_guru']); ?>" method="post" class="d-inline" onsubmit="return confirm('Hapus?');">
                                                    <?= csrf_field(); ?><input type="hidden" name="_method" value="DELETE">
                                                    <button type="submit" class="btn btn-inverse-danger btn-sm p-2"><i class="mdi mdi-delete"></i></button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalImport" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-gradient-info py-2">
                    <h5 class="modal-title text-white text-base"><i class="mdi mdi-file-import me-1"></i>Import Guru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="<?= base_url('admin/master/guru/processImport'); ?>" method="post" enctype="multipart/form-data">
                    <?= csrf_field(); ?>
                    <div class="modal-body">
                        <div class="alert alert-info p-2 small mb-3">Kolom <b>NIP</b> akan jadi Username Login.</div>
                        <input type="file" name="file_excel" class="form-control form-control-sm" required accept=".xls, .xlsx">
                    </div>
                    <div class="modal-footer p-2">
                        <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-gradient-info btn-sm">Upload</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection(); ?>
<?= $this->section('scripts'); ?>
<script>
    $(document).ready(function() {
        $('#dataTable').DataTable({
            "language": {
                "search": "",
                "searchPlaceholder": "Cari Guru...",
                "lengthMenu": "_MENU_",
                "paginate": {
                    "next": ">",
                    "previous": "<"
                }
            },
            "dom": '<"d-flex justify-content-between align-items-center mb-2"f>t<"d-flex justify-content-between align-items-center mt-2"ip>'
        });
    });
</script>
<?= $this->endSection(); ?>