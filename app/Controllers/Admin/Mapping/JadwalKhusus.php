<?php

namespace App\Controllers\Admin\Mapping;

use App\Controllers\BaseController;
use App\Models\GuruModel;
use App\Models\KelasModel;
use App\Models\TahunAjaranModel;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class JadwalKhusus extends BaseController
{
    protected $db;
    protected $guruModel;
    protected $kelasModel;
    protected $taModel;

    public function __construct()
    {
        $this->db = \Config\Database::connect();
        $this->guruModel = new GuruModel();
        $this->kelasModel = new KelasModel();
        $this->taModel = new TahunAjaranModel();
    }

    public function index()
    {
        $taAktif = $this->taModel->where('status', 'aktif')->first();

        // Ambil Data Jadwal
        $jadwal = $this->db->table('jadwal_sesi_khusus')
            ->select('jadwal_sesi_khusus.*, guru.nama_guru, kelas.nama_kelas')
            ->join('guru', 'guru.id_guru = jadwal_sesi_khusus.id_guru')
            ->join('kelas', 'kelas.id_kelas = jadwal_sesi_khusus.id_kelas')
            ->where('jadwal_sesi_khusus.id_tahun', $taAktif['id_tahun'] ?? 0)
            ->orderBy('hari', 'ASC')
            ->orderBy('sesi', 'ASC')
            ->get()->getResultArray();

        // Ambil Setting Waktu
        $settings = $this->db->table('setting_absensi')->get()->getResultArray();
        $waktu = [];
        foreach ($settings as $s) {
            $waktu[$s['param']] = $s['value'];
        }

        $data = [
            'title'   => 'Mapping Jadwal Khusus (Sesi 1 & Akhir)',
            'ta_aktif' => $taAktif,
            'jadwal'  => $jadwal,
            'waktu'   => $waktu
        ];

        // [UBAH] Nama file view lebih spesifik
        return view('admin/mapping/jadwal_khusus/view_jadwal_khusus', $data);
    }

    // 1. SIMPAN SETTING WAKTU
    public function simpanWaktu()
    {
        $params = [
            'sesi_1_mulai',
            'sesi_1_selesai',
            'sesi_2_mulai',
            'sesi_2_selesai'
        ];

        foreach ($params as $p) {
            $val = $this->request->getPost($p);
            $this->db->table('setting_absensi')->where('param', $p)->update(['value' => $val]);
        }

        return redirect()->back()->with('success', 'Pengaturan waktu berhasil disimpan.');
    }

    // 2. DOWNLOAD TEMPLATE
    public function downloadTemplate()
    {
        $spreadsheet = new Spreadsheet();

        // SHEET 1: INPUT
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('INPUT_JADWAL');
        $headers = ['ID GURU (Wajib)', 'NAMA GURU (Info)', 'ID KELAS (Wajib)', 'NAMA KELAS (Info)', 'HARI (Senin-Minggu)', 'SESI (1=Awal, 2=Akhir)'];
        $sheet->fromArray($headers, NULL, 'A1');
        $sheet->getStyle('A1:F1')->getFont()->setBold(true);

        // SHEET 2: REFERENSI
        $sheet2 = $spreadsheet->createSheet();
        $sheet2->setTitle('DATA_REFERENSI');

        // Guru
        $sheet2->setCellValue('A1', 'DAFTAR GURU');
        $sheet2->setCellValue('A2', 'ID GURU');
        $sheet2->setCellValue('B2', 'NAMA GURU');
        $gurus = $this->guruModel->select('id_guru, nama_guru')->findAll();
        $row = 3;
        foreach ($gurus as $g) {
            $sheet2->setCellValue('A' . $row, $g['id_guru']);
            $sheet2->setCellValue('B' . $row, $g['nama_guru']);
            $row++;
        }

        // Kelas
        $sheet2->setCellValue('D1', 'DAFTAR KELAS');
        $sheet2->setCellValue('D2', 'ID KELAS');
        $sheet2->setCellValue('E2', 'NAMA KELAS');
        $kelas = $this->kelasModel->select('id_kelas, nama_kelas')->findAll();
        $row = 3;
        foreach ($kelas as $k) {
            $sheet2->setCellValue('D' . $row, $k['id_kelas']);
            $sheet2->setCellValue('E' . $row, $k['nama_kelas']);
            $row++;
        }

        $writer = new Xlsx($spreadsheet);
        $filename = 'Template_Jadwal_Khusus.xlsx';

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="' . $filename . '"');
        header('Cache-Control: max-age=0');
        $writer->save('php://output');
        exit;
    }

    // 3. PROCESS IMPORT
    public function processImport()
    {
        $file = $this->request->getFile('file_excel');
        $reset = $this->request->getPost('reset_data');
        $taAktif = $this->taModel->where('status', 'aktif')->first();

        if (!$file->isValid()) return redirect()->back()->with('error', 'File tidak valid.');
        if (!$taAktif) return redirect()->back()->with('error', 'TA Aktif tidak ditemukan.');

        $reader = new \PhpOffice\PhpSpreadsheet\Reader\Xlsx();
        $spreadsheet = $reader->load($file->getTempName());
        $sheet = $spreadsheet->getSheetByName('INPUT_JADWAL');

        if (!$sheet) return redirect()->back()->with('error', 'Sheet "INPUT_JADWAL" tidak ditemukan.');

        $data = $sheet->toArray();

        if ($reset == '1') {
            $this->db->table('jadwal_sesi_khusus')->where('id_tahun', $taAktif['id_tahun'])->delete();
        }

        $insertData = [];
        $count = 0;

        foreach ($data as $key => $row) {
            if ($key == 0) continue;

            $id_guru  = $row[0];
            $id_kelas = $row[2];
            $hari     = $row[4];
            $sesi     = $row[5];

            if (!empty($id_guru) && !empty($id_kelas) && !empty($hari) && !empty($sesi)) {
                $hari = ucfirst(strtolower($hari));
                if (stripos($sesi, 'awal') !== false) $sesi = '1';
                else if (stripos($sesi, 'akhir') !== false) $sesi = '2';

                $insertData[] = [
                    'id_guru'  => $id_guru,
                    'id_kelas' => $id_kelas,
                    'id_tahun' => $taAktif['id_tahun'],
                    'hari'     => $hari,
                    'sesi'     => $sesi
                ];
                $count++;
            }
        }

        if (!empty($insertData)) {
            $this->db->table('jadwal_sesi_khusus')->insertBatch($insertData);
            return redirect()->back()->with('success', "Import $count data berhasil.");
        }

        return redirect()->back()->with('error', 'Data kosong.');
    }

    public function hapus($id)
    {
        $this->db->table('jadwal_sesi_khusus')->where('id_jadwal', $id)->delete();
        return redirect()->back()->with('success', 'Data dihapus.');
    }

    public function resetJadwal()
    {
        $taAktif = $this->taModel->where('status', 'aktif')->first();
        if ($taAktif) {
            $this->db->table('jadwal_sesi_khusus')->where('id_tahun', $taAktif['id_tahun'])->delete();
            return redirect()->back()->with('success', 'Reset berhasil.');
        }
        return redirect()->back()->with('error', 'Gagal reset.');
    }
}
