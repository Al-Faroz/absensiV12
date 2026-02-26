<?php

namespace App\Controllers\Admin\Master;

use App\Controllers\BaseController;
use App\Models\KelasModel;

class Kelas extends BaseController
{
    protected $kelasModel;

    public function __construct()
    {
        $this->kelasModel = new KelasModel();
    }

    public function index()
    {
        $data = [
            'title' => 'Master Data Kelas',
            'kelas' => $this->kelasModel->getKelasUrut(), // Mengambil data urut Tingkat
        ];
        return view('admin/master/kelas/index', $data);
    }

    public function simpan()
    {
        // Ambil ID (jika ada isinya berarti mode EDIT, jika kosong berarti TAMBAH)
        $id = $this->request->getPost('id_kelas');

        $payload = [
            'tingkat'    => $this->request->getPost('tingkat'),
            'nama_kelas' => $this->request->getPost('nama_kelas'),
        ];

        // Validasi Sederhana
        if (!$this->validate([
            'nama_kelas' => 'required|min_length[2]|max_length[20]',
            'tingkat'    => 'required'
        ])) {
            return redirect()->back()->with('error', 'Data tidak valid. Periksa kembali inputan Anda.');
        }

        if ($id) {
            // Mode Update
            $this->kelasModel->update($id, $payload);
            $msg = "Data kelas berhasil diperbarui.";
        } else {
            // Mode Insert
            $this->kelasModel->insert($payload);
            $msg = "Kelas baru berhasil ditambahkan.";
        }

        return redirect()->to('admin/master/kelas')->with('success', $msg);
    }

    public function hapus($id)
    {
        try {
            $this->kelasModel->delete($id);
            return redirect()->to('admin/master/kelas')->with('success', 'Data kelas berhasil dihapus.');
        } catch (\Exception $e) {
            return redirect()->to('admin/master/kelas')->with('error', 'Gagal menghapus. Kelas mungkin masih memiliki Siswa.');
        }
    }
}
