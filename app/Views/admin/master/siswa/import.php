<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="callout callout-info">
    <h5><i class="fas fa-info"></i> Petunjuk Import EMIS 4.0</h5>
    <p>Gunakan template Excel standar EMIS. Sistem V-9 akan mencocokkan kolom secara otomatis berdasarkan NISN.</p>
</div>

<div class="card">
    <div class="card-header">
        <h3 class="card-title">Upload File Excel Siswa</h3>
    </div>
    <form action="<?= base_url('admin/master/siswa/proses_import') ?>" method="post" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <div class="card-body">
            <div class="form-group">
                <label>Pilih File (.xlsx / .xls)</label>
                <input type="file" name="file_excel" class="form-control" required>
            </div>
        </div>
        <div class="card-footer">
            <button type="submit" class="btn btn-primary">Mulai Proses Massive Import</button>
        </div>
    </form>
</div>
<?= $this->endSection() ?>