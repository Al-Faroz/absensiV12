<?php

namespace App\Controllers\Guru;

use App\Controllers\BaseController;
use App\Models\TahunAjaranModel;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;

class Laporan extends BaseController
{
    public function index()
    {
        $db = \Config\Database::connect();
        $taModel = new TahunAjaranModel();

        // 1. DATA USER
        $id_guru = session()->get('id_guru');
        $role    = strtolower(session()->get('role'));

        // 2. TAHUN AJARAN AKTIF
        $ta_aktif = $taModel->getAktif();
        if (!$ta_aktif) {
            return redirect()->to('dashboard')->with('error', 'Tahun Ajaran Aktif tidak ditemukan!');
        }
        $id_ta = $ta_aktif['id_tahun'];

        // 3. CEK WALAS
        $waliData = $db->table('mapping_wali')
            ->where(['id_guru' => $id_guru, 'id_ta' => $id_ta])
            ->get()->getRowArray();
        $isWalas = !empty($waliData);
        $isAdmin = in_array($role, ['admin', 'operator']);

        // 4. TANGKAP FILTER INPUT (GET)
        // Default: Bulan sekarang, Tahun sekarang
        $id_kelas_input = $this->request->getGet('id_kelas');
        $bulan_input    = $this->request->getGet('bulan') ?? date('n');
        $tahun_input    = $this->request->getGet('tahun') ?? date('Y');

        // 5. LOGIKA LIST KELAS & HAK AKSES
        $kelas = [];
        if ($isAdmin) {
            $kelas = $db->table('kelas')->orderBy('nama_kelas', 'ASC')->get()->getResultArray();
        } elseif ($isWalas) {
            // Walas hanya dapat kelasnya sendiri
            $kelas = $db->table('kelas')->where('id_kelas', $waliData['id_kelas'])->get()->getResultArray();
            // PAKSA id_kelas jadi milik walas (Security)
            $id_kelas_input = $waliData['id_kelas'];
        } else {
            return redirect()->to('dashboard')->with('error', 'Akses ditolak.');
        }

        // 6. QUERY DATA UTAMA (Hanya jika ada kelas terpilih)
        $siswa = [];
        $rekap = [];
        $jumlah_hari = 0;

        if (!empty($id_kelas_input)) {
            // Ambil Siswa
            $siswa = $db->table('anggota_kelas')
                ->select('siswa.id_siswa, siswa.nama_lengkap')
                ->join('siswa', 'siswa.id_siswa = anggota_kelas.id_siswa')
                ->where(['anggota_kelas.id_kelas' => $id_kelas_input, 'anggota_kelas.id_ta' => $id_ta])
                ->orderBy('siswa.nama_lengkap', 'ASC')
                ->get()->getResultArray();

            // Ambil Data Presensi (Sesuai Bulan & Tahun)
            $presensi = $db->table('presensi')
                ->where('id_kelas', $id_kelas_input)
                ->where('MONTH(tanggal)', $bulan_input)
                ->where('YEAR(tanggal)', $tahun_input)
                ->get()->getResultArray();

            // Mapping Data ke Array Rekap [siswa][tgl][sesi]
            foreach ($presensi as $p) {
                $tgl = (int)date('j', strtotime($p['tanggal']));
                $rekap[$p['id_siswa']][$tgl][$p['sesi']] = $p['status'];
            }

            // Hitung Jumlah Hari dalam bulan tsb
            $jumlah_hari = (int)date('t', mktime(0, 0, 0, $bulan_input, 1, $tahun_input));
        }

        // 7. KIRIM SEMUA VARIABEL KE VIEW
        $data = [
            'title'       => 'Laporan Rekapitulasi Absensi',
            'kelas'       => $kelas,
            'id_kelas'    => $id_kelas_input, // [FIX] Variabel ini yang dicari View
            'bulan_pilih' => $bulan_input,    // [FIX] Variabel ini yang dicari View
            'tahun_pilih' => $tahun_input,    // [FIX] Variabel ini yang dicari View
            'siswa'       => $siswa,          // [FIX] Data siswa untuk tabel
            'rekap'       => $rekap,          // [FIX] Data absensi untuk tabel
            'jumlah_hari' => $jumlah_hari,    // [FIX] Untuk colspan header
            'isAdmin'     => $isAdmin,
            'isWalas'     => $isWalas
        ];

        return view('guru/laporan/matrix', $data);
    }

