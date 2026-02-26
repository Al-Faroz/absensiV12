<?php

namespace App\Controllers\Admin\Master;

use App\Controllers\BaseController;
use App\Models\GuruModel;
use App\Models\UserModel;
use App\Models\MapelModel;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Reader\Xlsx as XlsxReader;

class Guru extends BaseController
{
    protected $guruModel;
    protected $userModel;
    protected $mapelModel;

    public function __construct()
    {
        $this->guruModel  = new GuruModel();
        $this->userModel  = new UserModel();

        // Cek keberadaan MapelModel untuk menghindari error jika file belum dibuat
        if (file_exists(APPPATH . 'Models/MapelModel.php')) {
            $this->mapelModel = new MapelModel();
        }
    }

    public function index()
    {
        $data = [
            'title' => 'Master Data Guru',
            'guru'  => $this->guruModel->getGuruWithAccount(),
        ];
        return view('admin/master/guru/index', $data);
    }

    public function tambah()
    {
        $mapel = ($this->mapelModel) ? $this->mapelModel->findAll() : [];
        $data = [
            'title' => 'Tambah Guru Baru',
            'guru'  => null,
            'mapel' => $mapel,
            'validation' => \Config\Services::validation()
        ];
        return view('admin/master/guru/form', $data);
    }

    public function edit($id)
    {
        $guru = $this->guruModel->find($id);
        if (!$guru) return redirect()->to('admin/master/guru')->with('error', 'Data tidak ditemukan!');

        $mapel = ($this->mapelModel) ? $this->mapelModel->findAll() : [];
        $data = [
            'title' => 'Edit Data Guru',
            'guru'  => $guru,
            'mapel' => $mapel,
            'validation' => \Config\Services::validation()
        ];
        return view('admin/master/guru/form', $data);
    }

    public function simpan()
    {
        $id = $this->request->getPost('id_guru');

        // Bersihkan NIP dari input manual juga (jaga-jaga)
        $nip_input = trim(str_replace("'", "", $this->request->getPost('nip')));

        // VALIDASI INPUT MANUAL
        if (!$this->validate([
            'nip'       => 'required|is_unique[guru.nip,id_guru,' . ($id ? $id : '0') . ']',
            'nama_guru' => 'required',
            'jk'        => 'required'
        ])) {
            return redirect()->back()->withInput()->with('error', 'Validasi Gagal! Cek NIP (harus unik) dan Nama.');
        }

        $payload = [
            'nip'       => $nip_input,
            'nama_guru' => $this->request->getPost('nama_guru'),
            'jk'        => $this->request->getPost('jk'),
            'id_mapel'  => $this->request->getPost('id_mapel')
        ];

        if ($id) {
            $this->guruModel->update($id, $payload);
            $msg = "Data guru diperbarui.";
        } else {
            $this->guruModel->insert($payload);
            $msg = "Guru baru & akun otomatis berhasil dibuat.";
        }

        return redirect()->to('admin/master/guru')->with('success', $msg);
    }

    public function hapus($id)
    {
        // 1. Cek keberadaan data
        $guru = $this->guruModel->find($id);
        if (!$guru) return redirect()->to('admin/master/guru')->with('error', 'Guru tidak ditemukan.');

        // 2. Hapus User (Child) manual untuk keamanan
        // Note:afterDelete di Model juga akan jalan, tapi ini double protection
        $this->userModel->where('id_guru', $id)->delete();

        // 3. Hapus Guru (Parent)
        $this->guruModel->delete($id);

        return redirect()->to('admin/master/guru')->with('success', 'Data guru dan akun login berhasil dihapus.');
    }

