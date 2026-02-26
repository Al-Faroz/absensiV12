<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<style>
    /* --- DEFAULT DESKTOP STYLE --- */
    .table-matrix thead th {
        vertical-align: middle !important;
        text-align: center;
        font-size: 10px;
        padding: 4px;
        background-color: #f8f9fa;
        border: 1px solid #dee2e6;
    }

    .table-matrix tbody td {
        text-align: center;
        font-size: 11px;
        vertical-align: middle;
        border: 1px solid #dee2e6;
        padding: 4px;
        /* Padding diperkecil */
    }

    /* Sticky Columns Logic */
    .sticky-col {
        position: sticky;
        left: 0;
        z-index: 10;
        background: white !important;
        border-right: 2px solid #dee2e6 !important;
        box-shadow: 2px 0 5px rgba(0, 0, 0, 0.05);
        /* Bayangan pemisah */
    }

    /* Kolom NO */
    .sticky-no {
        width: 30px;
        min-width: 30px;
        left: 0;
        text-align: center;
    }

    /* Kolom NAMA (Desktop Default) */
    .sticky-nama {
        width: 180px;
        /* Sedikit dilebarkan di Desktop */
        min-width: 180px;
        left: 30px;
        /* Sesuai lebar sticky-no */
        text-align: left !important;
        padding-left: 8px !important;
        white-space: normal !important;
        /* WAJIB: Agar teks turun ke bawah */
        word-wrap: break-word;
        line-height: 1.2;
    }

    .table-responsive {
        max-height: 70vh;
        overflow: auto;
        border: 1px solid #dee2e6;
    }

    .select-locked {
        background-color: #e9ecef;
        pointer-events: none;
    }

    /* --- MOBILE RESPONSIVE TWEAK (HP ONLY) --- */
    @media (max-width: 768px) {

        /* Perkecil Kolom NO */
        .sticky-no {
            width: 25px;
            min-width: 25px;
            font-size: 9px;
        }

        /* Perkecil Kolom NAMA agar Data Absen Terlihat */
        .sticky-nama {
            width: 100px !important;
            /* Paksa jadi 100px */
            min-width: 100px !important;
            left: 25px !important;
            /* Tempel setelah kolom NO */
            font-size: 9px !important;
            /* Font nama dikecilkan */
            padding-left: 4px !important;
        }

        /* Perkecil Font Data Absen (D/P) */
        .table-matrix tbody td {
            font-size: 9px;
            padding: 2px;
            min-width: 20px;
            /* Pastikan sel absen tidak terlalu gepeng */
        }

        .table-matrix thead th {
            font-size: 8px;
        }
    }
</style>

