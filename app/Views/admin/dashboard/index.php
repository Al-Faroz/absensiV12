<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="page-header mb-3">
    <h3 class="page-title text-base">
        <span class="page-title-icon bg-gradient-primary text-white me-2">
            <i class="mdi mdi-home"></i>
        </span> Dashboard
    </h3>
    <nav aria-label="breadcrumb">
        <span class="text-muted small">Tahun Ajaran: <b class="text-primary"><?= $ta_aktif ?></b></span>
    </nav>
</div>

<?php if (isset($jadwal_khusus) && !empty($jadwal_khusus)): ?>
    <div class="row mb-4">
        <div class="col-12">
            <div class="card bg-gradient-danger card-img-holder text-white shadow-lg" style="border: none; position: relative; overflow: hidden;">
                <div class="card-body p-4">
                    <img src="<?= base_url('assets/purple/images/dashboard/circle.svg'); ?>" class="card-img-absolute" alt="circle-image" style="opacity: 0.3;" />

                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <div class="d-flex align-items-center mb-2">
                                <i class="mdi mdi-alarm-check mdi-48px me-3"></i>
                                <div>
                                    <h2 class="font-weight-bold mb-0">JADWAL ABSENSI AKTIF!</h2>
                                    <h4 class="mb-0 text-white-50">Sesi <?= ($jadwal_khusus['sesi'] == '1') ? 'PAGI (Pertama)' : 'SORE (Terakhir)' ?> - Kelas <?= $jadwal_khusus['nama_kelas'] ?></h4>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 text-md-end mt-3 mt-md-0 position-relative" style="z-index: 2;">
                            <a href="<?= base_url('presensi?auto_kelas=' . $jadwal_khusus['id_kelas']) ?>" class="btn btn-light btn-lg font-weight-bold text-danger w-100 shadow-sm">
                                <i class="mdi mdi-pencil-box-outline me-2"></i> INPUT ABSEN SEKARANG
                            </a>
                        </div>
                    </div>

                    <p class="mt-3 mb-0 small text-white-50">
                        <i class="mdi mdi-information-outline"></i> Sistem mendeteksi jadwal khusus Anda saat ini.
                    </p>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>


<?php if (in_array($role, ['admin', 'operator'])): ?>
    <div class="row mb-4">
        <div class="col-12">
            <div class="card shadow-sm border-0" style="background: linear-gradient(87deg, #11cdef 0, #1171ef 100%) !important;">
                <div class="card-body p-4">
                    <div class="row align-items-center">
                        <div class="col-md-4">
                            <h4 class="text-white font-weight-bold mb-1"><i class="mdi mdi-account-search"></i> Cek Data Siswa</h4>
                            <p class="text-white-50 mb-0 small">Pencarian data global (Semua Kelas).</p>
                        </div>
                        <div class="col-md-8 mt-3 mt-md-0">
                            <div class="form-group mb-0">
                                <select class="form-control select2" id="quick_search_siswa" style="width: 100%;"></select>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row d-none" id="result_profile_card">
        <div class="col-md-4 grid-margin stretch-card">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <div class="mb-3">
                        <div class="avatar-char bg-primary text-white rounded-circle d-flex align-items-center justify-content-center mx-auto" style="width:80px; height:80px; font-size:32px; font-weight:bold;">
                            <span id="p_initial">A</span>
                        </div>
                        <span class="badge badge-primary mt-3" id="p_kelas">-</span>
                    </div>
                    <h4 class="font-weight-bold mb-1" id="p_nama">Nama Siswa</h4>
                    <p class="text-muted small mb-4" id="p_nis">NIS/NISN</p>
                    <div class="text-start border-top pt-3">
                        <div class="d-flex justify-content-between mb-2">
                            <small class="text-muted">TTL</small>
                            <small class="font-weight-bold" id="p_ttl">-</small>
                        </div>
                        <div class="d-flex justify-content-between">
                            <small class="text-muted">Alamat</small>
                            <small class="font-weight-bold" id="p_alamat">-</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-8 grid-margin stretch-card">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h5 class="card-title text-primary"><i class="mdi mdi-chart-bar"></i> Statistik Semester Ini</h5>
                    <div class="row text-center mb-4">
                        <div class="col-3">
                            <div class="bg-light p-3 rounded">
                                <h3 class="text-success font-weight-bold mb-0" id="s_hadir">-</h3><small class="text-muted" style="font-size: 10px;">HADIR</small>
                            </div>
                        </div>
                        <div class="col-3">
                            <div class="bg-light p-3 rounded">
                                <h3 class="text-warning font-weight-bold mb-0" id="s_sakit">0</h3><small class="text-muted" style="font-size: 10px;">SAKIT</small>
                            </div>
                        </div>
                        <div class="col-3">
                            <div class="bg-light p-3 rounded">
                                <h3 class="text-info font-weight-bold mb-0" id="s_izin">0</h3><small class="text-muted" style="font-size: 10px;">IZIN</small>
                            </div>
                        </div>
                        <div class="col-3">
                            <div class="bg-danger p-3 rounded text-white">
                                <h3 class="font-weight-bold mb-0" id="s_alpa">0</h3><small class="text-white-50" style="font-size: 10px;">ALPA</small>
                            </div>
                        </div>
                    </div>
                    <h6 class="card-title text-danger small"><i class="mdi mdi-history"></i> Riwayat Absensi</h6>
                    <div class="table-responsive">
                        <table class="table table-sm table-borderless">
                            <thead>
                                <tr class="text-muted border-bottom">
                                    <th>Tanggal</th>
                                    <th>Sesi</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody id="history_list"></tbody>
                        </table>
                        <p id="no_history_msg" class="text-center text-muted small mt-3 d-none">* Tidak ada data.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>


