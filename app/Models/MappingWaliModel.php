<?php

namespace App\Models;

use CodeIgniter\Model;

class MappingWaliModel extends Model
{
    protected $table            = 'mapping_wali';
    protected $primaryKey       = 'id_mapping_wali';
    protected $useAutoIncrement = true;
    protected $allowedFields    = ['id_guru', 'id_kelas', 'id_ta'];

    // Menarik data lengkap dengan Join ke tabel Guru, Kelas, dan Tahun Ajaran
    public function getMappingLengkap($id_ta_aktif)
    {
        return $this->select('mapping_wali.*, guru.nama_guru, guru.nip, kelas.nama_kelas, kelas.tingkat')
            ->join('guru', 'guru.id_guru = mapping_wali.id_guru')
            ->join('kelas', 'kelas.id_kelas = mapping_wali.id_kelas')
            ->where('mapping_wali.id_ta', $id_ta_aktif)
            ->orderBy('kelas.nama_kelas', 'ASC')
            ->findAll();
    }
    // --- TAMBAHKAN DUA FUNGSI INI DI DALAM MappingWaliModel ---

    // 1. Ambil list ID Kelas yang SUDAH punya wali
    public function getTerisiKelas($id_ta)
    {
        $data = $this->where('id_ta', $id_ta)->findAll();
        return array_column($data, 'id_kelas');
    }

    // 2. Ambil list ID Guru yang SUDAH jadi wali
    public function getTerisiGuru($id_ta)
    {
        $data = $this->where('id_ta', $id_ta)->findAll();
        return array_column($data, 'id_guru');
    }
    // Cek apakah kelas sudah punya wali di tahun ajaran ini
    public function cekWaliExist($id_kelas, $id_ta)
    {
        return $this->where('id_kelas', $id_kelas)
            ->where('id_ta', $id_ta)
            ->first();
    }
}
