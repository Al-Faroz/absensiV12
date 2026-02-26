<?php

namespace App\Models;

use CodeIgniter\Model;

class PresensiModel extends Model
{
    protected $table            = 'presensi';
    protected $primaryKey       = 'id_presensi';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'tanggal',
        'id_kelas',
        'id_siswa',
        'id_guru',
        'id_mapel',
        'sesi',    // 'awal' atau 'akhir' sesuai DB Ndan
        'status',  // 'H', 'S', 'I', 'A' sesuai DB Ndan
        'created_at'
    ];

    // Mengambil data presensi dengan join lengkap untuk Monitoring
    public function getPresensiHarian($tanggal, $id_kelas = null)
    {
        $builder = $this->select('presensi.*, siswa.nama_lengkap, kelas.nama_kelas, guru.nama_guru, mapel.nama_mapel')
            ->join('siswa', 'siswa.id_siswa = presensi.id_siswa')
            ->join('kelas', 'kelas.id_kelas = presensi.id_kelas')
            ->join('guru', 'guru.id_guru = presensi.id_guru')
            ->join('mapel', 'mapel.id_mapel = presensi.id_mapel')
            ->where('presensi.tanggal', $tanggal);

        if ($id_kelas) {
            $builder->where('presensi.id_kelas', $id_kelas);
        }

        return $builder->orderBy('presensi.created_at', 'DESC')->findAll();
    }
}
