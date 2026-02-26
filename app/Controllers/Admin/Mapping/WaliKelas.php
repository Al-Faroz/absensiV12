<?php

namespace App\Controllers\Admin\Mapping;

use App\Controllers\BaseController;
use App\Models\MappingWaliModel;
use App\Models\GuruModel;
use App\Models\KelasModel;
use App\Models\TahunAjaranModel;

class WaliKelas extends BaseController
{
    protected $waliModel;
    protected $guruModel;
    protected $kelasModel;
    protected $taModel;

    public function __construct()
    {
        $this->waliModel = new MappingWaliModel();
        $this->guruModel = new GuruModel();
        $this->kelasModel = new KelasModel();
        $this->taModel = new TahunAjaranModel();
    }

    public function index()
    {
        $ta_aktif = $this->taModel->where('status', 'aktif')->first();

        if (!$ta_aktif) {
            return redirect()->to('/admin/dashboard')->with('error', 'Tahun Ajaran Aktif belum diset!');
        }

        // A. Ambil ID yang sudah terpakai di TA ini
        $kelasTerpakai = $this->waliModel->getTerisiKelas($ta_aktif['id_tahun']);
        $guruTerpakai  = $this->waliModel->getTerisiGuru($ta_aktif['id_tahun']);

        // B. Ambil Kelas yang BELUM punya wali
        $kelasQuery = $this->kelasModel->orderBy('nama_kelas', 'ASC');
        if (!empty($kelasTerpakai)) {
            $kelasQuery->whereNotIn('id_kelas', $kelasTerpakai);
        }
        $kelasTersedia = $kelasQuery->findAll();

        // C. Ambil Guru yang BELUM jadi wali
        $guruQuery = $this->guruModel->orderBy('nama_guru', 'ASC');
        if (!empty($guruTerpakai)) {
            $guruQuery->whereNotIn('id_guru', $guruTerpakai);
        }
        $guruTersedia = $guruQuery->findAll();

        $data = [
            'title'     => 'Mapping Wali Kelas',
            'ta_aktif'  => $ta_aktif,
            'mapping'   => $this->waliModel->getMappingLengkap($ta_aktif['id_tahun']),
            'kelas'     => $kelasTersedia, // Kirim yang kosong saja
            'guru'      => $guruTersedia   // Kirim yang kosong saja
        ];

        return view('admin/mapping/wali_kelas/index', $data);
    }

    public function store()
    {
        // Validasi Input
        if (!$this->validate([
            'id_kelas' => 'required',
            'id_guru'  => 'required'
        ])) {
            return redirect()->back()->withInput()->with('error', 'Data tidak lengkap!');
        }

        $id_ta      = $this->request->getPost('id_ta');
        $id_kelas   = $this->request->getPost('id_kelas');
        $id_guru    = $this->request->getPost('id_guru');

        // Logic: Cek apakah kelas ini sudah punya wali?
        $existing = $this->waliModel->cekWaliExist($id_kelas, $id_ta);
        if ($existing) {
            return redirect()->back()->with('error', 'Gagal! Kelas tersebut sudah memiliki Wali Kelas.');
        }

        // Simpan Data
        $this->waliModel->save([
            'id_ta'     => $id_ta,
            'id_kelas'  => $id_kelas,
            'id_guru'   => $id_guru
        ]);

        return redirect()->to('/admin/mapping/wali-kelas')->with('success', 'Wali Kelas berhasil ditetapkan!');
    }

    // --- TAMBAHKAN FUNGSI INI DI DALAM CONTROLLER WaliKelas ---
    public function hapus($id)
    {
        // Cek apakah data ada
        $mapping = $this->waliModel->find($id);
        if (!$mapping) {
            return redirect()->back()->with('error', 'Data mapping tidak ditemukan.');
        }

        // Eksekusi Hapus
        if ($this->waliModel->delete($id)) {
            return redirect()->to('admin/mapping/wali-kelas')->with('success', 'Wali Kelas berhasil dilepas.');
        } else {
            return redirect()->back()->with('error', 'Gagal menghapus mapping.');
        }
    }
}
