<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<style>
    .compact-mode {
        font-size: 0.875rem;
    }

    .table-sm td,
    .table-sm th {
        padding: 0.5rem 0.5rem;
        vertical-align: middle;
    }

    /* STYLE UNTUK ROLE SELECTION (CHIPS) */
    .role-checkbox {
        display: none;
    }

    /* Sembunyikan checkbox asli */
    .role-label {
        cursor: pointer;
        padding: 6px 12px;
        border: 1px solid #ddd;
        border-radius: 20px;
        background-color: #fff;
        font-size: 0.75rem;
        transition: all 0.2s;
        display: inline-block;
        margin-right: 5px;
        margin-bottom: 5px;
        color: #666;
    }

    /* Saat dicentang / aktif */
    .role-checkbox:checked+.role-label {
        background: linear-gradient(to right, #da8cff, #9a55ff);
        color: white;
        border-color: #9a55ff;
        box-shadow: 0 2px 5px rgba(154, 85, 255, 0.4);
    }

    /* Indikator Submenu di Tabel */
    .indent-menu {
        padding-left: 25px !important;
        position: relative;
    }

    .indent-menu::before {
        content: '';
        position: absolute;
        left: 10px;
        top: 50%;
        width: 10px;
        height: 1px;
        background: #ccc;
    }

    .is-header td {
        background-color: #f8f9fa;
        font-weight: bold;
        color: #888;
        letter-spacing: 1px;
    }
</style>

<div class="compact-mode">

    <div class="page-header mb-3">
        <h3 class="page-title text-base">
            <span class="page-title-icon bg-gradient-primary text-white me-2">
                <i class="mdi mdi-view-list"></i>
            </span> Manajemen Sidebar
        </h3>
        <p class="mb-0 text-muted small d-none d-md-block">Atur struktur menu dan hak akses pengguna.</p>
    </div>

    <div class="row">
        <div class="col-12"><?php if (session()->getFlashdata('success')) : ?><div class="alert alert-success alert-dismissible fade show p-2 small" role="alert"><i class="mdi mdi-check-circle me-1"></i><?= session()->getFlashdata('success'); ?><button type="button" class="btn-close p-2 small" data-bs-dismiss="alert" aria-label="Close"></button></div><?php endif; ?></div>
    </div>

    <div class="card shadow-sm">
        <div class="card-body p-3">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="card-title mb-0 text-dark">Struktur Menu</h6>
                <button class="btn btn-gradient-primary btn-sm btn-icon-text shadow-sm" onclick="resetForm()" data-bs-toggle="modal" data-bs-target="#modalMenu">
                    <i class="mdi mdi-plus-circle btn-icon-prepend"></i> Tambah Menu
                </button>
            </div>

            <div class="table-responsive">
                <table class="table table-hover table-sm" id="tableMenu">
                    <thead class="table-light">
                        <tr>
                            <th width="5%" class="text-center">No</th>
                            <th>Label Menu</th>
                            <th class="d-none d-md-table-cell">URL</th>
                            <th width="5%" class="text-center d-none d-md-table-cell">Urut</th>
                            <th>Akses Role</th>
                            <th width="5%" class="text-center">Sts</th>
                            <th width="10%" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1;
                        foreach ($menus as $m) :
                            $isHeader = ($m['type'] == 'header');
                            $isSub = ($m['parent_id'] != 0);
                        ?>
                            <tr class="<?= $isHeader ? 'is-header' : '' ?>">
                                <td class="text-center small text-muted"><?= $no++ ?></td>

                                <td class="<?= $isSub ? 'indent-menu' : '' ?>">
                                    <?php if ($isHeader): ?>
                                        <span class="text-uppercase small">--- <?= $m['title'] ?> ---</span>
                                    <?php else: ?>
                                        <i class="<?= $m['icon'] ?> text-primary me-2"></i>
                                        <span class="font-weight-bold text-dark"><?= $m['title'] ?></span>
                                    <?php endif; ?>
                                </td>

                                <td class="d-none d-md-table-cell small text-muted"><?= $m['url'] ?></td>
                                <td class="text-center d-none d-md-table-cell small"><?= $m['urutan'] ?></td>

                                <td>
                                    <?php if (!empty($m['roles'])): ?>
                                        <?php foreach ($m['roles'] as $role): ?>
                                            <span class="badge badge-outline-secondary" style="font-size: 0.6rem; padding: 2px 4px;"><?= substr($role, 0, 3) ?></span>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <span class="text-muted small">-</span>
                                    <?php endif; ?>
                                </td>

                                <td class="text-center">
                                    <?php if ($m['is_active']): ?>
                                        <i class="mdi mdi-check-circle text-success" style="font-size: 1.1rem;" title="Aktif"></i>
                                    <?php else: ?>
                                        <i class="mdi mdi-close-circle text-muted" style="font-size: 1.1rem;" title="Non-Aktif"></i>
                                    <?php endif; ?>
                                </td>

                                <td class="text-center">
                                    <button class="btn btn-inverse-warning btn-sm p-1" onclick='editMenu(<?= json_encode($m) ?>)' data-bs-toggle="modal" data-bs-target="#modalMenu">
                                        <i class="mdi mdi-pencil"></i>
                                    </button>
                                    <a href="<?= base_url('admin/settings/menu/hapus/' . $m['id']) ?>" class="btn btn-inverse-danger btn-sm p-1" onclick="return confirm('Hapus menu ini?')">
                                        <i class="mdi mdi-delete"></i>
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

<div class="modal fade" id="modalMenu" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form action="<?= base_url('admin/settings/menu/simpan') ?>" method="post">
                <?= csrf_field() ?>
                <input type="hidden" name="id" id="id">

                <div class="modal-header bg-gradient-primary py-3">
                    <h5 class="modal-title text-white text-base" id="modalTitle">
                        <i class="mdi mdi-shape-plus me-2"></i>Form Menu
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body pt-4">

                    <h6 class="text-muted text-uppercase mb-3" style="font-size: 0.7rem; font-weight: bold; letter-spacing: 1px;">Konfigurasi Dasar</h6>

                    <div class="row">
                        <div class="col-md-8 mb-3">
                            <label class="form-label small font-weight-bold">Label Menu</label>
                            <input type="text" name="title" id="title" class="form-control form-control-sm" placeholder="Contoh: Data Siswa" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label small font-weight-bold">Urutan</label>
                            <input type="number" name="urutan" id="urutan" class="form-control form-control-sm" value="1">
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label small font-weight-bold">Tipe Menu</label>
                            <select name="type" id="type" class="form-select form-select-sm">
                                <option value="item">Item Link</option>
                                <option value="header">Header (Pemisah)</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label small font-weight-bold">Parent (Induk)</label>
                            <select name="parent_id" id="parent_id" class="form-select form-select-sm">
                                <option value="0">ROOT (Menu Utama)</option>
                                <?php foreach ($parents as $p): ?>
                                    <option value="<?= $p['id'] ?>"><?= $p['title'] ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div class="form-group mb-3">
                        <label class="form-label small font-weight-bold">URL / Route</label>
                        <div class="input-group input-group-sm">
                            <span class="input-group-text bg-light">base_url/</span>
                            <input type="text" name="url" id="url" class="form-control" placeholder="admin/siswa">
                        </div>
                    </div>

                    <div class="form-group mb-4">
                        <label class="form-label small font-weight-bold">Icon Class</label>
                        <div class="input-group input-group-sm">
                            <span class="input-group-text"><i class="mdi mdi-star-outline"></i></span>
                            <input type="text" name="icon" id="icon" class="form-control" placeholder="mdi mdi-home">
                        </div>
                        <small class="text-muted" style="font-size: 0.65rem;">Gunakan class dari MDI atau FontAwesome.</small>
                    </div>

                    <div class="border-top pt-3">
                        <h6 class="text-muted text-uppercase mb-2" style="font-size: 0.7rem; font-weight: bold; letter-spacing: 1px;">Hak Akses Role</h6>
                        <div class="d-flex flex-wrap">
                            <?php foreach ($roles as $role): ?>
                                <label>
                                    <input type="checkbox" name="roles[]" value="<?= $role ?>" class="role-checkbox">
                                    <span class="role-label"><?= strtoupper($role) ?></span>
                                </label>
                            <?php endforeach; ?>
                        </div>
                        <div class="mt-2 text-end">
                            <label class="form-label small font-weight-bold me-2">Status:</label>
                            <div class="form-check form-check-inline form-switch m-0 align-middle">
                                <input class="form-check-input" type="checkbox" name="is_active_check" id="is_active_check" checked onchange="toggleActive()">
                                <input type="hidden" name="is_active" id="is_active" value="1">
                                <label class="form-check-label small" for="is_active_check">Aktif</label>
                            </div>
                        </div>
                    </div>

                </div>

                <div class="modal-footer p-2 bg-light">
                    <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-gradient-primary btn-sm px-4 shadow-sm">Simpan Data</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    function toggleActive() {
        var isChecked = $('#is_active_check').is(':checked');
        $('#is_active').val(isChecked ? 1 : 0);
    }

    function editMenu(data) {
        $('#modalTitle').html('<i class="mdi mdi-pencil me-2"></i>Edit Menu');
        $('#id').val(data.id);
        $('#title').val(data.title);
        $('#url').val(data.url);
        $('#icon').val(data.icon);
        $('#type').val(data.type);
        $('#parent_id').val(data.parent_id);
        $('#urutan').val(data.urutan);

        // Handle Active Switch
        var isActive = (data.is_active == 1);
        $('#is_active_check').prop('checked', isActive);
        $('#is_active').val(data.is_active);

        // Reset & Set Roles (Chips)
        $('.role-checkbox').prop('checked', false);
        if (data.roles && data.roles.length > 0) {
            data.roles.forEach(function(role) {
                // Selector aman untuk value string
                $('input[name="roles[]"]').filter(function() {
                    return this.value == role;
                }).prop('checked', true);
            });
        }
    }

    function resetForm() {
        $('#modalTitle').html('<i class="mdi mdi-shape-plus me-2"></i>Tambah Menu');
        $('#id').val('');
        $('form')[0].reset();
        $('.role-checkbox').prop('checked', false);
        $('#is_active_check').prop('checked', true);
        $('#is_active').val(1);
        $('#parent_id').val(0);
        $('#type').val('item');
    }
</script>
<?= $this->endSection() ?>