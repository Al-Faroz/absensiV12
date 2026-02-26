<?php

namespace App\Models;

use CodeIgniter\Model;

class AnggotaKelasModel extends Model
{
    protected $table            = 'anggota_kelas';
    protected $primaryKey       = 'id_anggota';
    protected $useAutoIncrement = true;
    protected $allowedFields    = ['id_siswa', 'id_kelas', 'id_ta'];

    // Ambil siswa yang SUDAH ada di kelas tertentu
    public function getSiswaByKelas($id_kelas, $id_ta)
    {
        // REVISI: Ubah siswa.nis jadi siswa.nis_lokal
        return $this->select('anggota_kelas.*, siswa.nama_lengkap, siswa.nis_lokal, siswa.nisn')
            ->join('siswa', 'siswa.id_siswa = anggota_kelas.id_siswa')
            ->where('anggota_kelas.id_kelas', $id_kelas)
            ->where('anggota_kelas.id_ta', $id_ta)
            ->orderBy('siswa.nama_lengkap', 'ASC')
            ->findAll();
    }

    // Ambil siswa yang BELUM punya kelas di Tahun Ajaran ini
    public function getSiswaBelumMasukKelas($id_ta)
    {
        $subquery = $this->builder()
            ->select('id_siswa')
            ->where('id_ta', $id_ta)
            ->getCompiledSelect();

        // REVISI: Ubah nis jadi nis_lokal
        // REVISI: Ubah status_siswa jadi status_aktif (Sesuai Schema DOC-DB)
        return $this->db->table('siswa')
            ->select('id_siswa, nama_lengkap, nis_lokal')
            ->where("id_siswa NOT IN ($subquery)", NULL, FALSE)
            ->where('status_aktif', 1) // Sesuai kolom status_aktif (TINYINT)
            ->orderBy('nama_lengkap', 'ASC')
            ->get()
            ->getResultArray();
    }

    public function countSiswaPerKelas($id_ta)
    {
        return $this->select('id_kelas, COUNT(id_siswa) as jumlah')
            ->where('id_ta', $id_ta)
            ->groupBy('id_kelas')
            ->findAll();
    }
}
