<div class="col-md-4 stretch-card grid-margin">
    <div class="card bg-gradient-danger card-img-holder text-white">
        <div class="card-body">
            <img src="<?= base_url('assets/purple/images/dashboard/circle.svg'); ?>" class="card-img-absolute" alt="circle-image" />
            <h4 class="font-weight-normal mb-3">Siswa Aktif <i class="mdi mdi-account-multiple mdi-24px float-end"></i></h4>
            <h2 class="mb-5"><?= $total_siswa ?></h2>
            <h6 class="card-text"><a href="<?= base_url('admin/master/siswa') ?>" class="text-white text-decoration-none">Detail Data</a></h6>
        </div>
    </div>
</div>

<div class="col-md-4 stretch-card grid-margin">
    <div class="card bg-gradient-info card-img-holder text-white">
        <div class="card-body">
            <img src="<?= base_url('assets/purple/images/dashboard/circle.svg'); ?>" class="card-img-absolute" alt="circle-image" />
            <h4 class="font-weight-normal mb-3">Total Guru <i class="mdi mdi-teach mdi-24px float-end"></i></h4>
            <h2 class="mb-5"><?= $total_guru ?></h2>
            <h6 class="card-text"><a href="<?= base_url('admin/master/guru') ?>" class="text-white text-decoration-none">Detail Data</a></h6>
        </div>
    </div>
</div>

<div class="col-md-4 stretch-card grid-margin">
    <div class="card bg-gradient-success card-img-holder text-white">
        <div class="card-body">
            <img src="<?= base_url('assets/purple/images/dashboard/circle.svg'); ?>" class="card-img-absolute" alt="circle-image" />
            <h4 class="font-weight-normal mb-3">Total Kelas <i class="mdi mdi-home-modern mdi-24px float-end"></i></h4>
            <h2 class="mb-5"><?= $total_kelas ?></h2>
            <h6 class="card-text"><a href="<?= base_url('admin/master/kelas') ?>" class="text-white text-decoration-none">Detail Data</a></h6>
        </div>
    </div>
</div>