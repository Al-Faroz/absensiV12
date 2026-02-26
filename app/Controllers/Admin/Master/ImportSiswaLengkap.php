<?php

namespace App\Controllers\Admin\Master;

use App\Controllers\BaseController;
use App\Models\SiswaModel;
use PhpOffice\PhpSpreadsheet\Reader\Xlsx;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx as XlsxWriter;

class ImportSiswaLengkap extends BaseController
{
    protected $siswaModel;
    protected $db;

    public function __construct()
    {
        // Tetap pakai Model Lama agar fitur auto-create User & Password jalan
        $this->siswaModel = new SiswaModel();
        $this->db         = \Config\Database::connect();
    }

    public function index()
    {
        $data = [
            'title' => 'Import Siswa + User + Kelas (3-in-1)',
        ];
        return view('admin/master/siswa/form_import_lengkap', $data);
    }

    public function process()
    {
        $file = $this->request->getFile('file_excel');

        if ($file && $file->isValid() && !$file->hasMoved()) {
            try {
                $reader = new Xlsx();
                $spreadsheet = $reader->load($file);
                $sheet = $spreadsheet->getActiveSheet()->toArray();

                $sukses = 0;
                $gagal = 0;
                $duplikat = 0;

                // Mulai looping dari baris ke-2
                foreach ($sheet as $key => $row) {
                    if ($key == 0) continue;

                    // --- [FITUR PEMBERSIH BARU] ---
                    // Membersihkan tanda petik satu ('), petik dua ("), dan spasi kiri-kanan

                    $rawNisLokal = $row[1] ?? '';
                    $rawNisn     = $row[2] ?? '';

                    // Hapus karakter ' dan " lalu hilangkan spasi
                    $nis_lokal = trim(str_replace(["'", '"'], '', $rawNisLokal));
                    $nisn      = trim(str_replace(["'", '"'], '', $rawNisn));

                    // ------------------------------

                    $nama      = $row[3] ?? null;
                    $jk        = $row[4] ?? 'L';
                    $tmpl      = $row[5] ?? null;
                    $tgl_lahir = $row[6] ?? null;
                    $id_alamat = $row[7] ?? null;
                    $id_kelas  = $row[8] ?? null;

                    // Validasi Dasar (NISN dan Nama tidak boleh kosong setelah dibersihkan)
                    if (empty($nisn) || empty($nama)) continue;

                    // 1. Cek Duplikasi NISN
                    if ($this->siswaModel->where('nisn', $nisn)->first()) {
                        $duplikat++;
                        continue;
                    }

                    // 2. Siapkan Data Siswa
                    $insertData = [
                        'nis_lokal'     => $nis_lokal,
                        'nisn'          => $nisn, // NISN sudah bersih
                        'nama_lengkap'  => $nama,
                        'jk'            => (in_array($jk, ['L', 'P'])) ? $jk : 'L',
                        'tempat_lahir'  => $tmpl,
                        'tanggal_lahir' => $tgl_lahir,
                        'id_alamat'     => (int)$id_alamat,
                        'status_aktif'  => 1
                    ];

                    // 3. EKSEKUSI INSERT
                    if ($this->siswaModel->insert($insertData)) {

                        $newIdSiswa = $this->siswaModel->getInsertID();

                        // 4. INSERT KE KELAS
                        if (!empty($id_kelas) && $newIdSiswa) {
                            $this->db->table('anggota_kelas')->insert([
                                'id_siswa' => $newIdSiswa,
                                'id_kelas' => (int)$id_kelas,
                                'id_ta'    => 1 // TAHUN AJARAN DEFAULT
                            ]);
                        }

                        $sukses++;
                    } else {
                        $gagal++;
                    }
                }

                $msg = "Import Selesai! <br> Sukses: <b>$sukses</b> <br> Duplikat (Dilewati): <b>$duplikat</b> <br> Gagal: <b>$gagal</b>";
                session()->setFlashdata('success', $msg);
                return redirect()->to('admin/import-lengkap');
            } catch (\Exception $e) {
                return redirect()->back()->with('error', 'Error System: ' . $e->getMessage());
            }
        } else {
            return redirect()->back()->with('error', 'Format file tidak valid.');
        }
    }

    public function downloadTemplate()
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // 1. Buat Header Kolom (Baris 1)
        $headers = [
            'No',
            'NIS Lokal',
            'NISN (Username)',
            'Nama Lengkap',
            'JK (L/P)',
            'Tempat Lahir',
            'Tanggal Lahir (YYYY-MM-DD)',
            'ID Alamat',
            'ID KELAS (Angka)' // Kolom Kunci 3-in-1
        ];
        $sheet->fromArray($headers, NULL, 'A1');

        // 2. Buat Contoh Data Dummy (Baris 2) biar Ndan gak bingung
        $dummy = [
            1,
            '1001',
            '0012345678',
            'Contoh Siswa Baru',
            'L',
            'Jakarta',
            '2010-05-20',
            1,
            1 // Artinya Kelas 7A (Sesuaikan ID Kelas Ndan)
        ];
        $sheet->fromArray($dummy, NULL, 'A2');

        // 3. Rapikan Lebar Kolom
        foreach (range('A', 'I') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        // 4. Download File
        $writer = new XlsxWriter($spreadsheet);
        $filename = 'Template_Import_3in1.xlsx';

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="' . $filename . '"');
        header('Cache-Control: max-age=0');

        $writer->save('php://output');
        exit;
    }
}
