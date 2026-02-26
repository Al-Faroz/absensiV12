<?php

namespace App\Models;

use CodeIgniter\Model;

class TahunAjaranModel extends Model
{
    protected $table            = 'tahun_ajaran';
    protected $primaryKey       = 'id_tahun'; // KUNCI: id_tahun
    protected $allowedFields    = ['tahun', 'semester', 'status'];

    public function getAktif()
    {
        // Mengambil baris yang statusnya 'aktif'
        return $this->where('status', 'aktif')->first();
    }

    public function aktifkanTahun($id)
    {
        // Set semua ke nonaktif
        $this->builder()->update(['status' => 'nonaktif']);

        // Set ID terpilih menjadi aktif
        return $this->update($id, ['status' => 'aktif']);
    }
}
