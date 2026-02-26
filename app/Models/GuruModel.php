<?php

namespace App\Models;

use CodeIgniter\Model;

class GuruModel extends Model
{
    protected $table            = 'guru';
    protected $primaryKey       = 'id_guru';
    protected $useAutoIncrement = true;
    protected $allowedFields    = ['nip', 'nama_guru', 'id_mapel', 'jk'];

    // --- LOGIC OTOMATISASI USER (PERTAHANKAN) ---
    protected $afterInsert = ['createAccount'];
    protected $afterUpdate = ['updateAccount'];
    protected $afterDelete = ['deleteAccount'];

    // FUNGSI 1: Untuk Master Data (Lihat Akun Login)
    public function getGuruWithAccount()
    {
        return $this->select('guru.*, users.username, users.role, users.id_user, mapel.nama_mapel') // Tambah nama_mapel
            ->join('users', 'users.id_guru = guru.id_guru', 'left')
            ->join('mapel', 'mapel.id_mapel = guru.id_mapel', 'left') // Join Mapel
            ->orderBy('guru.nama_guru', 'ASC')
            ->findAll();
    }

    // FUNGSI 2: Khusus Mapping Pengajar (Fase 5)
    public function getGuruMapelLengkap()
    {
        return $this->select('guru.id_guru, guru.nama_guru, guru.nip, guru.id_mapel, mapel.nama_mapel')
            ->join('mapel', 'mapel.id_mapel = guru.id_mapel', 'left')
            ->orderBy('guru.nama_guru', 'ASC')
            ->findAll();
    }

    // --- CALLBACK EVENTS (JANGAN DIUBAH - INI JANTUNGNYA LOGIN) ---

    protected function createAccount(array $data)
    {
        $userModel = new \App\Models\UserModel();
        $userModel->insert([
            'username'       => $data['data']['nip'],
            'password'       => password_hash($data['data']['nip'], PASSWORD_BCRYPT), // Default Pass = NIP
            'role'           => 'guru',
            'id_guru'        => $data['id'],
            'is_first_login' => 1
        ]);
        return $data;
    }

    protected function updateAccount(array $data)
    {
        if (isset($data['data']['nip'])) {
            $userModel = new \App\Models\UserModel();
            // Handle ID baik berupa array maupun tunggal
            $id_guru = is_array($data['id']) ? $data['id'][0] : $data['id'];
            $userModel->where('id_guru', $id_guru)
                ->set(['username' => $data['data']['nip']])
                ->update();
        }
        return $data;
    }

    protected function deleteAccount(array $data)
    {
        $userModel = new \App\Models\UserModel();
        $id_guru = is_array($data['id']) ? $data['id'][0] : $data['id'];
        $userModel->where('id_guru', $id_guru)->delete();
        return $data;
    }
}