    // GANTI SIGNATURE MENJADI NULLABLE AGAR TIDAK ERROR "TOO FEW ARGUMENTS"
    public function exportExcel()
    {
        $db = \Config\Database::connect();
        $taModel = new TahunAjaranModel();

        // 1. TANGKAP INPUT (Sesuai kode asli yang sudah jalan)
        $id_kelas    = $this->request->getGet('id_kelas');
        $bulan_input = $this->request->getGet('bulan');
        $tahun       = $this->request->getGet('tahun');

        if (empty($id_kelas) || empty($bulan_input) || empty($tahun)) {
            return redirect()->back()->with('error', 'Mohon lengkapi filter laporan.');
        }

        // 2. DATA KELAS & TAHUN
        $dtKelas = $db->table('kelas')->where('id_kelas', $id_kelas)->get()->getRowArray();
        $nama_kelas_str = $dtKelas ? $dtKelas['nama_kelas'] : 'Unknown';

        // Nama Bulan Manual
        $list_bulan = [
            1 => 'Januari',
            2 => 'Februari',
            3 => 'Maret',
            4 => 'April',
            5 => 'Mei',
            6 => 'Juni',
            7 => 'Juli',
            8 => 'Agustus',
            9 => 'September',
            10 => 'Oktober',
            11 => 'November',
            12 => 'Desember'
        ];
        $bulan_angka = (int)$bulan_input;
        $nama_bulan_str = isset($list_bulan[$bulan_angka]) ? $list_bulan[$bulan_angka] : 'Bulan_' . $bulan_angka;

        $ta_aktif = $taModel->getAktif();
        $id_ta = $ta_aktif['id_tahun'];

        // 3. QUERY SISWA (Logic Asli: Pakai id_ta, bukan id_tahun)
        $siswa = $db->table('anggota_kelas')
            ->select('siswa.id_siswa, siswa.nama_lengkap, siswa.nisn, siswa.jk')
            ->join('siswa', 'siswa.id_siswa = anggota_kelas.id_siswa')
            ->where(['anggota_kelas.id_kelas' => $id_kelas, 'anggota_kelas.id_ta' => $id_ta])
            ->orderBy('siswa.nama_lengkap', 'ASC')
            ->get()->getResultArray();

        // 4. QUERY PRESENSI
        $presensi_raw = $db->table('presensi')
            ->where('id_kelas', $id_kelas)
            ->where('MONTH(tanggal)', $bulan_input)
            ->where('YEAR(tanggal)', $tahun)
            ->get()->getResultArray();

        // Mapping Presensi
        $dataMap = [];
        foreach ($presensi_raw as $p) {
            $tgl = (int)date('j', strtotime($p['tanggal']));
            $sesi = $p['sesi'];
            $dataMap[$p['id_siswa']][$tgl][$sesi] = $p['status'];
        }

        $jumlah_hari = (int)date('t', mktime(0, 0, 0, $bulan_angka, 1, $tahun));

        // 5. MULAI EXCEL
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // === BAGIAN YANG DIREVISI (HEADER STYLE & WIDTH) ===

        // A. Header Utama (No Merge, Bold, Size 16)
        $sheet->setCellValue('A1', 'REKAPITULASI KEHADIRAN SISWA');
        $sheet->setCellValue('A2', 'KELAS : ' . $nama_kelas_str);
        $sheet->setCellValue('A3', 'PERIODE : ' . strtoupper($nama_bulan_str) . ' ' . $tahun);

        // Apply Style Header A1-A3
        $sheet->getStyle('A1:A3')->applyFromArray([
            'font' => [
                'bold' => true,
                'size' => 16,
            ]
        ]);

        // B. Set Lebar Kolom Utama
        $sheet->getColumnDimension('A')->setWidth(4);  // NO
        $sheet->getColumnDimension('B')->setWidth(32); // NAMA SISWA

        // C. Header Tabel (Row 5 & 6)
        $row = 5;
        $sheet->setCellValue('A' . $row, 'NO');
        $sheet->setCellValue('B' . $row, 'NAMA SISWA');
        $sheet->mergeCells('A' . $row . ':A' . ($row + 1));
        $sheet->mergeCells('B' . $row . ':B' . ($row + 1));

        // D. Loop Tanggal (Set Width 2)
        $colIndex = 3;
        for ($d = 1; $d <= $jumlah_hari; $d++) {
            $colString = Coordinate::stringFromColumnIndex($colIndex);
            $sheet->setCellValue($colString . $row, $d);

            $sheet->setCellValue($colString . ($row + 1), 'D');
            $sheet->setCellValue(Coordinate::stringFromColumnIndex($colIndex + 1) . ($row + 1), 'P');

            $nextColString = Coordinate::stringFromColumnIndex($colIndex + 1);
            $sheet->mergeCells($colString . $row . ':' . $nextColString . $row);

            // [REVISI] Set Width 2 untuk kolom D dan P
            $sheet->getColumnDimensionByColumn($colIndex)->setWidth(2);
            $sheet->getColumnDimensionByColumn($colIndex + 1)->setWidth(2);

            $colIndex += 2;
        }

        // E. Header Rekap (Set Width 4)
        $rekapStart = $colIndex;
        $sheet->setCellValue(Coordinate::stringFromColumnIndex($colIndex) . $row, 'REKAP');
        $sheet->mergeCells(Coordinate::stringFromColumnIndex($colIndex) . $row . ':' . Coordinate::stringFromColumnIndex($colIndex + 3) . $row);

        $labels = ['H', 'S', 'I', 'A'];
        foreach ($labels as $k => $lbl) {
            $cIdx = $colIndex + $k;
            $sheet->setCellValue(Coordinate::stringFromColumnIndex($cIdx) . ($row + 1), $lbl);

            // [REVISI] Set Width 4 untuk kolom Rekap
            $sheet->getColumnDimensionByColumn($cIdx)->setWidth(4);
        }

        // Style Border Header Tabel
        $lastCol = Coordinate::stringFromColumnIndex($colIndex + 3);
        $sheet->getStyle('A5:' . $lastCol . '6')->applyFromArray([
            'font' => ['bold' => true],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER
            ],
            'borders' => [
                'allBorders' => ['borderStyle' => Border::BORDER_THIN]
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['argb' => 'FFEEEEEE']
            ]
        ]);

