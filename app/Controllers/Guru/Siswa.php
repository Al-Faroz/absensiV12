<?php

namespace App\Controllers\Guru;

use App\Controllers\BaseController;
use App\Models\SiswaModel;
use App\Models\TahunAjaranModel;

class Siswa extends BaseController
{
    protected $siswaModel;
    protected $db;

    public function __construct()
    {
        $this->siswaModel = new SiswaModel();
        $this->db = \Config\Database::connect();
    }

    public function index()
    {
        $id_guru = session()->get('id_guru');
        $taModel = new TahunAjaranModel();
        $ta_aktif = $taModel->getAktif();

        // 1. CEK HAK AKSES WALI KELAS
        $walas = $this->db->table('mapping_wali')
            ->select('mapping_wali.*, kelas.nama_kelas')
            ->join('kelas', 'kelas.id_kelas = mapping_wali.id_kelas')
            ->where(['id_guru' => $id_guru, 'id_ta' => $ta_aktif['id_tahun']])
            ->get()->getRowArray();

        if (!$walas) return redirect()->to('dashboard')->with('error', 'Menu ini hanya untuk Wali Kelas.');

        // 2. AMBIL DATA SISWA (Otomatis dapat kolom 'tempat_lahir' & 'tanggal_lahir')
        $siswa = $this->db->table('anggota_kelas')
            ->select('siswa.*')
            ->join('siswa', 'siswa.id_siswa = anggota_kelas.id_siswa')
            ->where(['anggota_kelas.id_kelas' => $walas['id_kelas'], 'anggota_kelas.id_ta' => $ta_aktif['id_tahun']])
            ->orderBy('siswa.nama_lengkap', 'ASC')
            ->get()->getResultArray();

        return view('guru/siswa/index', [
            'title' => 'Daftar Siswa Kelas ' . $walas['nama_kelas'],
            'siswa' => $siswa,
            'walas' => $walas
        ]);
    }

    public function get_data($id)
    {
        $id_guru = session()->get('id_guru');
        $taModel = new TahunAjaranModel();
        $ta_aktif = $taModel->getAktif();

        // SECURITY: Pastikan siswa milik wali kelas
        $cek = $this->db->table('anggota_kelas')
            ->join('mapping_wali', 'mapping_wali.id_kelas = anggota_kelas.id_kelas')
            ->where([
                'anggota_kelas.id_siswa' => $id,
                'mapping_wali.id_guru'   => $id_guru,
                'mapping_wali.id_ta'     => $ta_aktif['id_tahun']
            ])->countAllResults();

        if ($cek == 0) {
            return $this->response->setJSON(['status' => false, 'msg' => 'ILEGAL: Ini bukan siswa Anda!']);
        }

        $data = $this->siswaModel->find($id);
        return $this->response->setJSON(['status' => true, 'data' => $data]);
    }

    public function update()
    {
        $id_guru = session()->get('id_guru');
        $taModel = new TahunAjaranModel();
        $ta_aktif = $taModel->getAktif();
        $id_siswa = $this->request->getPost('id_siswa');

        // SECURITY: Cek ulang sebelum simpan
        $cek = $this->db->table('anggota_kelas')
            ->join('mapping_wali', 'mapping_wali.id_kelas = anggota_kelas.id_kelas')
            ->where([
                'anggota_kelas.id_siswa' => $id_siswa,
                'mapping_wali.id_guru'   => $id_guru,
                'mapping_wali.id_ta'     => $ta_aktif['id_tahun']
            ])->countAllResults();

        if ($cek == 0) {
            return $this->response->setJSON(['status' => false, 'msg' => 'Akses ditolak!']);
        }

        // UPDATE DATA (Sesuai Struktur DB)
        // View mengirim name="tempat_lahir" dan name="tanggal_lahir"
        $data = [
            'nama_lengkap' => $this->request->getPost('nama_lengkap'),
            'jk'           => $this->request->getPost('jk'),
            'tempat_lahir' => $this->request->getPost('tempat_lahir'), // FIX: Sesuai DB
            'tanggal_lahir' => $this->request->getPost('tanggal_lahir'), // FIX: Sesuai DB
        ];

        if ($this->siswaModel->update($id_siswa, $data)) {
            return $this->response->setJSON(['status' => true, 'msg' => 'Identitas siswa berhasil diperbarui!']);
        }
        return $this->response->setJSON(['status' => false, 'msg' => 'Gagal memperbarui database.']);
    }
}
