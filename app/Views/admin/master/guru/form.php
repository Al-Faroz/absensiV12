<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="page-header">
    <h3 class="page-title">
        <span class="page-title-icon bg-gradient-primary text-white me-2">
            <i class="mdi mdi-account-card-details"></i>
        </span> Form Data Guru
    </h3>
</div>

<div class="row">
    <div class="col-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title text-primary mb-4">
                    <i class="mdi mdi-pencil-box-outline me-2"></i><?= $title ?? 'Input Data Guru'; ?>
                </h4>

                <form action="<?= base_url('admin/master/guru/simpan') ?>" method="post" class="forms-sample">
                    <?= csrf_field() ?>
                    <input type="hidden" name="id_guru" value="<?= $guru['id_guru'] ?? '' ?>">

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label class="form-label">NIP / NIK <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light text-primary"><i class="mdi mdi-identifier"></i></span>
                                    <input type="text" name="nip" class="form-control" value="<?= $guru['nip'] ?? '' ?>" required placeholder="Tanpa spasi">
                                </div>
                                <small class="text-muted text-small">Digunakan sebagai Username & Password Default.</small>
                            </div>

                            <div class="form-group mb-3">
                                <label class="form-label">Nama Lengkap Guru <span class="text-danger">*</span></label>
                                <input type="text" name="nama_guru" class="form-control" value="<?= $guru['nama_guru'] ?? '' ?>" required placeholder="Lengkap dengan gelar">
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label class="form-label">Jenis Kelamin <span class="text-danger">*</span></label>
                                <select name="jk" class="form-select" required>
                                    <option value="">-- Pilih --</option>
                                    <option value="L" <?= (isset($guru['jk']) && $guru['jk'] == 'L') ? 'selected' : '' ?>>Laki-laki</option>
                                    <option value="P" <?= (isset($guru['jk']) && $guru['jk'] == 'P') ? 'selected' : '' ?>>Perempuan</option>
                                </select>
                            </div>

                            <div class="form-group mb-3">
                                <label class="form-label">Mata Pelajaran Utama (Satminkal)</label>
                                <select name="id_mapel" class="form-select">
                                    <option value="">-- Pilih Mapel --</option>
                                    <?php if (!empty($mapel)): ?>
                                        <?php foreach ($mapel as $m): ?>
                                            <option value="<?= $m['id_mapel'] ?>"
                                                <?= (isset($guru['id_mapel']) && $guru['id_mapel'] == $m['id_mapel']) ? 'selected' : '' ?>>
                                                <?= $m['nama_mapel'] ?>
                                            </option>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <option value="" disabled>Data Mapel Kosong (Input di Master Mapel)</option>
                                    <?php endif; ?>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="mt-4 pt-3 border-top d-flex justify-content-end">
                        <a href="<?= base_url('admin/master/guru') ?>" class="btn btn-light me-2">Batal</a>
                        <button type="submit" class="btn btn-gradient-primary">
                            <i class="mdi mdi-content-save me-1"></i> Simpan Data
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>