<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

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
    }

    #form-column {
        transition: all 0.3s ease;
    }
</style>

<div class="compact-mode">
    <div class="page-header mb-3">
        <h3 class="page-title text-base">
            <span class="page-title-icon bg-gradient-primary text-white me-2"><i class="mdi mdi-calendar-clock"></i></span> Tahun Ajaran
        </h3>
        <button class="btn btn-gradient-primary btn-sm d-md-none" type="button" onclick="toggleFormMobile()">
            <i class="mdi mdi-plus-box-multiple me-1"></i> Form TA
        </button>
    </div>

    <div class="row">
        <div class="col-12"><?php if (session()->getFlashdata('success')) : ?><div class="alert alert-success alert-dismissible fade show p-2 small" role="alert"><i class="mdi mdi-check-circle me-1"></i><?= session()->getFlashdata('success'); ?><button type="button" class="btn-close p-2 small" data-bs-dismiss="alert" aria-label="Close"></button></div><?php endif; ?></div>
    </div>

    <div class="row">
        <div class="col-md-4 grid-margin stretch-card d-none d-md-block" id="form-column">
            <div class="card shadow-sm">
                <div class="card-body p-3">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h4 class="card-title text-primary mb-0" id="form-title"><i class="mdi mdi-plus-box-outline me-1"></i>Form TA</h4>
                        <button type="button" class="btn-close d-md-none" onclick="toggleFormMobile()"></button>
                    </div>

                    <form action="<?= base_url('admin/master/tahun_ajaran/simpan') ?>" method="post" id="form-ta" class="forms-sample">
                        <?= csrf_field() ?>
                        <input type="hidden" name="id_tahun" id="id_tahun">
                        <div class="form-group mb-2">
                            <label class="form-label small mb-1">Tahun</label>
                            <input type="text" name="tahun" id="tahun" class="form-control form-control-sm" placeholder="2025/2026" required>
                        </div>
                        <div class="form-group mb-3">
                            <label class="form-label small mb-1">Semester</label>
                            <select name="semester" id="semester" class="form-select form-select-sm" required>
                                <option value="Ganjil">Ganjil</option>
                                <option value="Genap">Genap</option>
                            </select>
                        </div>
                        <div class="d-flex justify-content-between border-top pt-2">
                            <button type="button" onclick="resetForm()" class="btn btn-light btn-sm">Batal</button>
                            <button type="submit" class="btn btn-gradient-primary btn-sm"><i class="mdi mdi-content-save me-1"></i> Simpan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-8 grid-margin stretch-card">
            <div class="card shadow-sm">
                <div class="card-body p-3">
                    <h4 class="card-title mb-3 text-base">Periode Akademik</h4>
                    <div class="table-responsive">
                        <table class="table table-hover table-sm" id="dataTable">
                            <thead class="table-light">
                                <tr>
                                    <th width="5%" class="text-center">No</th>
                                    <th>Tahun</th>
                                    <th class="d-none d-md-table-cell">Sem</th>
                                    <th class="text-center">Status</th>
                                    <th class="text-center" width="20%">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $no = 1;
                                foreach ($ta as $t): ?>
                                    <tr class="<?= ($t['status'] == 'aktif') ? 'table-success' : '' ?>">
                                        <td class="text-center"><?= $no++ ?></td>
                                        <td class="font-weight-bold"><?= $t['tahun'] ?> <span class="d-md-none text-muted small">(<?= substr($t['semester'], 0, 1) ?>)</span></td>
                                        <td class="d-none d-md-table-cell"><?= $t['semester'] ?></td>
                                        <td class="text-center">
                                            <?php if ($t['status'] == 'aktif'): ?>
                                                <span class="badge badge-gradient-success py-1">AKTIF</span>
                                            <?php else: ?>
                                                <a href="<?= base_url('admin/master/tahun_ajaran/set_aktif/' . $t['id_tahun']) ?>" class="btn btn-inverse-dark btn-sm p-1" onclick="return confirm('Aktifkan?')">Aktifkan</a>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-center">
                                            <button onclick='editTA(<?= json_encode($t) ?>)' class="btn btn-inverse-warning btn-sm p-2"><i class="mdi mdi-pencil"></i></button>
                                            <?php if ($t['status'] != 'aktif'): ?>
                                                <a href="<?= base_url('admin/master/tahun_ajaran/hapus/' . $t['id_tahun']) ?>" class="btn btn-inverse-danger btn-sm p-2" onclick="return confirm('Hapus?')"><i class="mdi mdi-delete"></i></a>
                                            <?php endif; ?>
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
</div>

<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<script>
    $(document).ready(function() {
        if ($.fn.DataTable) {
            $('#dataTable').DataTable({
                "language": {
                    "search": "",
                    "lengthMenu": "_MENU_",
                    "paginate": {
                        "next": ">",
                        "previous": "<"
                    }
                }
            });
        }
    });

    function toggleFormMobile() {
        var f = $('#form-column');
        f.hasClass('d-none') ? (f.removeClass('d-none'), $('html,body').animate({
            scrollTop: f.offset().top - 70
        }, 'fast')) : f.addClass('d-none');
    }

    function editTA(d) {
        $('#id_tahun').val(d.id_tahun);
        $('#tahun').val(d.tahun);
        $('#semester').val(d.semester);
        $('#form-title').html('Edit Periode').addClass('text-warning');
        if ($('#form-column').hasClass('d-none')) toggleFormMobile();
        $('html,body').animate({
            scrollTop: $('#form-column').offset().top - 70
        }, 'fast');
    }

    function resetForm() {
        $('#id_tahun').val('');
        $('#form-ta')[0].reset();
        $('#form-title').html('Form Periode').removeClass('text-warning');
        if ($(window).width() < 768) $('#form-column').addClass('d-none');
    }
</script>
<?= $this->endSection() ?>