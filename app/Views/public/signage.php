<?php
// SINKRONISASI DATA REAL DATABASE
if (!isset($summaryGlobal)) $summaryGlobal = ['H' => 0, 'S' => 0, 'I' => 0, 'A' => 0];
$H = $summaryGlobal['H'] ?? 0;
$S = $summaryGlobal['S'] ?? 0;
$I = $summaryGlobal['I'] ?? 0;
$A = $summaryGlobal['A'] ?? 0;
$totalTerabsen = $H + $S + $I + $A;
if (!isset($persentase)) {
    $persentase = ($totalTerabsen > 0) ? round(($H / $totalTerabsen) * 100) : 0;
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>EWS COMMAND CENTER | MTSN 4 JOMBANG</title>

    <link rel="shortcut icon" href="<?= base_url('assets/purple/images/FavIconLogoMtsn4.png') ?>" />
    <link rel="stylesheet" href="<?= base_url('assets/purple/vendors/mdi/css/materialdesignicons.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/purple/vendors/css/vendor.bundle.base.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/purple/css/style.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/custom/css/signage-style.css') ?>">

    <style>
        /* --- GLOBAL STYLE (DEFAULT TV/DESKTOP) --- */
        body {
            background: #0a0c10 !important;
            overflow: hidden;
            font-family: 'Ubuntu', sans-serif;
        }

        .content-wrapper {
            background: #0a0c10 !important;
            padding: 1rem !important;
        }

        .card {
            border-radius: 15px;
            border: 1px solid #1f2937;
            background: #111827;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.5);
        }

        .text-giant {
            font-size: 3.5rem;
            font-weight: 900;
            line-height: 1;
            color: #ef4444;
            text-shadow: 0 0 10px rgba(239, 68, 68, 0.3);
        }

        .rekap-item {
            background: #1f2937;
            border-radius: 12px;
            padding: 10px;
            border-left: 5px solid #3b82f6;
            transition: 0.3s;
        }

        .stat-box {
            text-align: center;
            flex: 1;
        }

        .stat-val {
            font-size: 1.1rem;
            font-weight: 800;
            display: block;
        }

        .stat-label {
            font-size: 0.6rem;
            color: #9ca3af;
            text-transform: uppercase;
        }

        .table-fixed-container {
            height: 62vh;
            overflow: hidden;
            position: relative;
        }

        .scroll-body {
            animation: scrollVerticalBody 50s linear infinite;
        }

        @keyframes scrollVerticalBody {
            0% {
                transform: translateY(0);
            }

            100% {
                transform: translateY(-50%);
            }
        }

        .blink-me {
            animation: blinker 1.2s linear infinite;
        }

        @keyframes blinker {
            50% {
                opacity: 0.2;
            }
        }

        footer.fixed-bottom {
            background: #111827 !important;
            border-top: 1px solid #334155;
            z-index: 9999;
        }

        /* --- MOBILE RESPONSIVE FIX (HP ONLY) --- */
        @media (max-width: 991px) {

            /* 1. RESET LAYOUT & SCROLL */
            body {
                overflow-y: auto !important;
                height: auto !important;
            }

            .container-scroller,
            .container-fluid,
            .content-wrapper {
                width: 100% !important;
                padding: 5px !important;
                margin: 0 !important;
            }

            /* 2. HEADER DASHBOARD */
            .card-body.d-flex {
                flex-direction: column !important;
                text-align: center !important;
                padding: 10px !important;
            }

            .d-flex.align-items-center {
                flex-direction: column !important;
                width: 100%;
            }

            .text-end.ps-4 {
                border: none !important;
                border-top: 1px solid #334155;
                padding-top: 10px !important;
                width: 100%;
                text-align: center !important;
                margin-top: 10px;
            }

            h2.font-weight-bold {
                font-size: 1.1rem !important;
                margin-bottom: 5px !important;
            }

            h1.display-2 {
                font-size: 2.5rem !important;
                margin: 5px 0 !important;
            }

            /* 3. STATISTIK HORIZONTAL (FIXED) */
            .rekap-item .d-flex {
                flex-direction: row !important;
                justify-content: space-around !important;
                width: 100% !important;
            }

            /* 4. SYNC MARGIN & LEBAR (INI KUNCINYA!) */
            /* Target Header Tabel (Langsung di bawah Card) DAN Container Body */
            .card>.table,
            .table-fixed-container {
                width: 95% !important;
                /* Lebar SAMA */
                margin: 0 auto !important;
                /* Posisi SAMA (Tengah) */
            }

            /* Beri jarak bawah khusus untuk container body */
            .table-fixed-container {
                margin-bottom: 15px !important;
                height: 350px !important;
            }

            /* Pastikan Tabel di DALAM Container memenuhi containernya */
            .table-fixed-container .table {
                width: 100% !important;
                margin: 0 !important;
            }

            /* 5. KHUSUS EWS: KUNCI KOLOM (HEADER & BODY) */
            .border-danger .table-ews {
                table-layout: fixed !important;
            }

            /* Definisi Lebar Kolom EWS (Berlaku untuk Header & Body) */
            .border-danger .table-ews th:nth-child(1),
            .border-danger .table-ews td:nth-child(1) {
                width: 10% !important;
            }

            /* No */
            .border-danger .table-ews th:nth-child(2),
            .border-danger .table-ews td:nth-child(2) {
                width: 40% !important;
            }

            /* Nama */
            .border-danger .table-ews th:nth-child(3),
            .border-danger .table-ews td:nth-child(3) {
                width: 20% !important;
            }

            /* Kelas */

            /* Kolom S, I, A */
            .border-danger .table-ews th:nth-child(4),
            .border-danger .table-ews td:nth-child(4),
            .border-danger .table-ews th:nth-child(5),
            .border-danger .table-ews td:nth-child(5),
            .border-danger .table-ews th:nth-child(6),
            .border-danger .table-ews td:nth-child(6) {
                width: 10% !important;
            }

            /* Truncate Nama di HP (Penting agar baris tidak meledak) */
            .border-danger .table-ews td:nth-child(2) {
                white-space: nowrap;
                overflow: hidden;
                text-overflow: ellipsis;
                max-width: 0;
            }

            /* Styling Mobile */
            .table-ews thead th,
            .table-ews tbody td {
                padding: 8px 2px !important;
                font-size: 0.7rem !important;
            }

            .text-giant {
                font-size: 1.5rem !important;
            }

            /* Footer Fix */
            footer.fixed-bottom {
                position: fixed !important;
                bottom: 0;
                width: 100%;
                font-size: 0.7rem !important;
            }

            .content-wrapper {
                padding-bottom: 50px !important;
            }
        }
    </style>
</head>

<body>
    <div class="container-scroller">
        <div class="container-fluid page-body-wrapper full-page-wrapper">
            <div class="content-wrapper">

                <div class="row mb-3">
                    <div class="col-12">
                        <div class="card bg-gradient-dark border-0">
                            <div class="card-body p-3 d-flex justify-content-between align-items-center">
                                <div class="d-flex align-items-center">
                                    <img src="<?= base_url('assets/purple/images/logo_sekolah.png') ?>" style="height: 55px;" class="me-3">
                                    <div>
                                        <h2 class="m-0 font-weight-bold text-white">DASHBOARD PRESENSI <span class="text-info">MTSN 4 JOMBANG</span></h2>
                                        <small class="text-muted font-weight-bold text-uppercase">Presensi Real-time V.12 | <?= date('d F Y') ?></small>
                                    </div>
                                </div>
                                <div class="text-end ps-4" style="border-left: 2px solid #334155;">
                                    <h1 class="m-0 font-weight-bold text-info" id="liveClock"><?= date('H:i:s') ?></h1>
                                    <span class="badge badge-outline-light btn-sm">SESI: AWAL</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">

                    <div class="col-md-3 grid-margin stretch-card">
                        <div class="d-flex flex-column w-100">
                            <div class="card mb-3 flex-grow-0 border-primary">
                                <div class="card-body text-center p-3">
                                    <h6 class="card-title text-primary">Total Kehadiran</h6>
                                    <h1 class="display-2 font-weight-bold text-white my-2"><?= $persentase ?>%</h1>

                                    <div class="row g-2">
                                        <div class="col-6">
                                            <div class="p-2 rounded bg-gradient-success text-white shadow-sm">
                                                <small class="stat-label d-block text-white">Hadir</small><b><?= $H ?></b>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="p-2 rounded bg-gradient-danger text-white shadow-sm blink-me">
                                                <small class="stat-label d-block text-white">Alfa</small><b><?= $A ?></b>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="p-2 rounded bg-gradient-warning text-dark shadow-sm">
                                                <small class="stat-label d-block text-dark">Sakit</small><b><?= $S ?></b>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="p-2 rounded bg-gradient-info text-white shadow-sm">
                                                <small class="stat-label d-block text-white">Izin</small><b><?= $I ?></b>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="card flex-grow-1 border-info">
                                <div class="card-body p-3">
                                    <h6 class="card-title mb-3">Statistik Per Kelas</h6>
                                    <?php foreach (['7', '8', '9'] as $j):
                                        $dj = $statsJenjang[$j] ?? ['S' => 0, 'I' => 0, 'A' => 0]; ?>
                                        <div class="rekap-item mb-2">
                                            <div class="font-weight-bold text-info mb-1 small">KELAS <?= $j ?></div>
                                            <div class="d-flex justify-content-between align-items-center">
                                                <div class="stat-box"><span class="stat-label">S</span><span class="stat-val text-warning"><?= $dj['S'] ?></span></div>
                                                <div class="stat-box border-start border-end border-secondary"><span class="stat-label">I</span><span class="stat-val text-info"><?= $dj['I'] ?></span></div>
                                                <div class="stat-box"><span class="stat-label">A</span><span class="stat-val text-danger"><?= $dj['A'] ?></span></div>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6 grid-margin stretch-card">
                        <div class="card border-danger">
                            <div class="card-header bg-transparent p-3 border-bottom border-secondary">
                                <h4 class="m-0 text-danger font-weight-bold">
                                    <i class="mdi mdi-alert-decagram"></i> Early Warning System (EWS)
                                </h4>
                                <h5 class="m-0 text-danger font-weight-bold">
                                    20 Siswa Dengan Ketidakhadiran Tertinggi dalam 14 Hari Terakhir
                                </h5>
                            </div>

                            <table class="table table-dark table-ews m-0" style="table-layout: fixed;">
                                <thead>
                                    <tr>
                                        <th width="8%">#</th>
                                        <th width="42%">NAMA SISWA</th>
                                        <th width="20%" class="text-center">KELAS</th>
                                        <th width="10%" class="text-center text-warning">S</th>
                                        <th width="10%" class="text-center text-info">I</th>
                                        <th width="10%" class="text-center text-danger" style="background: #2d0a0a !important;">ALFA</th>
                                    </tr>
                                </thead>
                            </table>

                            <div class="table-fixed-container">
                                <div class="scroll-body">
                                    <table class="table table-dark table-ews table-striped m-0" style="table-layout: fixed;">
                                        <tbody>
                                            <?php
                                            $no = 1;
                                            if (!empty($radarEWS)) :
                                                foreach ($radarEWS as $row):
                                            ?>
                                                    <tr>
                                                        <td width="8%"><?= $no++ ?></td>
                                                        <td width="42%" class="font-weight-bold text-white text-uppercase text-truncate"><?= $row['nama_lengkap'] ?></td>
                                                        <td width="20%" class="text-center"><span class="badge badge-outline-info"><?= $row['nama_kelas'] ?></span></td>
                                                        <td width="10%" class="text-center"><?= $row['sakit'] ?></td>
                                                        <td width="10%" class="text-center"><?= $row['izin'] ?></td>
                                                        <td width="10%" class="text-center text-giant <?= ($row['alfa'] > 0) ? 'blink-me' : '' ?>">
                                                            <?= $row['alfa'] ?>
                                                        </td>
                                                    </tr>
                                                <?php
                                                endforeach;
                                            else:
                                                ?>
                                                <tr>
                                                    <td colspan="6" class="text-center py-5 text-white">TIDAK ADA DATA (14 HARI TERAKHIR)</td>
                                                </tr>
                                            <?php endif; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3 grid-margin stretch-card">
                        <div class="card border-success">
                            <div class="card-header bg-transparent p-3 border-bottom border-secondary text-center">
                                <h6 class="card-title m-0 text-success">Monitoring Kelas (%)</h6>
                            </div>
                            <table class="table table-dark table-ews m-0">
                                <thead>
                                    <tr>
                                        <th>KELAS</th>
                                        <th class="text-end">HADIR</th>
                                    </tr>
                                </thead>
                            </table>
                            <div class="table-fixed-container" style="height: 65vh;">
                                <div class="scroll-body">
                                    <table class="table table-dark table-sm table-striped m-0">
                                        <tbody>
                                            <?php foreach (array_merge($listKelas, $listKelas) as $lk):
                                                $pK = ($lk['total'] > 0) ? round(($lk['hadir'] / $lk['total']) * 100) : 0;
                                                $color = ($pK < 80) ? 'text-danger' : 'text-success';
                                            ?>
                                                <tr>
                                                    <td class="ps-3 py-3 font-weight-bold text-white"><?= $lk['nama_kelas'] ?></td>
                                                    <td class="text-end pe-3 py-3 font-weight-bold <?= $color ?> h4"><?= $pK ?>%</td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
            <footer class="fixed-bottom bg-dark text-white-50 py-2">
                <marquee scrollamount="7" class="small font-weight-bold text-uppercase">
                    <span class="text-info">MTS NEGERI 4 JOMBANG COMMAND CENTER</span> &nbsp; | &nbsp;
                    TOTAL DATA MASUK: <span class="text-success"><?= $totalTerabsen ?></span> &nbsp; | &nbsp;
                    UPDATE SISTEM OTOMATIS TIAP 5 MENIT
                </marquee>
            </footer>
        </div>
    </div>

    <script src="<?= base_url('assets/purple/vendors/js/vendor.bundle.base.js') ?>"></script>
    <script>
        setInterval(() => {
            document.getElementById('liveClock').innerText = new Date().toLocaleTimeString('id-ID');
        }, 1000);
        setTimeout(() => {
            location.reload();
        }, 300000);
    </script>
</body>

</html>