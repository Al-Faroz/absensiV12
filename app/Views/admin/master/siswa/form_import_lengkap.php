<?= $this->extend('layout/main'); ?>

<?= $this->section('content'); ?>
<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <h1 class="m-0 text-dark">Import Siswa Lengkap (3-in-1)</h1>
        </div>
    </div>

    <section class="content">
        <div class="container-fluid">
            <?php if (session()->getFlashdata('success')) : ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <?= session()->getFlashdata('success'); ?>
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            <?php endif; ?>

            <?php if (session()->getFlashdata('error')) : ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <?= session()->getFlashdata('error'); ?>
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            <?php endif; ?>

            <div class="card card-primary card-outline">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title"><i class="fas fa-file-excel"></i> Form Upload Excel</h3>
                    <a href="<?= base_url('admin/import-lengkap/template') ?>" class="btn btn-sm btn-success">
                        <i class="fas fa-download"></i> Download Template
                    </a>
                </div>

                <form action="<?= base_url('admin/import-lengkap/proses') ?>" method="post" enctype="multipart/form-data">
                    <div class="card-body">
                        <div class="alert alert-info">
                            <h5><i class="icon fas fa-info"></i> Format Wajib Kolom Excel:</h5>
                            <ul>
                                <li>A : No Urut</li>
                                <li>B : NIS Lokal</li>
                                <li>C : <b>NISN</b> (Wajib Unik - Jadi Username)</li>
                                <li>D : <b>Nama Lengkap</b></li>
                                <li>E : JK (L/P)</li>
                                <li>F : Tempat Lahir</li>
                                <li>G : Tgl Lahir (YYYY-MM-DD)</li>
                                <li>H : ID Alamat (Angka)</li>
                                <li>I : <b>ID KELAS</b> (Angka: 1=7A, 2=7B, dst) <-- WAJIB DIISI!</li>
                            </ul>
                        </div>

                        <div class="form-group">
                            <label for="file_excel">Pilih File Excel (.xlsx)</label>
                            <div class="custom-file">
                                <input type="file" class="custom-file-input" id="file_excel" name="file_excel" accept=".xlsx, .xls" required>
                                <label class="custom-file-label" for="file_excel">Choose file</label>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary"><i class="fas fa-upload"></i> Proses Import 3-in-1</button>
                        <a href="<?= base_url('admin/master/siswa') ?>" class="btn btn-default float-right">Kembali</a>
                    </div>
                </form>
            </div>
        </div>
    </section>
</div>
<?= $this->endSection(); ?>