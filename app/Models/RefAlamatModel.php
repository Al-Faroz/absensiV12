<?php

namespace App\Models;

use CodeIgniter\Model;

class RefAlamatModel extends Model
{
    protected $table            = 'ref_alamat';
    protected $primaryKey       = 'id_alamat';
    protected $allowedFields    = ['nama_alamat'];

    // Urutkan A-Z biar rapi di dropdown
    public function getAlamatUrut()
    {
        return $this->orderBy('nama_alamat', 'ASC')->findAll();
    }
}