        // F. Isi Data Siswa
        $row = 7;
        $no = 1;

        foreach ($siswa as $s) {
            $sheet->setCellValue('A' . $row, $no++);
            $sheet->setCellValue('B' . $row, $s['nama_lengkap']);

            $cH = 0;
            $cS = 0;
            $cI = 0;
            $cA = 0;

            $dCol = 3;
            for ($d = 1; $d <= $jumlah_hari; $d++) {
                $stAwal  = $dataMap[$s['id_siswa']][$d]['awal'] ?? '-';
                $stAkhir = $dataMap[$s['id_siswa']][$d]['akhir'] ?? '-';

                // Hitung Rekap (Sesi Awal)
                if ($stAwal == 'H') $cH++;
                elseif ($stAwal == 'S') $cS++;
                elseif ($stAwal == 'I') $cI++;
                elseif ($stAwal == 'A') $cA++;

                $cellAwal = Coordinate::stringFromColumnIndex($dCol) . $row;
                $cellAkhir = Coordinate::stringFromColumnIndex($dCol + 1) . $row;

                $sheet->setCellValue($cellAwal, $stAwal);
                $sheet->setCellValue($cellAkhir, $stAkhir);

                // Warna Merah Alfa
                if ($stAwal == 'A') $sheet->getStyle($cellAwal)->getFont()->getColor()->setARGB('FFFF0000');
                if ($stAkhir == 'A') $sheet->getStyle($cellAkhir)->getFont()->getColor()->setARGB('FFFF0000');

                $dCol += 2;
            }

            // Isi Angka Rekap
            $sheet->setCellValue(Coordinate::stringFromColumnIndex($rekapStart) . $row, $cH);
            $sheet->setCellValue(Coordinate::stringFromColumnIndex($rekapStart + 1) . $row, $cS);
            $sheet->setCellValue(Coordinate::stringFromColumnIndex($rekapStart + 2) . $row, $cI);
            $sheet->setCellValue(Coordinate::stringFromColumnIndex($rekapStart + 3) . $row, $cA);

            // Merah jika Alfa > 0
            if ($cA > 0) {
                $sheet->getStyle(Coordinate::stringFromColumnIndex($rekapStart + 3) . $row)
                    ->getFont()->getColor()->setARGB('FFFF0000');
            }

            $row++;
        }

        // Finishing Border & Align
        $sheet->getStyle('A7:' . $lastCol . ($row - 1))->applyFromArray([
            'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN]],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER]
        ]);
        $sheet->getStyle('B7:B' . ($row - 1))->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);

        // [PENTING] HAPUS AutoSize agar Width 32 tetap berlaku
        // $sheet->getColumnDimension('B')->setAutoSize(true); <--- DIHAPUS

        // Output
        $clean_kelas = str_replace(' ', '_', $nama_kelas_str);
        $filename = "Rekap_Absensi_{$nama_bulan_str}_{$clean_kelas}.xlsx";

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="' . $filename . '"');
        header('Cache-Control: max-age=0');

        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
        exit;
    }
}
