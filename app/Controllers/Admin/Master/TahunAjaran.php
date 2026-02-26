<?php

namespace App\Controllers\Admin\Master;

use App\Controllers\BaseController;
use App\Models\TahunAjaranModel;

class TahunAjaran extends BaseController
{
    protected $taModel;

    public function __construct()
    {
        $this->taModel = new TahunAjaranModel();
    }

    public function index()
    {
        $data = [
            'title'    => 'Manajemen Tahun Pelajaran',
            'ta'       => $this->taModel->orderBy('tahun', 'DESC')->orderBy('semester', 'DESC')->findAll(),
        ];
        return view('admin/master/tahun_ajaran/index', $data);
    }

    public function simpan()
    {
        $id = $this->request->getPost('id_tahun');

        // 1. Validasi Input
        if (!$this->validate([
            'tahun'    => 'required|min_length[9]|max_length[9]', // Format 2025/2026 pas 9 char
            'semester' => 'required'
        ])) {
            return redirect()->back()->with('error', 'Format Tahun salah! Gunakan format YYYY/YYYY (Contoh: 2025/2026)');
        }

        $payload = [
            'tahun'    => $this->request->getPost('tahun'),
            'semester' => $this->request->getPost('semester'),
        ];

        // 2. Logika Simpan
        if ($id) {
            $this->taModel->update($id, $payload);
            $msg = "Data periode berhasil diperbarui.";
        } else {
            // Default status nonaktif saat insert baru
            $payload['status'] = 'nonaktif';
            $this->taModel->insert($payload);
            $msg = "Tahun Pelajaran baru berhasil ditambahkan.";
        }

        return redirect()->to('admin/master/tahun_ajaran')->with('success', $msg);
    }

    public function set_aktif($id)
    {
        $this->taModel->aktifkanTahun($id);
        return redirect()->to('admin/master/tahun_ajaran')->with('success', 'Tahun Ajaran Aktif telah diperbarui!');
    }

    public function hapus($id)
    {
        // Cek dulu apakah ini tahun aktif?
        $cek = $this->taModel->find($id);
        if ($cek['status'] == 'aktif') {
            return redirect()->to('admin/master/tahun_ajaran')->with('error', 'Tahun Ajaran yang sedang AKTIF tidak boleh dihapus!');
        }

        $this->taModel->delete($id);
        return redirect()->to('admin/master/tahun_ajaran')->with('success', 'Data periode berhasil dihapus.');
    }
}
