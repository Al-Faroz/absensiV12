<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<style>
    /* Global Compact Font untuk halaman ini */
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

    /* Mobile Toggle Transition */
    #form-column {
        transition: all 0.3s ease;
    }
</style>

<div class="compact-mode">
    <div class="page-header mb-3">
        <h3 class="page-title text-base">
            <span class="page-title-icon bg-gradient-primary text-white me-2">
                <i class="mdi mdi-home-modern"></i>
            </span> Data Kelas
        </h3>

        <button class="btn btn-gradient-primary btn-sm d-md-none" type="button" onclick="toggleFormMobile()">
            <i class="mdi mdi-plus-box-multiple me-1"></i> Tambah / Buka Form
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
            <?php if (session()->getFlashdata('error')) : ?>
                <div class="alert alert-danger alert-dismissible fade show p-2 small" role="alert">
                    <i class="mdi mdi-alert-circle me-1"></i><?= session()->getFlashdata('error'); ?>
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
                            <i class="mdi mdi-plus-box-outline me-1"></i>Form Kelas
                        </h4>
                        <button type="button" class="btn-close d-md-none" onclick="toggleFormMobile()"></button>
                    </div>

                    <form action="<?= base_url('admin/master/kelas/simpan') ?>" method="post" id="form-kelas" class="forms-sample">
                        <?= csrf_field() ?>
                        <input type="hidden" name="id_kelas" id="id_kelas">

                        <div class="form-group mb-2">
                            <label class="form-label small mb-1">Tingkat / Jenjang</label>
                            <select name="tingkat" id="tingkat" class="form-select form-select-sm" required>
                                <option value="">- Pilih -</option>
                                <option value="7">Kelas 7</option>
                                <option value="8">Kelas 8</option>
                                <option value="9">Kelas 9</option>
                            </select>
                        </div>

                        <div class="form-group mb-3">
                            <label class="form-label small mb-1">Nama Kelas</label>
                            <input type="text" name="nama_kelas" id="nama_kelas" class="form-control form-control-sm" placeholder="Contoh: VII-A" required maxlength="20">
                            <small class="text-muted" style="font-size: 0.7rem;">Gunakan angka romawi.</small>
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
                    <h4 class="card-title mb-3 text-base">Daftar Rombel</h4>
                    <div class="table-responsive">
                        <table class="table table-hover table-sm table-striped" id="dataTable">
                            <thead class="table-light">
                                <tr>
                                    <th width="5%" class="text-center">No</th>
                                    <th width="20%" class="d-none d-md-table-cell">Tingkat</th>
                                    <th>Kelas</th>
                                    <th class="text-center" width="20%">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $no = 1;
                                foreach ($kelas as $k): ?>
                                    <tr>
                                        <td class="text-center"><?= $no++ ?></td>
                                        <td class="d-none d-md-table-cell">
                                            <span class="badge badge-gradient-info py-1">Tingkat <?= $k['tingkat'] ?></span>
                                        </td>
                                        <td class="font-weight-bold align-middle">
                                            <?= $k['nama_kelas'] ?>
                                            <div class="d-md-none text-muted" style="font-size: 0.7rem;">
                                                Tingkat <?= $k['tingkat'] ?>
                                            </div>
                                        </td>
                                        <td class="text-center">
                                            <button onclick='editKelas(<?= json_encode($k) ?>)' class="btn btn-inverse-warning btn-sm p-2" title="Edit">
                                                <i class="mdi mdi-pencil"></i>
                                            </button>

                                            <a href="<?= base_url('admin/master/kelas/hapus/' . $k['id_kelas']) ?>"
                                                class="btn btn-inverse-danger btn-sm p-2"
                                                onclick="return confirm('Yakin hapus?')"
                                                title="Hapus">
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
                    "search": "", // Hilangkan label "Cari"
                    "searchPlaceholder": "Cari Kelas...",
                    "lengthMenu": "_MENU_",
                    "info": "_START_-_END_ dari _TOTAL_",
                    "paginate": {
                        "next": ">",
                        "previous": "<"
                    }
                },
                "lengthMenu": [
                    [10, 25, 50, -1],
                    [10, 25, 50, "All"]
                ] // Opsi tampil
            });
        }
    });

    // LOGIC 1: TOGGLE FORM MOBILE
    function toggleFormMobile() {
        var formCol = $('#form-column');
        // Toggle class d-none (Logic: Jika sembunyi -> munculkan, Jika muncul -> sembunyikan)
        if (formCol.hasClass('d-none')) {
            formCol.removeClass('d-none');
            // Scroll ke form agar user sadar form terbuka
            $('html, body').animate({
                scrollTop: formCol.offset().top - 70
            }, 'fast');
        } else {
            formCol.addClass('d-none');
        }
    }

    // LOGIC 2: ISI FORM UNTUK EDIT
    function editKelas(data) {
        // 1. Isi Data
        $('#id_kelas').val(data.id_kelas);
        $('#tingkat').val(data.tingkat);
        $('#nama_kelas').val(data.nama_kelas);

        // 2. Ubah Tampilan Judul
        $('#form-title').html('<i class="mdi mdi-sync text-warning me-1"></i>Edit Kelas');
        $('#form-title').removeClass('text-primary').addClass('text-warning');

        // 3. KHUSUS MOBILE: Jika form sembunyi, PAKSA BUKA
        var formCol = $('#form-column');
        if (formCol.hasClass('d-none')) {
            formCol.removeClass('d-none');
        }

        // 4. Scroll & Focus
        $('html, body').animate({
            scrollTop: formCol.offset().top - 70
        }, 'fast');
        $('#nama_kelas').focus();
    }

    // LOGIC 3: RESET FORM
    function resetForm() {
        $('#id_kelas').val('');
        $('#form-kelas')[0].reset();

        // Kembalikan Tampilan
        $('#form-title').html('<i class="mdi mdi-plus-box-outline me-1"></i>Form Kelas');
        $('#form-title').removeClass('text-warning').addClass('text-primary');

        // KHUSUS MOBILE: Tutup form lagi biar bersih (Opsional)
        if ($(window).width() < 768) {
            $('#form-column').addClass('d-none');
        }
    }
</script>
<?= $this->endSection() ?>