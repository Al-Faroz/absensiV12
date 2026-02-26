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
            <span class="page-title-icon bg-gradient-primary text-white me-2">
                <i class="mdi mdi-book-open-page-variant"></i>
            </span> Mapel
        </h3>
        <button class="btn btn-gradient-primary btn-sm d-md-none" type="button" onclick="toggleFormMobile()">
            <i class="mdi mdi-plus-box-multiple me-1"></i> Form Mapel
        </button>
    </div>

    <div class="row">
        <div class="col-12">
            <?php if (session()->getFlashdata('success')) : ?>
                <div class="alert alert-success alert-dismissible fade show p-2 small" role="alert">
                    <i class="mdi mdi-check-circle me-1"></i><?= session()->getFlashdata('success'); ?>
                    <button type="button" class="btn-close p-2 small" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <div class="row">
        <div class="col-md-4 grid-margin stretch-card d-none d-md-block" id="form-column">
            <div class="card shadow-sm">
                <div class="card-body p-3">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h4 class="card-title text-primary mb-0" id="form-title">
                            <i class="mdi mdi-plus-box-outline me-1"></i>Form Mapel
                        </h4>
                        <button type="button" class="btn-close d-md-none" onclick="toggleFormMobile()"></button>
                    </div>

                    <form action="<?= base_url('admin/master/mapel/simpan') ?>" method="post" id="form-mapel" class="forms-sample">
                        <?= csrf_field() ?>
                        <input type="hidden" name="id_mapel" id="id_mapel">

                        <div class="form-group mb-2">
                            <label class="form-label small mb-1">Kelompok</label>
                            <select name="kelompok" id="kelompok" class="form-select form-select-sm" required>
                                <option value="">- Pilih -</option>
                                <option value="A">Kelompok A</option>
                                <option value="B">Kelompok B</option>
                                <option value="C">Kelompok C</option>
                                <option value="Lokal">Muatan Lokal</option>
                            </select>
                        </div>

                        <div class="form-group mb-3">
                            <label class="form-label small mb-1">Nama Mapel</label>
                            <input type="text" name="nama_mapel" id="nama_mapel" class="form-control form-control-sm" placeholder="Contoh: Matematika" required maxlength="50">
                        </div>

                        <div class="d-flex justify-content-between border-top pt-2">
                            <button type="button" onclick="resetForm()" class="btn btn-light btn-sm">Batal</button>
                            <button type="submit" class="btn btn-gradient-primary btn-sm">
                                <i class="mdi mdi-content-save me-1"></i> Simpan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-8 grid-margin stretch-card">
            <div class="card shadow-sm">
                <div class="card-body p-3">
                    <h4 class="card-title mb-3 text-base">Daftar Mapel</h4>
                    <div class="table-responsive">
                        <table class="table table-hover table-sm table-striped" id="dataTable">
                            <thead class="table-light">
                                <tr>
                                    <th width="5%" class="text-center">No</th>
                                    <th width="25%" class="d-none d-md-table-cell">Kelompok</th>
                                    <th>Mata Pelajaran</th>
                                    <th class="text-center" width="20%">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $no = 1;
                                foreach ($mapel as $m): ?>
                                    <tr>
                                        <td class="text-center"><?= $no++ ?></td>
                                        <td class="d-none d-md-table-cell">
                                            <span class="badge badge-gradient-secondary py-1"><?= $m['kelompok'] ?></span>
                                        </td>
                                        <td class="font-weight-bold align-middle">
                                            <?= $m['nama_mapel'] ?>
                                            <div class="d-md-none text-muted" style="font-size: 0.7rem;">
                                                Kelompok <?= $m['kelompok'] ?>
                                            </div>
                                        </td>
                                        <td class="text-center">
                                            <button onclick='editMapel(<?= json_encode($m) ?>)' class="btn btn-inverse-warning btn-sm p-2" title="Edit">
                                                <i class="mdi mdi-pencil"></i>
                                            </button>
                                            <a href="<?= base_url('admin/master/mapel/hapus/' . $m['id_mapel']) ?>"
                                                class="btn btn-inverse-danger btn-sm p-2"
                                                onclick="return confirm('Hapus?')" title="Hapus">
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
                    "searchPlaceholder": "Cari Mapel...",
                    "lengthMenu": "_MENU_",
                    "info": "_START_-_END_",
                    "paginate": {
                        "next": ">",
                        "previous": "<"
                    }
                }
            });
        }
    });

    function toggleFormMobile() {
        var formCol = $('#form-column');
        if (formCol.hasClass('d-none')) {
            formCol.removeClass('d-none');
            $('html, body').animate({
                scrollTop: formCol.offset().top - 70
            }, 'fast');
        } else {
            formCol.addClass('d-none');
        }
    }

    function editMapel(data) {
        $('#id_mapel').val(data.id_mapel);
        $('#kelompok').val(data.kelompok);
        $('#nama_mapel').val(data.nama_mapel);
        $('#form-title').html('<i class="mdi mdi-sync text-warning me-1"></i>Edit Mapel');
        $('#form-title').removeClass('text-primary').addClass('text-warning');

        var formCol = $('#form-column');
        if (formCol.hasClass('d-none')) formCol.removeClass('d-none');
        $('html, body').animate({
            scrollTop: formCol.offset().top - 70
        }, 'fast');
        $('#nama_mapel').focus();
    }

    function resetForm() {
        $('#id_mapel').val('');
        $('#form-mapel')[0].reset();
        $('#form-title').html('<i class="mdi mdi-plus-box-outline me-1"></i>Form Mapel');
        $('#form-title').removeClass('text-warning').addClass('text-primary');
        if ($(window).width() < 768) $('#form-column').addClass('d-none');
    }
</script>
<?= $this->endSection() ?>