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
                <i class="mdi mdi-account-key"></i>
            </span> Manajemen User
        </h3>
        <p class="mb-0 text-muted small d-none d-md-block">Kelola akun Admin & Operator sekolah.</p>
    </div>

    <div class="row">
        <div class="col-12"><?php if (session()->getFlashdata('success')) : ?><div class="alert alert-success alert-dismissible fade show p-2 small" role="alert"><i class="mdi mdi-check-circle me-1"></i><?= session()->getFlashdata('success'); ?><button type="button" class="btn-close p-2 small" data-bs-dismiss="alert" aria-label="Close"></button></div><?php endif; ?></div>
    </div>

    <div class="card shadow-sm">
        <div class="card-body p-3">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="card-title mb-0 text-dark">Daftar Pengguna</h6>

                <button type="button" class="btn btn-gradient-primary btn-sm btn-icon-text shadow-sm" data-bs-toggle="modal" data-bs-target="#modalTambah">
                    <i class="mdi mdi-account-plus btn-icon-prepend"></i> Tambah User
                </button>
            </div>

            <div class="table-responsive">
                <table class="table table-hover table-sm table-striped" id="tableUser">
                    <thead class="table-light">
                        <tr>
                            <th width="5%" class="text-center d-none d-md-table-cell">No</th>
                            <th>Nama User / Role</th>
                            <th class="d-none d-md-table-cell">Username</th>
                            <th class="text-center">Status</th>
                            <th width="15%" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1;
                        foreach ($users as $u) : ?>
                            <tr>
                                <td class="text-center d-none d-md-table-cell"><?= $no++ ?></td>
                                <td>
                                    <span class="font-weight-bold d-block text-truncate" style="max-width: 200px;">
                                        <?= $u['nama_user'] ?>
                                    </span>

                                    <span class="badge badge-outline-<?= ($u['role'] == 'admin') ? 'danger' : 'info' ?> mt-1">
                                        <?= strtoupper($u['role']) ?>
                                    </span>

                                    <small class="text-muted d-block d-md-none mt-1">
                                        Login: <?= $u['username'] ?>
                                    </small>
                                </td>
                                <td class="d-none d-md-table-cell">
                                    <code><?= $u['username'] ?></code>
                                </td>
                                <td class="text-center">
                                    <?php if ($u['is_active'] == 1): ?>
                                        <span class="badge badge-gradient-success py-1">AKTIF</span>
                                    <?php else: ?>
                                        <span class="badge badge-gradient-danger py-1">BLOKIR</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center">
                                    <div class="btn-group">
                                        <button class="btn btn-inverse-warning btn-sm p-2 btn-edit"
                                            data-id="<?= $u['id_user'] ?>"
                                            data-nama="<?= $u['nama_user'] ?>"
                                            data-user="<?= $u['username'] ?>"
                                            data-active="<?= $u['is_active'] ?>"
                                            title="Edit / Reset">
                                            <i class="mdi mdi-pencil"></i>
                                        </button>

                                        <?php if ($u['id_user'] != 1 && $u['id_user'] != session()->get('id_user')): ?>
                                            <a href="<?= base_url('admin/users/delete/' . $u['id_user']) ?>"
                                                class="btn btn-inverse-danger btn-sm p-2"
                                                onclick="return confirm('Hapus permanen operator ini?')"
                                                title="Hapus">
                                                <i class="mdi mdi-delete"></i>
                                            </a>
                                        <?php endif; ?>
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

<div class="modal fade" id="modalTambah" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form action="<?= base_url('admin/users/store') ?>" method="post">
                <?= csrf_field(); ?>
                <div class="modal-header bg-gradient-primary py-2">
                    <h5 class="modal-title text-white text-base">
                        <i class="mdi mdi-account-plus me-2"></i>Tambah Operator
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="form-group mb-3">
                        <label class="form-label small font-weight-bold">Nama Lengkap</label>
                        <input type="text" name="nama_user" class="form-control form-control-sm" placeholder="Misal: Staff TU" required>
                    </div>
                    <div class="form-group mb-3">
                        <label class="form-label small font-weight-bold">Username</label>
                        <input type="text" name="username" class="form-control form-control-sm" placeholder="Tanpa spasi" required>
                    </div>
                    <div class="form-group mb-3">
                        <label class="form-label small font-weight-bold">Password Default</label>
                        <input type="text" name="password" class="form-control form-control-sm bg-light" value="123456" readonly>
                        <small class="text-muted text-small">Password awal: 123456</small>
                    </div>
                    <div class="form-group mb-3">
                        <label class="form-label small font-weight-bold">Role / Hak Akses</label>
                        <select name="role" class="form-select form-select-sm">
                            <option value="operator">OPERATOR (Biasa)</option>
                            <option value="admin">ADMIN (Full Akses)</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer p-2 bg-light">
                    <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-gradient-primary btn-sm px-4">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="modalEdit" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form action="<?= base_url('admin/users/update') ?>" method="post">
                <?= csrf_field(); ?>
                <input type="hidden" name="id_user" id="edit_id">

                <div class="modal-header bg-gradient-warning py-2">
                    <h5 class="modal-title text-white text-base">
                        <i class="mdi mdi-account-edit me-2"></i>Edit User
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body">
                    <div class="form-group mb-3">
                        <label class="form-label small font-weight-bold">Nama User</label>
                        <input type="text" name="nama_user" id="edit_nama" class="form-control form-control-sm" required>
                    </div>

                    <div class="form-group mb-3">
                        <label class="form-label small font-weight-bold">Username</label>
                        <input type="text" id="edit_user" class="form-control form-control-sm bg-light" readonly>
                        <small class="text-muted text-small">Username permanen.</small>
                    </div>

                    <div class="p-3 bg-light border border-danger rounded mb-3">
                        <label class="text-danger small font-weight-bold mb-1"><i class="mdi mdi-key me-1"></i>Reset Password</label>
                        <input type="text" name="password" class="form-control form-control-sm" placeholder="Isi JIKA ingin ganti password...">
                        <small class="text-muted text-small">Biarkan kosong jika tidak ingin merubah password.</small>
                    </div>

                    <div class="form-group mb-3">
                        <label class="form-label small font-weight-bold">Status Akun</label>
                        <select name="is_active" id="edit_active" class="form-select form-select-sm">
                            <option value="1">AKTIF (Bisa Login)</option>
                            <option value="0">BLOKIR (Dilarang Login)</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer p-2 bg-light">
                    <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-gradient-warning btn-sm px-4">Update</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?= $this->endSection(); ?>

<?= $this->section('scripts'); ?>
<script>
    $(document).ready(function() {
        // DATATABLE
        if ($.fn.DataTable) {
            $('#tableUser').DataTable({
                "language": {
                    "search": "",
                    "searchPlaceholder": "Cari User...",
                    "lengthMenu": "_MENU_",
                    "paginate": {
                        "next": ">",
                        "previous": "<"
                    }
                },
                "dom": 'ftp',
                "pageLength": 10
            });
        }

        // LOGIC EDIT (Mengisi Modal)
        $(document).on('click', '.btn-edit', function() {
            var id = $(this).data('id');
            var nama = $(this).data('nama');
            var user = $(this).data('user');
            var active = $(this).data('active');

            $('#edit_id').val(id);
            $('#edit_nama').val(nama);
            $('#edit_user').val(user);
            $('#edit_active').val(active).trigger('change');

            // Buka Modal (BS5)
            var myModal = new bootstrap.Modal(document.getElementById('modalEdit'));
            myModal.show();
        });
    });
</script>
<?= $this->endSection(); ?>