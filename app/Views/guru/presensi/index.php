<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<style>
    .compact-mode {
        font-size: 0.875rem;
    }

    .btn-group-absen .btn {
        padding: 0.5rem;
        font-weight: bold;
    }

    .btn-check:checked+.btn-outline-success {
        background-color: #1bcfb4 !important;
        color: white;
    }

    .btn-check:checked+.btn-outline-warning {
        background-color: #fed713 !important;
        color: white;
    }

    .btn-check:checked+.btn-outline-info {
        background-color: #8f5fe8 !important;
        color: white;
    }

    .btn-check:checked+.btn-outline-danger {
        background-color: #fe7c96 !important;
        color: white;
    }

    .sticky-action {
        position: fixed;
        bottom: 20px;
        right: 20px;
        z-index: 999;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.3);
    }

    .nav-pills .nav-link.active {
        background: linear-gradient(to right, #da8cff, #9a55ff);
        color: white;
        font-weight: bold;
    }
</style>

<div class="compact-mode">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h4 class="font-weight-bold mb-0 text-primary">Presensi Harian</h4>
            <small class="text-muted"><i class="mdi mdi-calendar"></i> <?= $tgl_indo ?></small>
        </div>
    </div>

    <?php if (session()->getFlashdata('success')) : ?>
        <div class="alert alert-success p-2 small"><i class="mdi mdi-check"></i> <?= session()->getFlashdata('success'); ?></div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('error')) : ?>
        <div class="alert alert-danger p-2 small"><i class="mdi mdi-alert"></i> <?= session()->getFlashdata('error'); ?></div>
    <?php endif; ?>

    <div class="card shadow-sm border-0">
        <div class="card-header bg-white border-0 pb-0">
            <ul class="nav nav-pills nav-fill" role="tablist">
                <li class="nav-item">
                    <button class="nav-link active" id="tab-input-btn" data-bs-toggle="pill" data-bs-target="#tab-input" type="button">INPUT BARU</button>
                </li>
                <?php if ($akses_revisi): ?>
                    <li class="nav-item">
                        <button class="nav-link" id="tab-update-btn" data-bs-toggle="pill" data-bs-target="#tab-update" type="button">REVISI</button>
                    </li>
                <?php endif; ?>
            </ul>
        </div>

        <div class="card-body pt-3">
            <div class="tab-content">

                <div class="tab-pane fade show active" id="tab-input">
                    <div class="row g-2 mb-3 bg-light p-3 rounded">
                        <div class="col-6 col-md-4">
                            <label class="small font-weight-bold">Tanggal</label>
                            <input type="date" id="tgl_input" class="form-control form-control-sm"
                                value="<?= $tgl_sekarang ?>"
                                <?= ($bisa_ganti_tanggal) ? '' : 'readonly' ?>>
                        </div>
                        <div class="col-6 col-md-4">
                            <label class="small font-weight-bold">Sesi</label>
                            <select id="sesi_input" class="form-select form-select-sm">
                                <option value="awal">Sesi 1 (Pagi)</option>
                                <option value="akhir">Sesi 2 (Siang)</option>
                            </select>
                        </div>
                        <div class="col-12 col-md-4">
                            <label class="small font-weight-bold">Kelas</label>
                            <select id="kelas_input" class="form-select form-select-sm">
                                <option value="">-- Pilih Kelas --</option>
                                <?php foreach ($kelas_list as $k): ?><option value="<?= $k['id_kelas'] ?>"><?= $k['nama_kelas'] ?></option><?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-12 mt-2">
                            <button class="btn btn-primary btn-sm w-100" type="button" id="btnLoadInput">
                                <i class="mdi mdi-magnify"></i> TAMPILKAN SISWA
                            </button>
                        </div>
                    </div>

                    <div id="search_container_input" class="mb-3 d-none">
                        <input type="text" id="search_input" class="form-control form-control-sm border-primary" placeholder="🔍 Cari Nama Siswa...">
                    </div>

                    <form action="<?= base_url('presensi/simpan') ?>" method="post">
                        <?= csrf_field() ?>
                        <input type="hidden" name="mode_penyimpanan" value="baru">
                        <input type="hidden" name="tanggal" id="h_tanggal">
                        <input type="hidden" name="sesi" id="h_sesi">
                        <input type="hidden" name="id_kelas" id="h_kelas">

                        <div id="loader_input" class="text-center d-none py-3">
                            <div class="spinner-border text-primary spinner-border-sm"></div> Memuat...
                        </div>
                        <div id="area_input"></div>
                        <button type="submit" id="btnSimpanInput" class="btn btn-gradient-primary btn-lg rounded-pill sticky-action d-none px-4 shadow">SIMPAN PRESENSI</button>
                    </form>
                </div>

                <?php if ($akses_revisi): ?>
                    <div class="tab-pane fade" id="tab-update">
                        <div class="row g-2 mb-3 bg-light p-3 rounded">
                            <div class="col-6 col-md-4">
                                <label class="small font-weight-bold">Tanggal</label>
                                <input type="date" id="tgl_update" class="form-control form-control-sm" value="<?= $tgl_sekarang ?>">
                            </div>
                            <div class="col-6 col-md-4">
                                <label class="small font-weight-bold">Sesi</label>
                                <select id="sesi_update" class="form-select form-select-sm">
                                    <option value="awal">Sesi 1 (Pagi)</option>
                                    <option value="akhir">Sesi 2 (Siang)</option>
                                </select>
                            </div>
                            <div class="col-12 col-md-4"><label class="small font-weight-bold">Kelas</label><select id="kelas_update" class="form-select form-select-sm">
                                    <option value="">-- Pilih --</option><?php foreach ($kelas_list as $k): ?><option value="<?= $k['id_kelas'] ?>"><?= $k['nama_kelas'] ?></option><?php endforeach; ?>
                                </select></div>
                            <div class="col-12 mt-2"><button class="btn btn-info btn-sm w-100 text-white" id="btnLoadUpdate"><i class="mdi mdi-magnify"></i> CEK DATA</button></div>
                        </div>

                        <div id="search_container_update" class="mb-3 d-none">
                            <input type="text" id="search_update" class="form-control form-control-sm border-info" placeholder="🔍 Cari Nama Siswa...">
                        </div>

                        <form action="<?= base_url('presensi/simpan') ?>" method="post">
                            <?= csrf_field() ?>
                            <input type="hidden" name="mode_penyimpanan" value="revisi">
                            <input type="hidden" name="tanggal" id="h_tanggal_u">
                            <input type="hidden" name="sesi" id="h_sesi_u">
                            <input type="hidden" name="id_kelas" id="h_kelas_u">

                            <div id="loader_update" class="text-center d-none py-3">
                                <div class="spinner-border text-info spinner-border-sm"></div> Memuat...
                            </div>
                            <div id="area_update"></div>
                            <button type="submit" id="btnSimpanUpdate" class="btn btn-gradient-warning btn-lg rounded-pill sticky-action d-none px-4 shadow">UPDATE DATA</button>
                        </form>
                    </div>
                <?php endif; ?>

            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    $(document).ready(function() {

        // --- [BARU] LOGIKA AUTO LOAD DARI DASHBOARD ---
        // Menangkap variabel PHP yang dikirim controller
        let autoKelas = '<?= $auto_kelas ?? '' ?>';
        let autoSesi = '<?= $auto_sesi ?? 'awal' ?>';

        if (autoKelas) {
            // 1. Set Nilai Dropdown
            $('#kelas_input').val(autoKelas).trigger('change');
            $('#sesi_input').val(autoSesi).trigger('change');

            // 2. [BARU] KUNCI DROPDOWN AGAR TIDAK BISA DIGANTI
            $('#kelas_input').prop('disabled', true);
            $('#sesi_input').prop('disabled', true);

            // Tambahkan visual lock (gembok) agar lebih jelas
            $('#kelas_input').parent().append('<small class="text-danger font-weight-bold"><i class="mdi mdi-lock"></i> Terkunci sesuai jadwal</small>');

            // 3. Beri efek visual sukses
            $('#kelas_input').addClass('border-success bg-light text-success font-weight-bold');

            // 4. Otomatis Klik Tombol 'TAMPILKAN SISWA'
            setTimeout(function() {
                $('#btnLoadInput').click();
            }, 300);
        }
        // --- [END LOGIKA AUTO LOAD] ---

        // --- [BARU] PERINGATAN JIKA PILIH KELAS BEDA DARI JADWAL ---
        $('#kelas_input').on('change', function() {
            let selectedClass = $(this).val();

            // Logic warning hanya jalan jika ada autoKelas (Jadwal Khusus Aktif)
            if (autoKelas && selectedClass !== autoKelas) {

                // Ambil nama kelas jadwal asli untuk pesan
                let namaKelasAsli = $("#kelas_input option[value='" + autoKelas + "']").text();

                // Tampilkan Warning (Toast)
                Swal.fire({
                    icon: 'warning',
                    title: 'Peringatan Jadwal',
                    html: 'Anda memilih kelas yang <b>berbeda</b> dari jadwal otomatis Anda saat ini.<br>Jadwal Seharusnya: <b>' + namaKelasAsli + '</b>',
                    toast: true,
                    position: 'top-end',
                    showConfirmButton: false,
                    timer: 5000,
                    timerProgressBar: true,
                    background: '#fff3cd', // Warna kuning warning
                    color: '#856404'
                });

                // Hapus efek visual hijau karena sudah diganti
                $('#kelas_input').removeClass('border-success bg-light text-success font-weight-bold');
            }
        });
        // --- [END LOGIC PERINGATAN] ---


        // --- LOGIC TAB INPUT ---
        $('#btnLoadInput').click(function() {
            let k = $('#kelas_input').val();
            let s = $('#sesi_input').val();
            let t = $('#tgl_input').val();
            if (!k) {
                alert('Pilih kelas dulu!');
                return;
            }

            $('#h_kelas').val(k);
            $('#h_sesi').val(s);
            $('#h_tanggal').val(t);
            $('#loader_input').removeClass('d-none');
            $('#area_input').html('');
            $('#btnSimpanInput').addClass('d-none');
            $('#search_container_input').addClass('d-none');

            $.get('<?= base_url("presensi/load_siswa_input") ?>', {
                    id_kelas: k,
                    sesi: s,
                    tanggal: t
                })
                .done(function(res) {
                    $('#loader_input').addClass('d-none');
                    $('#area_input').html(res);
                    if (res.indexOf('input type="radio"') > -1) {
                        $('#btnSimpanInput').removeClass('d-none');
                        $('#search_container_input').removeClass('d-none');
                    }
                })
                .fail(function() {
                    $('#loader_input').addClass('d-none');
                    alert('Gagal koneksi.');
                });
        });

        // SEARCH INPUT
        $('#search_input').on('keyup', function() {
            var value = $(this).val().toLowerCase();
            $("#area_input .siswa-card").filter(function() {
                $(this).toggle($(this).attr('data-nama').indexOf(value) > -1)
            });
        });

        // --- LOGIC TAB REVISI ---
        <?php if ($akses_revisi): ?>
            $('#btnLoadUpdate').click(function() {
                let k = $('#kelas_update').val();
                let s = $('#sesi_update').val();
                let t = $('#tgl_update').val();
                if (!k || !t) {
                    alert('Pilih Kelas & Tanggal!');
                    return;
                }

                $('#h_kelas_u').val(k);
                $('#h_sesi_u').val(s);
                $('#h_tanggal_u').val(t);
                $('#loader_update').removeClass('d-none');
                $('#area_update').html('');
                $('#btnSimpanUpdate').addClass('d-none');
                $('#search_container_update').addClass('d-none');

                $.ajax({
                    url: '<?= base_url("presensi/load_siswa_update") ?>',
                    data: {
                        id_kelas: k,
                        sesi: s,
                        tanggal: t
                    },
                    cache: false,
                    success: function(res) {
                        $('#loader_update').addClass('d-none');
                        $('#area_update').html(res);
                        if (res.indexOf('input type="radio"') > -1) {
                            $('#btnSimpanUpdate').removeClass('d-none');
                            $('#search_container_update').removeClass('d-none');
                        }
                    }
                });
            });

            $('#search_update').on('keyup', function() {
                var value = $(this).val().toLowerCase();
                $("#area_update .siswa-card").filter(function() {
                    $(this).toggle($(this).attr('data-nama').indexOf(value) > -1)
                });
            });
        <?php endif; ?>
    });
</script>
<?= $this->endSection() ?>