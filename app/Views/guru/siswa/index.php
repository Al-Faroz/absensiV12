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
        padding: 0.5rem;
        vertical-align: middle;
    }

    .mobile-info {
        font-size: 0.75rem;
        color: #6c757d;
        display: block;
        margin-top: 2px;
    }

    .badge-gradient-info {
        background: linear-gradient(to right, #90caf9, #047edf);
        color: #fff;
    }

    .badge-gradient-danger {
        background: linear-gradient(to right, #ffbf96, #fe7096);
        color: #fff;
    }
</style>

<div class="compact-mode">
    <div class="page-header mb-3">
        <h3 class="page-title text-base">
            <span class="page-title-icon bg-gradient-primary text-white me-2">
                <i class="mdi mdi-account-multiple-outline"></i>
            </span>
            <?= $title ?? 'Data Siswa Perwalian' ?>
        </h3>
    </div>

    <div class="row">
        <div class="col-12 grid-margin stretch-card">
            <div class="card shadow-sm border-0">
                <div class="card-body p-3">

                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div>
                            <h4 class="card-title mb-0 text-primary">Daftar Anggota Kelas</h4>
                            <small class="text-muted">Kelola data identitas dasar siswa Anda.</small>
                        </div>
                        <div class="badge badge-outline-primary">
                            <i class="mdi mdi-home-modern me-1"></i> <?= $walas['nama_kelas'] ?? 'Kelas ?' ?>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-hover table-sm table-striped" id="dataTable">
                            <thead class="table-light">
                                <tr>
                                    <th width="5%" class="text-center">No</th>
                                    <th>Identitas Siswa</th>
                                    <th class="d-none d-md-table-cell">NISN / Lokal</th>
                                    <th class="d-none d-md-table-cell text-center">L/P</th>
                                    <th class="d-none d-md-table-cell">TTL</th>
                                    <th width="10%" class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($siswa)) : ?>
                                    <?php $no = 1;
                                    foreach ($siswa as $s): ?>
                                        <tr>
                                            <td class="text-center"><?= $no++ ?></td>
                                            <td>
                                                <span class="font-weight-bold text-dark d-block" style="font-size: 1rem;">
                                                    <?= esc($s['nama_lengkap']) ?>
                                                </span>
                                                <div class="d-md-none mobile-info mt-1">
                                                    <i class="mdi mdi-card-account-details"></i> <?= esc($s['nisn']) ?> <br>
                                                    <i class="mdi mdi-gender-male-female"></i> <?= ($s['jk'] == 'L') ? 'Laki-laki' : 'Perempuan' ?>
                                                </div>
                                            </td>

                                            <td class="d-none d-md-table-cell">
                                                <small class="d-block text-muted">NISN: <span class="text-dark font-weight-bold"><?= esc($s['nisn']) ?></span></small>
                                                <small class="d-block text-muted">Lokal: <?= esc($s['nis_lokal']) ?></small>
                                            </td>

                                            <td class="d-none d-md-table-cell text-center">
                                                <?php if ($s['jk'] == 'L'): ?>
                                                    <span class="badge badge-gradient-info rounded-pill px-3">L</span>
                                                <?php else: ?>
                                                    <span class="badge badge-gradient-danger rounded-pill px-3">P</span>
                                                <?php endif; ?>
                                            </td>

                                            <td class="d-none d-md-table-cell">
                                                <small>
                                                    <?= esc($s['tempat_lahir']) ?>, <br>
                                                    <?= !empty($s['tanggal_lahir']) ? date('d-m-Y', strtotime($s['tanggal_lahir'])) : '-' ?>
                                                </small>
                                            </td>

                                            <td class="text-center">
                                                <button onclick="editSiswa(<?= $s['id_siswa'] ?>)" class="btn btn-inverse-info btn-sm btn-icon" title="Edit Identitas">
                                                    <i class="mdi mdi-pencil"></i>
                                                </button>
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
</div>

<div class="modal fade" id="modalEditSiswa" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-gradient-primary text-white py-2">
                <h5 class="modal-title text-white" style="font-size: 1rem;">
                    <i class="mdi mdi-account-edit me-2"></i>Edit Identitas Siswa
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form id="formUpdateSiswa">
                <?= csrf_field() ?>
                <div class="modal-body">
                    <input type="hidden" name="id_siswa" id="edit_id_siswa">

                    <div class="alert alert-secondary border-0 d-flex align-items-center p-2 mb-3">
                        <i class="mdi mdi-information-outline me-2 text-primary" style="font-size: 1.5rem;"></i>
                        <div>
                            <small class="d-block text-muted">NISN / NIS Lokal</small>
                            <span class="font-weight-bold text-dark"><span id="text_nisn">-</span> / <span id="text_nis_lokal">-</span></span>
                        </div>
                    </div>

                    <div class="form-group mb-3">
                        <label class="small font-weight-bold text-muted mb-1">Nama Lengkap <span class="text-danger">*</span></label>
                        <input type="text" name="nama_lengkap" id="edit_nama" class="form-control form-control-sm" required style="text-transform:uppercase">
                    </div>

                    <div class="form-group mb-3">
                        <label class="small font-weight-bold text-muted mb-1">Jenis Kelamin <span class="text-danger">*</span></label>
                        <div class="d-flex">
                            <div class="form-check me-3">
                                <label class="form-check-label">
                                    <input type="radio" class="form-check-input" name="jk" id="jk_l" value="L"> Laki-laki
                                </label>
                            </div>
                            <div class="form-check">
                                <label class="form-check-label">
                                    <input type="radio" class="form-check-input" name="jk" id="jk_p" value="P"> Perempuan
                                </label>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-6">
                            <div class="form-group mb-0">
                                <label class="small font-weight-bold text-muted mb-1">Tempat Lahir</label>
                                <input type="text" name="tempat_lahir" id="edit_tempat_lahir" class="form-control form-control-sm">
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="form-group mb-0">
                                <label class="small font-weight-bold text-muted mb-1">Tanggal Lahir</label>
                                <input type="date" name="tanggal_lahir" id="edit_tanggal_lahir" class="form-control form-control-sm">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer p-2 bg-light">
                    <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-gradient-primary btn-sm">
                        <i class="mdi mdi-content-save me-1"></i> Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    $(document).ready(function() {
        $('#dataTable').DataTable({
            "language": {
                "search": "",
                "searchPlaceholder": "Cari siswa...",
                "paginate": {
                    "next": ">",
                    "previous": "<"
                }
            },
            "dom": '<"d-flex justify-content-between align-items-center mb-2"f>t<"d-flex justify-content-between align-items-center mt-2"ip>',
            "pageLength": 20,
            "ordering": false
        });
    });

    function editSiswa(id) {
        Swal.fire({
            title: 'Memuat...',
            allowOutsideClick: false,
            didOpen: () => {
                Swal.showLoading()
            }
        });

        $.get('<?= base_url('walikelas/siswa/get_data/') ?>' + id, function(res) {
            Swal.close();
            if (res.status) {
                $('#edit_id_siswa').val(res.data.id_siswa);
                $('#edit_nama').val(res.data.nama_lengkap);

                // FIX: Variable JS sesuai nama kolom DB (Tanpa tebak-tebakan)
                $('#edit_tempat_lahir').val(res.data.tempat_lahir);
                $('#edit_tanggal_lahir').val(res.data.tanggal_lahir);

                if (res.data.jk == 'L') $('#jk_l').prop('checked', true);
                else $('#jk_p').prop('checked', true);

                $('#text_nisn').text(res.data.nisn || '-');
                $('#text_nis_lokal').text(res.data.nis_lokal || '-');

                var myModal = new bootstrap.Modal(document.getElementById('modalEditSiswa'));
                myModal.show();
            } else {
                Swal.fire('Error', res.msg, 'error');
            }
        }).fail(function() {
            Swal.close();
            Swal.fire('Gagal', 'Koneksi Server Error', 'error');
        });
    }

    $('#formUpdateSiswa').on('submit', function(e) {
        e.preventDefault();
        $.ajax({
            url: '<?= base_url('walikelas/siswa/update') ?>',
            type: 'POST',
            data: $(this).serialize(),
            dataType: 'json',
            success: function(res) {
                if (res.status) {
                    $('#modalEditSiswa').modal('hide');
                    $('.modal-backdrop').remove();
                    Swal.fire('Berhasil!', res.msg, 'success').then(() => location.reload());
                } else {
                    Swal.fire('Gagal!', res.msg, 'error');
                }
            },
            error: function() {
                Swal.fire('Error', 'Gagal menyimpan data.', 'error');
            }
        });
    });
</script>
<?= $this->endSection() ?>