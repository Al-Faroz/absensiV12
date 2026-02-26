<?php

namespace App\Controllers\Admin\Master;

use App\Controllers\BaseController;
use App\Models\SiswaModel;
use App\Models\RefAlamatModel;
use App\Models\UserModel; // Tambah UserModel
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Reader\Xlsx as XlsxReader;

class Siswa extends BaseController
{
    protected $siswaModel;
    protected $alamatModel;
    protected $userModel;

    public function __construct()
    {
        $this->siswaModel  = new SiswaModel();
        $this->alamatModel = new RefAlamatModel();
        $this->userModel   = new UserModel();
    }

    public function index()
    {
        $data = [
            'title' => 'Master Data Siswa',
            'siswa' => $this->siswaModel->getSiswaLengkap(),
        ];
        return view('admin/master/siswa/list_siswa', $data);
    }

    public function tambah()
    {
        $data = [
            'title'  => 'Tambah Siswa Baru',
            'siswa'  => null,
            'alamat' => $this->alamatModel->findAll(),
            'validation' => \Config\Services::validation()
        ];
        return view('admin/master/siswa/form', $data);
    }

    public function edit($id)
    {
        $siswa = $this->siswaModel->find($id);
        if (!$siswa) return redirect()->to('admin/master/siswa')->with('error', 'Data tidak ditemukan!');

        $data = [
            'title'  => 'Edit Data Siswa',
            'siswa'  => $siswa,
            'alamat' => $this->alamatModel->findAll(),
            'validation' => \Config\Services::validation()
        ];
        return view('admin/master/siswa/form', $data);
    }

    public function simpan()
    {
        $id = $this->request->getPost('id_siswa');

        // Sanitasi Input Manual
        $nisn      = trim(str_replace("'", "", $this->request->getPost('nisn')));
        $nis_lokal = trim(str_replace("'", "", $this->request->getPost('nis_lokal')));

        // Validasi
        if (!$this->validate([
            'nisn'         => 'required|is_unique[siswa.nisn,id_siswa,' . ($id ? $id : '0') . ']',
            'nama_lengkap' => 'required',
            'jk'           => 'required'
        ])) {
            return redirect()->back()->withInput()->with('error', 'Validasi Gagal! Cek NISN (harus unik) dan Nama.');
        }

        $payload = [
            'nis_lokal'     => $nis_lokal,
            'nisn'          => $nisn,
            'nama_lengkap'  => $this->request->getPost('nama_lengkap'),
            'jk'            => $this->request->getPost('jk'),
            'tempat_lahir'  => $this->request->getPost('tempat_lahir'),
            'tanggal_lahir' => $this->request->getPost('tanggal_lahir'),
            'id_alamat'     => $this->request->getPost('id_alamat'),
            'status_aktif'  => 1
        ];

        if ($id) {
            $this->siswaModel->update($id, $payload);
            $msg = "Data siswa berhasil diperbarui.";
        } else {
            $this->siswaModel->insert($payload);
            $msg = "Siswa & akun otomatis (NISN) berhasil dibuat.";
        }

        return redirect()->to('admin/master/siswa')->with('success', $msg);
    }

    public function hapus($id)
    {
        // Cukup hapus siswanya saja, SiswaModel akan otomatis menghapus User terkait
        if ($this->siswaModel->delete($id)) {
            return redirect()->to('admin/master/siswa')->with('success', 'Data siswa dan akun login dihapus.');
        }
        return redirect()->back()->with('error', 'Gagal menghapus data.');
    }

    // --- FITUR RESET PASSWORD (NISN) ---
    public function reset($id)
    {
        $siswa = $this->siswaModel->find($id);
        if ($siswa) {
            $userModel = new \App\Models\UserModel();
            $userModel->where('id_siswa', $id)
                ->set(['password' => password_hash($siswa['nisn'], PASSWORD_BCRYPT)])
                ->update();
            return redirect()->to('admin/master/siswa')->with('success', 'Password berhasil direset ke NISN.');
        }
        return redirect()->back()->with('error', 'Siswa tidak ditemukan.');
    }

