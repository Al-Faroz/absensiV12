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

    /* Scroll bar cantik untuk modal */
    .modal-body-scroll {
        max-height: 55vh;
        overflow-y: auto;
        scrollbar-width: thin;
    }
</style>

<div class="compact-mode">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <a href="<?= base_url('admin/mapping/anggota-kelas'); ?>" class="btn btn-light btn-sm shadow-sm border">
                <i class="mdi mdi-arrow-left text-primary"></i> Kembali
            </a>
        </div>
        <div class="text-end">
            <h5 class="font-weight-bold text-primary mb-0 d-block">
                Kelas <?= $kelas['nama_kelas']; ?>
            </h5>
            <small class="text-muted">Kelola Siswa</small>
        </div>
    </div>

    <div class="row">
        <div class="col-12"><?php if (session()->getFlashdata('success')) : ?><div class="alert alert-success alert-dismissible fade show p-2 small" role="alert"><i class="mdi mdi-check-circle me-1"></i><?= session()->getFlashdata('success'); ?><button type="button" class="btn-close p-2 small" data-bs-dismiss="alert" aria-label="Close"></button></div><?php endif; ?></div>
    </div>

    <div class="card shadow-sm">
        <div class="card-body p-3">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="card-title mb-0 text-dark">Daftar Anggota</h6>

                <button type="button" class="btn btn-gradient-success btn-sm btn-icon-text shadow-sm" data-bs-toggle="modal" data-bs-target="#modalTambah">
                    <i class="mdi mdi-account-plus btn-icon-prepend"></i> Tambah
                </button>
            </div>

            <div class="table-responsive">
                <table class="table table-hover table-sm table-striped" id="dataTable">
                    <thead class="table-light">
                        <tr>
                            <th width="5%" class="text-center">No</th>
                            <th width="25%" class="d-none d-md-table-cell">NIS Lokal</th>
                            <th>Nama Siswa</th>
                            <th width="10%" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1;
                        foreach ($siswa_di_kelas as $s) : ?>
                            <tr>
                                <td class="text-center"><?= $no++; ?></td>
                                <td class="d-none d-md-table-cell">
                                    <span class="badge badge-outline-dark text-dark"><?= $s['nis_lokal']; ?></span>
                                </td>
                                <td>
                                    <span class="font-weight-bold d-block text-truncate" style="max-width: 200px;">
                                        <?= $s['nama_lengkap']; ?>
                                    </span>
                                    <small class="d-md-none text-muted"><?= $s['nis_lokal']; ?></small>
                                </td>
                                <td class="text-center">
                                    <a href="<?= base_url('admin/mapping/anggota-kelas/hapus/' . $s['id_anggota']); ?>"
                                        class="btn btn-inverse-danger btn-sm p-2"
                                        onclick="return confirm('Keluarkan siswa ini?')"
                                        title="Keluarkan">
                                        <i class="mdi mdi-location-exit"></i>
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

<div class="modal fade" id="modalTambah" tabindex="-1" aria-labelledby="modalTambahLabel">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <form action="<?= base_url('admin/mapping/anggota-kelas/add'); ?>" method="post">
                <?= csrf_field(); ?>
                <input type="hidden" name="id_ta" value="<?= $ta_aktif['id_tahun']; ?>">
                <input type="hidden" name="id_kelas" value="<?= $kelas['id_kelas']; ?>">

                <div class="modal-header bg-gradient-primary py-2">
                    <h5 class="modal-title text-white text-base" id="modalTambahLabel">
                        <i class="mdi mdi-account-search me-2"></i>Pilih Siswa
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body p-0">
                    <div class="p-2 bg-light border-bottom sticky-top">
                        <div class="input-group input-group-sm">
                            <span class="input-group-text bg-white border-end-0"><i class="mdi mdi-magnify"></i></span>
                            <input type="text" id="searchSiswa" class="form-control border-start-0" placeholder="Ketik nama siswa..." autocomplete="off">
                        </div>
                    </div>

                    <div class="modal-body-scroll">
                        <table class="table table-hover table-sm mb-0">
                            <thead class="table-light sticky-top" style="top: 0; z-index: 5;">
                                <tr>
                                    <th width="10%" class="text-center">
                                        <input type="checkbox" class="form-check-input mt-0" id="checkAll">
                                    </th>
                                    <th>Nama Siswa (Tanpa Kelas)</th>
                                </tr>
                            </thead>
                            <tbody id="listSiswaBody">
                                <?php if (!empty($siswa_tersedia)) : ?>
                                    <?php foreach ($siswa_tersedia as $st) : ?>
                                        <tr class="row-siswa">
                                            <td class="text-center">
                                                <input type="checkbox" name="siswa_ids[]" value="<?= $st['id_siswa']; ?>" class="form-check-input checkItem mt-0">
                                            </td>
                                            <td>
                                                <span class="fw-bold nama-siswa"><?= $st['nama_lengkap']; ?></span>
                                                <br><small class="text-muted">NIS: <?= $st['nis_lokal']; ?></small>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else : ?>
                                    <tr>
                                        <td colspan="2" class="text-center text-muted py-5">
                                            <i class="mdi mdi-check-circle-outline mdi-48px text-success d-block mb-2"></i>
                                            Semua siswa aktif sudah masuk kelas!
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="modal-footer p-2 bg-light">
                    <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal">Batal</button>
                    <?php if (!empty($siswa_tersedia)) : ?>
                        <button type="submit" class="btn btn-gradient-primary btn-sm px-4">
                            <i class="mdi mdi-content-save me-1"></i> Simpan
                        </button>
                    <?php endif; ?>
                </div>
            </form>
        </div>
    </div>
</div>

<?= $this->endSection(); ?>

<?= $this->section('scripts'); ?>
<script>
    $(document).ready(function() {
        // 1. LOGIC CHECK ALL
        $('#checkAll').on('change', function() {
            var isChecked = $(this).is(':checked');
            // Hanya centang yang terlihat (terfilter)
            $('.checkItem:visible').prop('checked', isChecked);
        });

        // 2. LOGIC CARI SISWA DI MODAL
        $('#searchSiswa').on('keyup', function() {
            var value = $(this).val().toLowerCase();
            $("#listSiswaBody .row-siswa").filter(function() {
                $(this).toggle($(this).find('.nama-siswa').text().toLowerCase().indexOf(value) > -1)
            });
        });

        // 3. AUTO FOCUS SEARCH BAR SAAT MODAL DIBUKA
        // Ini UX yang bagus + mencegah error focus pada tombol close
        var myModal = document.getElementById('modalTambah')
        myModal.addEventListener('shown.bs.modal', function() {
            document.getElementById('searchSiswa').focus()
        })

        // 4. DATATABLE UTAMA
        if ($.fn.DataTable) {
            $('#dataTable').DataTable({
                "language": {
                    "search": "",
                    "searchPlaceholder": "Filter...",
                    "lengthMenu": "_MENU_",
                    "paginate": {
                        "next": ">",
                        "previous": "<"
                    }
                },
                "pageLength": 50,
                "dom": 'ftp'
            });
        }
    });
</script>
<?= $this->endSection(); ?>