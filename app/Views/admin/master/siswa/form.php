<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="page-header">
    <h3 class="page-title">
        <span class="page-title-icon bg-gradient-primary text-white me-2">
            <i class="mdi mdi-account-card-details"></i>
        </span> Form Data Siswa
    </h3>
</div>

<div class="row">
    <div class="col-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title text-primary mb-4">
                    <i class="mdi mdi-pencil-box-outline me-2"></i><?= $title ?? 'Input Data Siswa'; ?>
                </h4>

                <form action="<?= base_url('admin/master/siswa/simpan') ?>" method="post" class="forms-sample">
                    <?= csrf_field() ?>
                    <input type="hidden" name="id_siswa" value="<?= $siswa['id_siswa'] ?? '' ?>">

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group row">
                                <label class="col-sm-12 col-form-label font-weight-bold">1. Identitas Sekolah</label>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>NIS Lokal <span class="text-danger">*</span></label>
                                        <input type="text" name="nis_lokal" class="form-control" value="<?= $siswa['nis_lokal'] ?? '' ?>" required placeholder="Cth: 2025001">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>NISN (Nasional) <span class="text-danger">*</span></label>
                                        <input type="text" name="nisn" class="form-control" value="<?= $siswa['nisn'] ?? '' ?>" required placeholder="10 Digit Angka">
                                        <small class="text-muted text-small">Digunakan sebagai Username Login.</small>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group">
                                <label>Nama Lengkap <span class="text-danger">*</span></label>
                                <input type="text" name="nama_lengkap" class="form-control" value="<?= $siswa['nama_lengkap'] ?? '' ?>" required style="text-transform:uppercase" placeholder="Sesuai Ijazah/Akte">
                            </div>

                            <div class="form-group">
                                <label class="d-block">Jenis Kelamin <span class="text-danger">*</span></label>
                                <div class="d-flex mt-2">
                                    <div class="form-check me-4">
                                        <label class="form-check-label">
                                            <input type="radio" class="form-check-input" name="jk" value="L" <?= (isset($siswa) && $siswa['jk'] == 'L') ? 'checked' : '' ?> required>
                                            Laki-laki
                                        </label>
                                    </div>
                                    <div class="form-check">
                                        <label class="form-check-label">
                                            <input type="radio" class="form-check-input" name="jk" value="P" <?= (isset($siswa) && $siswa['jk'] == 'P') ? 'checked' : '' ?>>
                                            Perempuan
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group row">
                                <label class="col-sm-12 col-form-label font-weight-bold">2. Biodata & Domisili</label>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Tempat Lahir</label>
                                        <input type="text" name="tempat_lahir" class="form-control" value="<?= $siswa['tempat_lahir'] ?? '' ?>" placeholder="Kota Kelahiran">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Tanggal Lahir</label>
                                        <input type="date" name="tanggal_lahir" class="form-control" value="<?= $siswa['tanggal_lahir'] ?? '' ?>">
                                    </div>
                                </div>
                            </div>

                            <div class="form-group">
                                <label>Alamat / Desa <span class="text-danger">*</span></label>
                                <select name="id_alamat" class="form-select" required>
                                    <option value="">-- Pilih Lokasi --</option>
                                    <?php if (!empty($alamat)): ?>
                                        <?php foreach ($alamat as $a): ?>
                                            <option value="<?= $a['id_alamat'] ?>" <?= (isset($siswa) && $siswa['id_alamat'] == $a['id_alamat']) ? 'selected' : '' ?>>
                                                <?= $a['nama_alamat'] ?>
                                            </option>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <option value="" disabled>Data Alamat Kosong</option>
                                    <?php endif; ?>
                                </select>
                                <small class="text-muted text-small">Penting untuk zonasi absensi.</small>
                            </div>
                        </div>
                    </div>

                    <div class="mt-4 pt-3 border-top d-flex justify-content-end">
                        <a href="<?= base_url('admin/master/siswa') ?>" class="btn btn-light me-2">Batal</a>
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