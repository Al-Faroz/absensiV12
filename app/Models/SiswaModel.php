<?php

namespace App\Models;

use CodeIgniter\Model;

class SiswaModel extends Model
{
    protected $table            = 'siswa';
    protected $primaryKey       = 'id_siswa';
    protected $allowedFields    = [
        'nis_lokal',
        'nisn',
        'nama_lengkap',
        'jk',
        'tempat_lahir',
        'tanggal_lahir',
        'id_alamat',
        'status_aktif'
    ];

    // HOOKS OTOMATISASI V-9 (Siswa: NISN Mutlak)
    protected $afterInsert = ['createAccount'];
    protected $afterUpdate = ['updateAccount'];
    protected $afterDelete = ['deleteAccount'];

    public function getSiswaLengkap()
    {
        return $this->select('siswa.*, ref_alamat.nama_alamat, users.username')
            ->join('ref_alamat', 'ref_alamat.id_alamat = siswa.id_alamat', 'left')
            ->join('users', 'users.id_siswa = siswa.id_siswa', 'left')
            ->where('siswa.status_aktif', 1)
            ->findAll();
    }

    protected function createAccount(array $data)
    {
        $userModel = new \App\Models\UserModel();
        $userModel->insert([
            'username'       => $data['data']['nisn'],
            'password'       => password_hash($data['data']['nisn'], PASSWORD_BCRYPT),
            'role'           => 'siswa',
            'id_siswa'       => $data['id'],
            'is_first_login' => 0 // Siswa tidak boleh/bisa ganti password
        ]);
        return $data;
    }

    // ... (kode lama createAccount, dll biarkan saja) ...

    // --- [NEW] KHUSUS UNTUK EXPORT EXCEL (BERAT TAPI LENGKAP) ---
    public function getSiswaForExport()
    {
        // 1. Ambil Tahun Ajaran Aktif
        $db = \Config\Database::connect();
        $ta = $db->table('tahun_ajaran')->where('status', 'aktif')->get()->getRowArray();
        $id_ta = $ta['id_tahun'] ?? 0;

        // 2. Query Lengkap dengan Join Kelas
        return $this->select('siswa.*, ref_alamat.nama_alamat, users.username, kelas.nama_kelas')
            ->join('ref_alamat', 'ref_alamat.id_alamat = siswa.id_alamat', 'left')
            ->join('users', 'users.id_siswa = siswa.id_siswa', 'left')
            // Join Anggota Kelas KHUSUS Tahun Ini
            ->join('anggota_kelas', 'anggota_kelas.id_siswa = siswa.id_siswa AND anggota_kelas.id_ta = ' . $id_ta, 'left')
            ->join('kelas', 'kelas.id_kelas = anggota_kelas.id_kelas', 'left')
            ->where('siswa.status_aktif', 1)
            ->orderBy('kelas.tingkat', 'ASC')      // Urutkan Tingkat (7,8,9)
            ->orderBy('kelas.nama_kelas', 'ASC')   // Urutkan Abjad Kelas (A,B,C)
            ->orderBy('siswa.nama_lengkap', 'ASC') // Urutkan Nama Siswa
            ->findAll();
    }


    protected function updateAccount(array $data)
    {
        if (isset($data['data']['nisn'])) {
            $userModel = new \App\Models\UserModel();
            // Ambil ID tunggal
            $id_siswa = is_array($data['id']) ? $data['id'][0] : $data['id'];
            $userModel->where('id_siswa', $id_siswa)
                ->set(['username' => $data['data']['nisn']])
                ->update();
        }
        return $data;
    }

    protected function deleteAccount(array $data)
    {
        $userModel = new \App\Models\UserModel();
        $userModel->where('id_siswa', $data['id'][0])->delete();
        return $data;
    }
}
