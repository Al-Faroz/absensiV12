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
                <i class="mdi mdi-teach"></i>
            </span> Guru Mapel
        </h3>
        <div class="d-none d-md-block">
            <span class="badge badge-gradient-info p-2 shadow-sm">
                <i class="mdi mdi-information-variant me-1"></i> Mapping Mapel Utama (Satminkal)
            </span>
        </div>
    </div>

    <div class="row">
        <div class="col-12"><?php if (session()->getFlashdata('success')) : ?><div class="alert alert-success alert-dismissible fade show p-2 small" role="alert"><i class="mdi mdi-check-circle me-1"></i><?= session()->getFlashdata('success'); ?><button type="button" class="btn-close p-2 small" data-bs-dismiss="alert" aria-label="Close"></button></div><?php endif; ?></div>
    </div>

    <div class="card shadow-sm">
        <div class="card-body p-3">
            <h6 class="card-title mb-3 text-dark">Daftar Pengajar & Mapel</h6>

            <div class="table-responsive">
                <table class="table table-hover table-sm table-striped" id="tableMapel">
                    <thead class="table-light">
                        <tr>
                            <th width="5%" class="text-center d-none d-md-table-cell">No</th>
                            <th>Nama Guru</th>
                            <th width="20%" class="d-none d-md-table-cell">NIP</th>
                            <th width="25%">Mapel Utama</th>
                            <th width="10%" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1;
                        foreach ($guru as $g) : ?>
                            <tr>
                                <td class="text-center d-none d-md-table-cell"><?= $no++; ?></td>
                                <td>
                                    <span class="font-weight-bold d-block text-truncate" style="max-width: 200px;">
                                        <?= $g['nama_guru']; ?>
                                    </span>
                                    <small class="text-muted d-md-none" style="font-size: 0.75rem;">
                                        <?= $g['nip']; ?>
                                    </small>
                                </td>
                                <td class="d-none d-md-table-cell">
                                    <span class="badge badge-outline-dark text-dark"><?= $g['nip']; ?></span>
                                </td>
                                <td>
                                    <?php if ($g['nama_mapel']) : ?>
                                        <span class="badge badge-gradient-success">
                                            <?= $g['nama_mapel']; ?>
                                        </span>
                                    <?php else : ?>
                                        <span class="badge badge-light text-muted border">Belum Diset</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center">
                                    <button onclick='editPengajar(<?= json_encode($g) ?>)'
                                        class="btn btn-inverse-primary btn-sm p-2"
                                        title="Set Mapel">
                                        <i class="mdi mdi-pencil"></i>
                                    </button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalEdit" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form action="<?= base_url('admin/mapping/pengajar/update'); ?>" method="post">
                <?= csrf_field(); ?>
                <input type="hidden" name="id_guru" id="id_guru">

                <div class="modal-header bg-gradient-primary py-2">
                    <h5 class="modal-title text-white text-base">
                        <i class="mdi mdi-book-edit me-2"></i>Set Mapel Ampuan
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body">
                    <div class="form-group mb-3">
                        <label class="form-label small text-muted">Nama Guru</label>
                        <input type="text" id="nama_guru" class="form-control form-control-sm bg-light" readonly>
                    </div>

                    <div class="form-group mb-3">
                        <label class="form-label small font-weight-bold">Pilih Mata Pelajaran Utama</label>
                        <select name="id_mapel" id="id_mapel" class="form-select form-select-sm" required>
                            <option value="">-- Pilih Mapel --</option>
                            <?php foreach ($mapel as $m) : ?>
                                <option value="<?= $m['id_mapel']; ?>"><?= $m['nama_mapel']; ?></option>
                            <?php endforeach; ?>
                        </select>
                        <small class="text-muted text-small">Mapel ini akan jadi default di jurnal harian.</small>
                    </div>
                </div>

                <div class="modal-footer p-2 bg-light justify-content-between">
                    <a href="#" id="btnReset" class="btn btn-inverse-danger btn-sm" onclick="return confirm('Lepas mapel dari guru ini?')">
                        <i class="mdi mdi-link-variant-off me-1"></i> Reset
                    </a>

                    <div>
                        <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-gradient-primary btn-sm px-3">Simpan</button>
                    </div>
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
            $('#tableMapel').DataTable({
                "language": {
                    "search": "",
                    "searchPlaceholder": "Cari Guru...",
                    "lengthMenu": "_MENU_",
                    "paginate": {
                        "next": ">",
                        "previous": "<"
                    }
                },
                "dom": 'ftp', // Tampilan bersih di HP
                "pageLength": 10
            });
        }
    });

    // LOGIC SINGLE MODAL (Jantung Mobile Friendly)
    function editPengajar(data) {
        // 1. Isi Data ke Modal
        $('#id_guru').val(data.id_guru);
        $('#nama_guru').val(data.nama_guru);
        $('#id_mapel').val(data.id_mapel); // Auto select

        // 2. Logic Tombol Reset
        if (data.id_mapel) {
            $('#btnReset').show();
            // Buat link reset dinamis
            $('#btnReset').attr('href', '<?= base_url("admin/mapping/pengajar/reset/") ?>' + '/' + data.id_guru);
        } else {
            $('#btnReset').hide();
        }

        // 3. Buka Modal (BS5)
        var myModal = new bootstrap.Modal(document.getElementById('modalEdit'));
        myModal.show();
    }
</script>
<?= $this->endSection(); ?>