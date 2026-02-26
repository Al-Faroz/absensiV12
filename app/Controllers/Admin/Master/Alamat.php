<?php

namespace App\Controllers\Admin\Master;

use App\Controllers\BaseController;
use App\Models\RefAlamatModel;

class Alamat extends BaseController
{
    protected $alamatModel;

    public function __construct()
    {
        $this->alamatModel = new RefAlamatModel();
    }

    public function index()
    {
        $data = [
            'title'  => 'Referensi Alamat / Zonasi',
            'alamat' => $this->alamatModel->getAlamatUrut()
        ];
        return view('admin/master/alamat/index', $data);
    }

    public function simpan()
    {
        $id = $this->request->getPost('id_alamat');
        $nama = $this->request->getPost('nama_alamat');

        if (!$this->validate(['nama_alamat' => 'required'])) {
            return redirect()->back()->with('error', 'Nama Alamat wajib diisi!');
        }

        $payload = ['nama_alamat' => $nama];

        if ($id) {
            $this->alamatModel->update($id, $payload);
            $msg = "Data alamat diperbarui.";
        } else {
            $this->alamatModel->insert($payload);
            $msg = "Alamat baru ditambahkan.";
        }

        return redirect()->to('admin/master/alamat')->with('success', $msg);
    }

    public function hapus($id)
    {
        // Cek dulu apakah dipakai di tabel Siswa?
        // (Opsional: Sebaiknya pakai try-catch Foreign Key error)
        try {
            $this->alamatModel->delete($id);
            return redirect()->to('admin/master/alamat')->with('success', 'Data alamat dihapus.');
        } catch (\Exception $e) {
            return redirect()->to('admin/master/alamat')->with('error', 'Gagal hapus! Alamat ini sedang dipakai oleh Siswa.');
        }
    }
}