<?= $this->include('admin/dashboard/role/_' . $role) ?>

<?= $this->endSection() ?>


<?= $this->section('scripts') ?>
<?php if (in_array($role, ['admin', 'operator'])): ?>
    <script>
        $(document).ready(function() {
            // Init Select2 hanya jika elemennya ada (untuk jaga-jaga)
            if ($('#quick_search_siswa').length) {
                $('#quick_search_siswa').select2({
                    theme: 'bootstrap-5',
                    placeholder: '🔍 Cari Nama Siswa / NIS / NISN...',
                    minimumInputLength: 3,
                    language: {
                        inputTooShort: function() {
                            return "Ketik minimal 3 karakter...";
                        },
                        noResults: function() {
                            return "Siswa tidak ditemukan.";
                        },
                        searching: function() {
                            return "Mencari...";
                        }
                    },
                    ajax: {
                        url: '<?= base_url("admin/dashboard/ajax_cari_siswa") ?>',
                        dataType: 'json',
                        delay: 250,
                        data: function(params) {
                            return {
                                q: params.term
                            };
                        },
                        processResults: function(data) {
                            return {
                                results: data.results
                            };
                        },
                        cache: true
                    }
                });

                $('#quick_search_siswa').on('select2:select', function(e) {
                    var data = e.params.data;
                    Swal.fire({
                        title: 'Memuat Data...',
                        allowOutsideClick: false,
                        didOpen: () => {
                            Swal.showLoading()
                        }
                    });

                    $.ajax({
                        url: '<?= base_url("admin/dashboard/ajax_get_profil_siswa") ?>',
                        data: {
                            id_siswa: data.id
                        },
                        success: function(res) {
                            Swal.close();
                            if (res.error) {
                                Swal.fire('Error', res.error, 'error');
                                return;
                            }

                            $('#p_nama').text(res.siswa.nama_lengkap);
                            $('#p_nis').text(res.siswa.nis_lokal + ' / ' + res.siswa.nisn);
                            $('#p_ttl').text((res.siswa.tempat_lahir || '') + ', ' + (res.siswa.tanggal_lahir || ''));
                            $('#p_alamat').text(res.siswa.nama_alamat || '-');
                            $('#p_kelas').text(res.kelas);
                            $('#p_initial').text(res.siswa.nama_lengkap.charAt(0));

                            $('#s_sakit').text(res.stats.S);
                            $('#s_izin').text(res.stats.I);
                            $('#s_alpa').text(res.stats.A);

                            var html = '';
                            if (res.history.length > 0) {
                                $('#no_history_msg').addClass('d-none');
                                res.history.forEach(function(h) {
                                    var badge = '';
                                    if (h.status == 'S') badge = '<span class="badge badge-warning">Sakit</span>';
                                    else if (h.status == 'I') badge = '<span class="badge badge-info">Izin</span>';
                                    else if (h.status == 'A') badge = '<span class="badge badge-danger">Alpa</span>';
                                    else if (h.status == 'T') badge = '<span class="badge badge-secondary">Terlambat</span>';
                                    html += '<tr><td>' + h.tanggal_indo + '</td><td>' + h.sesi.toUpperCase() + '</td><td>' + badge + '</td></tr>';
                                });
                            } else {
                                $('#no_history_msg').removeClass('d-none');
                            }
                            $('#history_list').html(html);
                            $('#result_profile_card').removeClass('d-none');
                        }
                    });
                });

                $('#quick_search_siswa').on('select2:clear', function(e) {
                    $('#result_profile_card').addClass('d-none');
                });
            }
        });
    </script>
<?php endif; ?>
<?= $this->endSection() ?>