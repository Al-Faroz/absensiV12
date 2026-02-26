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
        <h3 class="page-title text-base"><span class="page-title-icon bg-gradient-primary text-white me-2"><i class="mdi mdi-map-marker-radius"></i></span> Alamat</h3>
        <button class="btn btn-gradient-primary btn-sm d-md-none" onclick="toggleFormMobile()"><i class="mdi mdi-plus"></i> Tambah</button>
    </div>

    <div class="row">
        <div class="col-12"><?php if (session()->getFlashdata('success')) : ?><div class="alert alert-success alert-dismissible fade show p-2 small" role="alert"><i class="mdi mdi-check-circle me-1"></i><?= session()->getFlashdata('success'); ?><button type="button" class="btn-close p-2 small" data-bs-dismiss="alert" aria-label="Close"></button></div><?php endif; ?></div>
    </div>

    <div class="row">
        <div class="col-md-4 grid-margin stretch-card d-none d-md-block" id="form-column">
            <div class="card shadow-sm">
                <div class="card-body p-3">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h4 class="card-title text-primary mb-0" id="form-title">Tambah Alamat</h4>
                        <button type="button" class="btn-close d-md-none" onclick="toggleFormMobile()"></button>
                    </div>
                    <form action="<?= base_url('admin/master/alamat/simpan') ?>" method="post" id="form-alamat">
                        <?= csrf_field() ?>
                        <input type="hidden" name="id_alamat" id="id_alamat">
                        <div class="form-group mb-3">
                            <label class="form-label small mb-1">Nama Desa/Wilayah</label>
                            <input type="text" name="nama_alamat" id="nama_alamat" class="form-control form-control-sm" placeholder="Contoh: Jombang" required>
                        </div>
                        <div class="d-flex justify-content-between border-top pt-2">
                            <button type="button" onclick="resetForm()" class="btn btn-light btn-sm">Batal</button>
                            <button type="submit" class="btn btn-gradient-primary btn-sm">Simpan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-8 grid-margin stretch-card">
            <div class="card shadow-sm">
                <div class="card-body p-3">
                    <h4 class="card-title mb-3 text-base">Daftar Alamat</h4>
                    <div class="table-responsive">
                        <table class="table table-hover table-sm table-striped" id="dataTable">
                            <thead class="table-light">
                                <tr>
                                    <th width="10%" class="text-center">No</th>
                                    <th>Nama Alamat</th>
                                    <th class="text-center" width="20%">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $no = 1;
                                foreach ($alamat as $a): ?>
                                    <tr>
                                        <td class="text-center"><?= $no++ ?></td>
                                        <td class="font-weight-bold"><?= $a['nama_alamat'] ?></td>
                                        <td class="text-center">
                                            <button onclick='editAlamat(<?= json_encode($a) ?>)' class="btn btn-inverse-warning btn-sm p-2"><i class="mdi mdi-pencil"></i></button>
                                            <a href="<?= base_url('admin/master/alamat/hapus/' . $a['id_alamat']) ?>" class="btn btn-inverse-danger btn-sm p-2" onclick="return confirm('Hapus?')"><i class="mdi mdi-delete"></i></a>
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

    function editAlamat(d) {
        $('#id_alamat').val(d.id_alamat);
        $('#nama_alamat').val(d.nama_alamat);
        $('#form-title').html('Edit Alamat').addClass('text-warning');
        if ($('#form-column').hasClass('d-none')) toggleFormMobile();
        $('html,body').animate({
            scrollTop: $('#form-column').offset().top - 70
        }, 'fast');
    }

    function resetForm() {
        $('#id_alamat').val('');
        $('#form-alamat')[0].reset();
        $('#form-title').html('Tambah Alamat').removeClass('text-warning');
        if ($(window).width() < 768) $('#form-column').addClass('d-none');
    }
</script>
<?= $this->endSection() ?>