    // --- DOWNLOAD TEMPLATE (2 SHEET) ---
    public function downloadTemplate()
    {
        $spreadsheet = new Spreadsheet();

        // SHEET 1: INPUT
        $sheet1 = $spreadsheet->getActiveSheet();
        $sheet1->setTitle('INPUT DATA SISWA');

        $headers = ['A1' => 'NO', 'B1' => 'NIS LOKAL', 'C1' => 'NISN (LOGIN)', 'D1' => 'NAMA LENGKAP', 'E1' => 'L/P', 'F1' => 'TEMPAT LAHIR', 'G1' => 'TGL LAHIR (YYYY-MM-DD)', 'H1' => 'ID ALAMAT'];
        foreach ($headers as $cell => $val) {
            $sheet1->setCellValue($cell, $val);
            $sheet1->getStyle($cell)->getFont()->setBold(true);
        }

        // Dummy Data
        $sheet1->setCellValue('A2', 1);
        $sheet1->setCellValueExplicit('B2', '12345', \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
        $sheet1->setCellValueExplicit('C2', '0051234567', \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
        $sheet1->setCellValue('D2', 'Contoh Siswa');
        $sheet1->setCellValue('E2', 'L');
        $sheet1->setCellValue('F2', 'Jombang');
        $sheet1->setCellValue('G2', '2010-05-17'); // Format Date Text
        $sheet1->setCellValue('H2', '1');

        $sheet1->getColumnDimension('C')->setAutoSize(true);
        $sheet1->getColumnDimension('D')->setAutoSize(true);

        // SHEET 2: REF ALAMAT
        $sheet2 = $spreadsheet->createSheet();
        $sheet2->setTitle('REF ALAMAT');
        $sheet2->setCellValue('A1', 'ID ALAMAT');
        $sheet2->setCellValue('B1', 'NAMA DESA / ALAMAT');
        $sheet2->getStyle('A1:B1')->getFont()->setBold(true);

        $alamatData = $this->alamatModel->orderBy('nama_alamat', 'ASC')->findAll();
        $row = 2;
        foreach ($alamatData as $a) {
            $sheet2->setCellValue('A' . $row, $a['id_alamat']);
            $sheet2->setCellValue('B' . $row, $a['nama_alamat']);
            $row++;
        }
        $sheet2->getColumnDimension('B')->setAutoSize(true);

        $spreadsheet->setActiveSheetIndex(0);

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="Template_Siswa_MTSN4.xlsx"');
        header('Cache-Control: max-age=0');

        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
        exit;
    }

    // --- PROCESS IMPORT ---
    public function processImport()
    {
        $file = $this->request->getFile('file_excel');
        if ($file && $file->isValid() && !$file->hasMoved()) {
            if (!in_array($file->getClientExtension(), ['xls', 'xlsx'])) {
                return redirect()->back()->with('error', 'Format file harus .xls atau .xlsx');
            }

            try {
                $reader = new XlsxReader();
                $spreadsheet = $reader->load($file);
                $sheet = $spreadsheet->getSheet(0);
                $data = $sheet->toArray();

                $sukses = 0;
                $gagal = 0;
                $duplikat = 0;

                foreach ($data as $index => $row) {
                    if ($index == 0) continue;

                    // Sanitasi Data (PENTING!)
                    $nis_lokal = trim(str_replace("'", "", (string)$row[1]));
                    $nisn      = trim(str_replace("'", "", (string)$row[2]));
                    $nama      = trim($row[3]);
                    $jk        = strtoupper(trim($row[4]));
                    $tmpl      = trim($row[5]);

                    // Handle Tanggal (Kadang dibaca format excel number, kadang text)
                    $tgl_raw   = $row[6];
                    if (is_numeric($tgl_raw)) {
                        $tgl_lahir = \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($tgl_raw)->format('Y-m-d');
                    } else {
                        $tgl_lahir = $tgl_raw; // Asumsi input string YYYY-MM-DD
                    }

                    $id_alamat = isset($row[7]) ? (int)$row[7] : null;

                    if (empty($nisn) || empty($nama)) continue;

                    // Cek Duplikasi NISN
                    if ($this->siswaModel->where('nisn', $nisn)->first()) {
                        $duplikat++;
                        continue;
                    }

                    $insertData = [
                        'nis_lokal'     => $nis_lokal,
                        'nisn'          => $nisn,
                        'nama_lengkap'  => $nama,
                        'jk'            => (in_array($jk, ['L', 'P'])) ? $jk : 'L',
                        'tempat_lahir'  => $tmpl,
                        'tanggal_lahir' => $tgl_lahir,
                        'id_alamat'     => $id_alamat,
                        'status_aktif'  => 1
                    ];

                    if ($this->siswaModel->insert($insertData)) {
                        $sukses++;
                    } else {
                        $gagal++;
                    }
                }

                $msg = "Import Selesai! Sukses: $sukses, Duplikat: $duplikat, Gagal: $gagal";
                return redirect()->to('admin/master/siswa')->with('success', $msg);
            } catch (\Exception $e) {
                return redirect()->back()->with('error', 'Error: ' . $e->getMessage());
            }
        }
        return redirect()->back()->with('error', 'File invalid.');
    }

    // --- FITUR BARU: EXPORT DATA KE EXCEL ---
    public function export()
    {
        // PANGGIL FUNCTION BARU (Bukan getSiswaLengkap)
        $siswaData = $this->siswaModel->getSiswaForExport();

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // 1. SET HEADER
        $headers = [
            'A1' => 'NO',
            'B1' => 'NISN',
            'C1' => 'NIS LOKAL',
            'D1' => 'NAMA LENGKAP',
            'E1' => 'KELAS SAAT INI', // Kolom Baru
            'F1' => 'L/P',
            'G1' => 'TEMPAT, TGL LAHIR',
            'H1' => 'ALAMAT DOMISILI',
            'I1' => 'STATUS AKUN'
        ];

        foreach ($headers as $cell => $val) {
            $sheet->setCellValue($cell, $val);
            $sheet->getStyle($cell)->getFont()->setBold(true);
            $sheet->getStyle($cell)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('FFFFFF00');
        }

        // 2. ISI DATA
        $row = 2;
        $no = 1;
        foreach ($siswaData as $s) {
            $ttl = $s['tempat_lahir'] . ', ' . date('d-m-Y', strtotime($s['tanggal_lahir']));

            // Handle jika siswa belum masuk kelas
            $kelas = !empty($s['nama_kelas']) ? $s['nama_kelas'] : 'Belum Masuk Kelas';

            $sheet->setCellValue('A' . $row, $no++);
            $sheet->setCellValueExplicit('B' . $row, $s['nisn'], \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
            $sheet->setCellValueExplicit('C' . $row, $s['nis_lokal'], \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
            $sheet->setCellValue('D' . $row, $s['nama_lengkap']);
            $sheet->setCellValue('E' . $row, $kelas); // Data Kelas dari Function Baru
            $sheet->setCellValue('F' . $row, $s['jk']);
            $sheet->setCellValue('G' . $row, $ttl);
            $sheet->setCellValue('H' . $row, $s['nama_alamat'] ?? '-');
            $sheet->setCellValue('I' . $row, isset($s['username']) ? 'Aktif' : 'Non-Aktif');
            $row++;
        }

        // 3. AUTO WIDTH & BORDER
        foreach (range('A', 'I') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }
        $sheet->getStyle('A1:I' . ($row - 1))->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);

        // 4. DOWNLOAD
        $filename = 'Data_Siswa_Lengkap_' . date('Y-m-d') . '.xlsx';
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="' . $filename . '"');
        header('Cache-Control: max-age=0');

        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
        exit;
    }
}
