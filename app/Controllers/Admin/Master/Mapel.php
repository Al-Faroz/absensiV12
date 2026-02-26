<?php

namespace App\Controllers\Admin\Master;

use App\Controllers\BaseController;
use App\Models\MapelModel;

class Mapel extends BaseController
{
    protected $mapelModel;

    public function __construct()
    {
        $this->mapelModel = new MapelModel();
    }

    public function index()
    {
        $data = [
            'title' => 'Master Mata Pelajaran',
            'mapel' => $this->mapelModel->getMapelUrut(), // Mengambil data yang sudah diurutkan Model
        ];
        return view('admin/master/mapel/index', $data);
    }

    public function simpan()
    {
        $id = $this->request->getPost('id_mapel');

        // Validasi Input
        if (!$this->validate([
            'nama_mapel' => 'required|min_length[3]|max_length[50]',
            'kelompok'   => 'required'
        ])) {
            return redirect()->back()->with('error', 'Nama Mapel wajib diisi minimal 3 karakter.');
        }

        $payload = [
            'nama_mapel' => $this->request->getPost('nama_mapel'),
            'kelompok'   => $this->request->getPost('kelompok'),
        ];

        if ($id) {
            // Update
            $this->mapelModel->update($id, $payload);
            $msg = "Data mapel berhasil diperbarui.";
        } else {
            // Insert Baru
            $this->mapelModel->insert($payload);
            $msg = "Mata pelajaran baru berhasil ditambahkan.";
        }

        return redirect()->to('admin/master/mapel')->with('success', $msg);
    }

    public function hapus($id)
    {
        try {
            $this->mapelModel->delete($id);
            return redirect()->to('admin/master/mapel')->with('success', 'Data mapel berhasil dihapus.');
        } catch (\Exception $e) {
            return redirect()->to('admin/master/mapel')->with('error', 'Gagal menghapus. Data mungkin sedang digunakan.');
        }
    }
}
