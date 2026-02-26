<?php

namespace App\Models;

use CodeIgniter\Model;

class KelasModel extends Model
{
    protected $table            = 'kelas';
    protected $primaryKey       = 'id_kelas';
    protected $allowedFields    = ['tingkat', 'nama_kelas'];

    /**
     * Mengambil semua kelas dengan urutan Tingkat (7-9) 
     * kemudian Nama Kelas (A-Z)
     */
    public function getKelasUrut()
    {
        return $this->orderBy('tingkat', 'ASC')
            ->orderBy('nama_kelas', 'ASC')
            ->findAll();
    }
}