    // --- FITUR DOWNLOAD TEMPLATE EXCEL (2 SHEET) ---
    public function downloadTemplate()
    {
        $spreadsheet = new Spreadsheet();

        // --- SHEET 1: INPUT DATA ---
        $sheet1 = $spreadsheet->getActiveSheet();
        $sheet1->setTitle('INPUT DATA GURU');

        // Header
        $headers = ['A1' => 'NO', 'B1' => 'NIP / NIK (LOGIN)', 'C1' => 'NAMA LENGKAP', 'D1' => 'L/P', 'E1' => 'ID MAPEL'];
        foreach ($headers as $cell => $val) {
            $sheet1->setCellValue($cell, $val);
            $sheet1->getStyle($cell)->getFont()->setBold(true);
        }

        // Contoh Data (Dummy)
        $sheet1->setCellValue('A2', 1);
        // Paksa format Text untuk contoh
        $sheet1->setCellValueExplicit('B2', '198501012010011001', \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
        $sheet1->setCellValue('C2', 'Contoh Nama Guru S.Pd');
        $sheet1->setCellValue('D2', 'L');
        $sheet1->setCellValue('E2', '1');

        // Atur Lebar Kolom
        $sheet1->getColumnDimension('B')->setAutoSize(true);
        $sheet1->getColumnDimension('C')->setAutoSize(true);

        // --- SHEET 2: REFERENSI MAPEL ---
        if ($this->mapelModel) {
            $sheet2 = $spreadsheet->createSheet();
            $sheet2->setTitle('REF MAPEL');

            $sheet2->setCellValue('A1', 'ID MAPEL');
            $sheet2->setCellValue('B1', 'NAMA MATA PELAJARAN');
            $sheet2->getStyle('A1:B1')->getFont()->setBold(true);

            $mapelData = $this->mapelModel->orderBy('nama_mapel', 'ASC')->findAll();
            $row = 2;
            foreach ($mapelData as $m) {
                $sheet2->setCellValue('A' . $row, $m['id_mapel']);
                $sheet2->setCellValue('B' . $row, $m['nama_mapel']);
                $row++;
            }
            $sheet2->getColumnDimension('B')->setAutoSize(true);
        }

        // Kembali ke Sheet 1
        $spreadsheet->setActiveSheetIndex(0);

        // Download
        $filename = 'Template_Import_Guru_MTSN4.xlsx';
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="' . $filename . '"');
        header('Cache-Control: max-age=0');

        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
        exit;
    }

    // --- FITUR PROCESS IMPORT (FIXED SANITIZATION) ---
    public function processImport()
    {
        $file = $this->request->getFile('file_excel');

        if ($file && $file->isValid() && !$file->hasMoved()) {
            $ext = $file->getClientExtension();

            // Validasi Ekstensi
            if (!in_array($ext, ['xls', 'xlsx'])) {
                return redirect()->back()->with('error', 'Format file harus .xls atau .xlsx');
            }

            try {
                $reader = new XlsxReader();
                $spreadsheet = $reader->load($file);
                $sheet = $spreadsheet->getSheet(0); // Ambil Sheet pertama
                $data = $sheet->toArray();

                $sukses = 0;
                $gagal  = 0;
                $duplikat = 0;

                // Loop mulai dari index 1 (Baris ke-2 di Excel, karena Baris 1 Header)
                foreach ($data as $index => $row) {
                    if ($index == 0) continue; // Skip Header

                    // 1. SANITASI NIP (HAPUS TANDA PETIK)
                    $nip_raw  = (string)$row[1];
                    $nip      = trim(str_replace("'", "", $nip_raw));

                    $nama     = trim($row[2]);
                    $jk       = strtoupper(trim($row[3]));
                    $id_mapel = isset($row[4]) ? (int)$row[4] : null;

                    // Validasi Dasar per Baris
                    if (empty($nip) || empty($nama)) {
                        continue; // Skip baris kosong
                    }

                    // Cek Duplikasi NIP di Database
                    $cek = $this->guruModel->where('nip', $nip)->first();
                    if ($cek) {
                        $duplikat++;
                        continue;
                    }

                    // Insert Data
                    // Note: Kita pakai insert() biasa dalam loop, BUKAN insertBatch
                    // Tujuannya agar Event 'afterInsert' di Model jalan -> User otomatis dibuat
                    $insertData = [
                        'nip'       => $nip,
                        'nama_guru' => $nama,
                        'jk'        => (in_array($jk, ['L', 'P'])) ? $jk : 'L',
                        'id_mapel'  => $id_mapel
                    ];

                    if ($this->guruModel->insert($insertData)) {
                        $sukses++;
                    } else {
                        $gagal++;
                    }
                }

                $msg = "Import Selesai! Sukses: $sukses, Duplikat/Skip: $duplikat, Gagal: $gagal";
                return redirect()->to('admin/master/guru')->with('success', $msg);
            } catch (\Exception $e) {
                return redirect()->back()->with('error', 'Terjadi kesalahan pembacaan file: ' . $e->getMessage());
            }
        } else {
            return redirect()->back()->with('error', 'File tidak valid atau belum diupload.');
        }
    }

    // --- FITUR YANG SEMPAT HILANG: RESET PASSWORD ---
    public function reset($id)
    {
        $guru = $this->guruModel->find($id);
        if ($guru) {
            $nip = $guru['nip'];
            // Kunci WHERE pada id_guru agar presisi
            $this->userModel->where('id_guru', $id)
                ->set(['password' => password_hash($nip, PASSWORD_BCRYPT)])
                ->update();
            return redirect()->back()->with('success', 'Password direset kembali menjadi NIP (' . $nip . ').');
        }
        return redirect()->back()->with('error', 'Gagal! Data guru tidak ditemukan.');
    }
    // ... (letakkan setelah method hapus atau downloadTemplate) ...

    // --- FITUR BARU: EXPORT DATA KE EXCEL ---
    public function export()
    {
        $guruData = $this->guruModel->getGuruWithAccount();
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // 1. SET HEADER
        $headers = ['A1' => 'NO', 'B1' => 'NIP', 'C1' => 'NAMA LENGKAP', 'D1' => 'L/P', 'E1' => 'MAPEL AMPUAN', 'F1' => 'USERNAME LOGIN', 'G1' => 'STATUS AKUN'];

        foreach ($headers as $cell => $val) {
            $sheet->setCellValue($cell, $val);
            $sheet->getStyle($cell)->getFont()->setBold(true);
            $sheet->getStyle($cell)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('FFFFFF00'); // Warna Kuning
        }

        // 2. ISI DATA
        $row = 2;
        $no = 1;
        foreach ($guruData as $g) {
            $sheet->setCellValue('A' . $row, $no++);
            // Paksa NIP jadi Text agar tidak jadi E+ (Scientific)
            $sheet->setCellValueExplicit('B' . $row, $g['nip'], \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
            $sheet->setCellValue('C' . $row, $g['nama_guru']);
            $sheet->setCellValue('D' . $row, $g['jk']);
            $sheet->setCellValue('E' . $row, $g['nama_mapel'] ?? '-');
            $sheet->setCellValueExplicit('F' . $row, $g['username'] ?? '-', \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
            $sheet->setCellValue('G' . $row, isset($g['id_user']) ? 'Aktif' : 'Non-Aktif');
            $row++;
        }

        // 3. AUTO WIDTH & BORDER
        foreach (range('A', 'G') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }
        $sheet->getStyle('A1:G' . ($row - 1))->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);

        // 4. DOWNLOAD
        $filename = 'Data_Guru_MTSN4_' . date('Y-m-d') . '.xlsx';
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="' . $filename . '"');
        header('Cache-Control: max-age=0');

        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
        exit;
    }
}
