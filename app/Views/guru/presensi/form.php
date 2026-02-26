<?= $this->extend('layout/main'); ?>
<?= $this->section('content'); ?>
<div class="container-fluid">
    <div class="card shadow mb-4">
        <div class="card-header py-3 bg-primary text-white">
            <h6 class="m-0 font-weight-bold">Form Absensi: <?= $kelas['nama_kelas']; ?> (Sesi <?= ucfirst($sesi); ?>)</h6>
        </div>
        <form action="<?= base_url('guru/presensi/simpan'); ?>" method="post">
            <?= csrf_field(); ?>
            <input type="hidden" name="id_kelas" value="<?= $kelas['id_kelas']; ?>">
            <input type="hidden" name="sesi" value="<?= $sesi; ?>">
            <input type="hidden" name="tanggal" value="<?= $tanggal; ?>">

            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th width="5%">No</th>
                                <th>Nama Siswa</th>
                                <th class="text-center">Status Kehadiran</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1;
                            foreach ($siswa as $s): ?>
                                <tr>
                                    <td><?= $no++; ?></td>
                                    <td><?= $s['nama_lengkap']; ?></td>
                                    <td class="text-center">
                                        <input type="hidden" name="id_siswa[]" value="<?= $s['id_siswa']; ?>">
                                        <div class="btn-group btn-group-toggle" data-toggle="buttons">
                                            <label class="btn btn-outline-success btn-sm active">
                                                <input type="radio" name="status[<?= $s['id_siswa']; ?>]" value="H" checked> H
                                            </label>
                                            <label class="btn btn-outline-warning btn-sm">
                                                <input type="radio" name="status[<?= $s['id_siswa']; ?>]" value="S"> S
                                            </label>
                                            <label class="btn btn-outline-info btn-sm">
                                                <input type="radio" name="status[<?= $s['id_siswa']; ?>]" value="I"> I
                                            </label>
                                            <label class="btn btn-outline-danger btn-sm">
                                                <input type="radio" name="status[<?= $s['id_siswa']; ?>]" value="A"> A
                                            </label>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <button type="submit" class="btn btn-primary btn-block mt-3">Simpan Presensi</button>
            </div>
        </form>
    </div>
</div>
<?= $this->endSection(); ?>