<div class="container-fluid p-2">
    <div class="card shadow-sm border-0">
        <div class="card-header bg-white d-flex flex-column flex-md-row justify-content-between align-items-center p-3 gap-2">
            <h4 class="card-title mb-0 text-primary"><i class="mdi mdi-file-table"></i> Matrix Presensi</h4>

            <form action="" method="get" class="d-flex flex-wrap gap-2 align-items-center">

                <select name="id_kelas" class="form-select form-select-sm" style="width: 150px;" required
                    <?= ($isWalas && !$isAdmin) ? 'tabindex="-1" aria-disabled="true" class="form-select form-select-sm select-locked"' : '' ?>>
                    <option value="">- Pilih Kelas -</option>
                    <?php foreach ($kelas as $k) : ?>
                        <option value="<?= $k['id_kelas'] ?>" <?= ($k['id_kelas'] == $id_kelas) ? 'selected' : '' ?>>
                            <?= $k['nama_kelas'] ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <select name="bulan" class="form-select form-select-sm" style="width: 120px;">
                    <?php
                    $bulan_list = [1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
                    foreach ($bulan_list as $angka => $nama) :
                    ?>
                        <option value="<?= $angka ?>" <?= ($angka == $bulan_pilih) ? 'selected' : '' ?>><?= $nama ?></option>
                    <?php endforeach; ?>
                </select>

                <select name="tahun" class="form-select form-select-sm" style="width: 100px;">
                    <?php for ($y = date('Y'); $y >= date('Y') - 2; $y--) : ?>
                        <option value="<?= $y ?>" <?= ($y == $tahun_pilih) ? 'selected' : '' ?>><?= $y ?></option>
                    <?php endfor; ?>
                </select>

                <button type="submit" class="btn btn-primary btn-sm">
                    <i class="mdi mdi-filter"></i> Tampilkan
                </button>

                <?php if (!empty($id_kelas)) : ?>
                    <a href="<?= base_url("laporan/exportExcel?id_kelas=$id_kelas&bulan=$bulan_pilih&tahun=$tahun_pilih") ?>" class="btn btn-success btn-sm text-white">
                        <i class="mdi mdi-file-excel"></i> Export Excel
                    </a>
                <?php endif; ?>
            </form>
        </div>

        <div class="card-body p-0">
            <?php if (empty($id_kelas)) : ?>
                <div class="text-center p-5 text-muted">
                    <i class="mdi mdi-filter-outline mdi-48px"></i>
                    <p class="mt-2">Silakan pilih Kelas, Bulan, dan Tahun untuk menampilkan data.</p>
                </div>
            <?php elseif (empty($siswa)) : ?>
                <div class="text-center p-5 text-muted">
                    <i class="mdi mdi-account-off mdi-48px"></i>
                    <p class="mt-2">Tidak ada data siswa di kelas ini pada Tahun Ajaran Aktif.</p>
                </div>
            <?php else : ?>
                <div class="table-responsive">
                    <table class="table table-bordered table-sm table-hover table-matrix mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th rowspan="3" class="sticky-col sticky-no">NO</th>
                                <th rowspan="3" class="sticky-col sticky-nama">NAMA SISWA</th>
                                <th colspan="<?= $jumlah_hari * 2 ?>">TANGGAL (Bulan: <?= $bulan_list[$bulan_pilih] ?>)</th>
                                <th colspan="4" rowspan="2">TOTAL (SESI D)</th>
                            </tr>
                            <tr>
                                <?php for ($d = 1; $d <= $jumlah_hari; $d++) : ?>
                                    <th colspan="2"><?= $d ?></th>
                                <?php endfor; ?>
                            </tr>
                            <tr>
                                <?php for ($d = 1; $d <= $jumlah_hari; $d++) : ?>
                                    <th title="Datang (Pagi)">D</th>
                                    <th title="Pulang (Sore)">P</th>
                                <?php endfor; ?>
                                <th title="Hadir" class="bg-success text-white">H</th>
                                <th title="Sakit" class="bg-primary text-white">S</th>
                                <th title="Izin" class="bg-warning text-white">I</th>
                                <th title="Alpha" class="bg-danger text-white">A</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($siswa as $idx => $s) : ?>
                                <tr>
                                    <td class="sticky-col sticky-no font-weight-bold"><?= $idx + 1 ?></td>
                                    <td class="sticky-col sticky-nama">
                                        <?= $s['nama_lengkap'] ?>
                                    </td>

                                    <?php
                                    $cH = $cS = $cI = $cA = 0;
                                    for ($d = 1; $d <= $jumlah_hari; $d++) :
                                        // Default '-' jika tidak ada data
                                        $stD = $rekap[$s['id_siswa']][$d]['awal'] ?? '-';
                                        $stP = $rekap[$s['id_siswa']][$d]['akhir'] ?? '-';

                                        // Hitung Rekap (Hanya Sesi Awal/D)
                                        if ($stD == 'H') $cH++;
                                        elseif ($stD == 'S') $cS++;
                                        elseif ($stD == 'I') $cI++;
                                        elseif ($stD == 'A') $cA++;

                                        // Styling Sel
                                        $bgD = ($stD == 'A') ? 'bg-danger text-white' : (($stD == '-') ? 'bg-light text-muted' : '');
                                        $bgP = ($stP == 'A') ? 'bg-danger text-white' : (($stP == '-') ? 'bg-light text-muted' : '');
                                    ?>
                                        <td class="<?= $bgD ?>"><?= $stD ?></td>
                                        <td class="<?= $bgP ?>"><?= $stP ?></td>
                                    <?php endfor; ?>

                                    <td class="font-weight-bold bg-light"><?= ($cH > 0) ? $cH : '-' ?></td>
                                    <td class="font-weight-bold bg-light"><?= ($cS > 0) ? $cS : '-' ?></td>
                                    <td class="font-weight-bold bg-light"><?= ($cI > 0) ? $cI : '-' ?></td>
                                    <td class="font-weight-bold bg-light <?= ($cA > 0) ? 'text-danger' : '' ?>"><?= ($cA > 0) ? $cA : '-' ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <div class="mt-2 small text-muted p-2">
                    <i class="mdi mdi-information-outline"></i>
                    <i>Keterangan: <b>D</b> = Datang, <b>P</b> = Pulang. Rekapitulasi jumlah dihitung berdasarkan status kedatangan (D).</i>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
<?= $this->endSection() ?>