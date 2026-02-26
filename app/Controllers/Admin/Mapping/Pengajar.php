<?php

namespace App\Controllers\Admin\Mapping;

use App\Controllers\BaseController;
use App\Models\GuruModel;
use App\Models\MapelModel;

class Pengajar extends BaseController
{
    protected $guruModel;
    protected $mapelModel;

    public function __construct()
    {
        $this->guruModel = new GuruModel();
        $this->mapelModel = new MapelModel();
    }

    public function index()
    {
        $data = [
            'title' => 'Mapping Guru Pengajar (Mapel Utama)',
            'guru'  => $this->guruModel->getGuruMapelLengkap(), // Panggil fungsi baru
            'mapel' => $this->mapelModel->orderBy('nama_mapel', 'ASC')->findAll()
        ];

        return view('admin/mapping/pengajar/index', $data);
    }

    public function update()
    {
        // Validasi Input
        if (!$this->validate([
            'id_guru'  => 'required',
            'id_mapel' => 'required'
        ])) {
            return redirect()->back()->with('error', 'Gagal! Pastikan Guru dan Mapel dipilih.');
        }

        $id_guru  = $this->request->getPost('id_guru');
        $id_mapel = $this->request->getPost('id_mapel');

        // Update Kolom id_mapel saja
        $this->guruModel->update($id_guru, ['id_mapel' => $id_mapel]);

        // Feedback
        return redirect()->back()->with('success', 'Mata Pelajaran Pengampu berhasil ditetapkan.');
    }

    public function reset($id_guru)
    {
        // Set id_mapel jadi NULL
        $this->guruModel->update($id_guru, ['id_mapel' => null]);
        return redirect()->back()->with('success', 'Status pengajar berhasil di-reset.');
    }
}
