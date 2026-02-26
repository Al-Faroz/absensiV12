<?php

namespace App\Controllers\Admin\Mapping;

use App\Controllers\BaseController;
use App\Models\AnggotaKelasModel;
use App\Models\KelasModel;
use App\Models\TahunAjaranModel;

class AnggotaKelas extends BaseController
{
    protected $anggotaModel;
    protected $kelasModel;
    protected $taModel;

    public function __construct()
    {
        $this->anggotaModel = new AnggotaKelasModel();
        $this->kelasModel = new KelasModel();
        $this->taModel = new TahunAjaranModel();
    }

    // HALAMAN 1: Daftar Kelas
    public function index()
    {
        $ta_aktif = $this->taModel->where('status', 'aktif')->first();

        if (!$ta_aktif) {
            return redirect()->to('/admin/dashboard')->with('error', 'Setel Tahun Ajaran Aktif dulu!');
        }

        // Ambil Data Kelas
        $kelas = $this->kelasModel->orderBy('nama_kelas', 'ASC')->findAll();

        // Ambil Hitungan Siswa per Kelas
        $counts = $this->anggotaModel->countSiswaPerKelas($ta_aktif['id_tahun']);

        // Mapping hitungan ke array kelas biar gampang di View
        $jumlah_siswa = [];
        foreach ($counts as $c) {
            $jumlah_siswa[$c['id_kelas']] = $c['jumlah'];
        }

        $data = [
            'title'     => 'Mapping Anggota Kelas',
            'ta_aktif'  => $ta_aktif,
            'kelas'     => $kelas,
            'jumlah'    => $jumlah_siswa
        ];

        return view('admin/mapping/anggota_kelas/index', $data);
    }

    // HALAMAN 2: Manajemen Per Kelas
    public function manage($id_kelas)
    {
        $ta_aktif = $this->taModel->where('status', 'aktif')->first();
        $detail_kelas = $this->kelasModel->find($id_kelas);

        $data = [
            'title'             => 'Atur Siswa: ' . $detail_kelas['nama_kelas'],
            'ta_aktif'          => $ta_aktif,
            'kelas'             => $detail_kelas,
            'siswa_di_kelas'    => $this->anggotaModel->getSiswaByKelas($id_kelas, $ta_aktif['id_tahun']),
            // List Siswa yang belum punya kelas (Untuk Modal Tambah)
            'siswa_tersedia'    => $this->anggotaModel->getSiswaBelumMasukKelas($ta_aktif['id_tahun'])
        ];

        return view('admin/mapping/anggota_kelas/manage', $data);
    }

    // PROSES: Tambah Siswa (Bisa Banyak Sekaligus)
    public function add_siswa()
    {
        $id_ta    = $this->request->getPost('id_ta');
        $id_kelas = $this->request->getPost('id_kelas');
        $siswa_ids = $this->request->getPost('siswa_ids'); // Ini Array

        if (empty($siswa_ids)) {
            return redirect()->back()->with('error', 'Pilih minimal satu siswa!');
        }

        $data_insert = [];
        foreach ($siswa_ids as $id_siswa) {
            $data_insert[] = [
                'id_ta'    => $id_ta,
                'id_kelas' => $id_kelas,
                'id_siswa' => $id_siswa
            ];
        }

        $this->anggotaModel->insertBatch($data_insert);
        return redirect()->back()->with('success', count($data_insert) . ' Siswa berhasil dimasukkan.');
    }

    // PROSES: Hapus Siswa dari Kelas
    public function remove($id_anggota)
    {
        $this->anggotaModel->delete($id_anggota);
        return redirect()->back()->with('success', 'Siswa dikeluarkan dari kelas.');
    }
}
