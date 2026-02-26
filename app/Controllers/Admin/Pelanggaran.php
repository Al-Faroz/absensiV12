<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;

class Pelanggaran extends BaseController
{
    protected $db;

    public function __construct()
    {
        $this->db = \Config\Database::connect();
    }

    // --- HALAMAN UTAMA (DASHBOARD PELANGGARAN) ---
    public function index()
    {
        // 1. Ambil ID Tahun Ajaran Aktif (Wajib untuk JOIN Kelas)
        $ta_aktif = $this->db->table('tahun_ajaran')->where('status', 'aktif')->get()->getRowArray();
        $id_ta = $ta_aktif['id_tahun'] ?? 0;

        // 2. Ambil Data Pelanggaran Hari Ini (Live Feed)
        $today = date('Y-m-d');
        $kasus_harian = $this->db->table('tb_catatan_kasus')
            ->select('tb_catatan_kasus.*, siswa.nama_lengkap, kelas.nama_kelas, ref_pelanggaran.nama_pelanggaran, ref_pelanggaran.poin, ref_pelanggaran.kategori')
            ->join('siswa', 'siswa.id_siswa = tb_catatan_kasus.id_siswa')
            // JOIN ke Anggota Kelas & Kelas agar tidak error "Unknown column nama_kelas"
            ->join('anggota_kelas', 'anggota_kelas.id_siswa = siswa.id_siswa AND anggota_kelas.id_ta = ' . $id_ta, 'left')
            ->join('kelas', 'kelas.id_kelas = anggota_kelas.id_kelas', 'left')
            ->join('ref_pelanggaran', 'ref_pelanggaran.id_jenis = tb_catatan_kasus.id_jenis')
            ->where('tb_catatan_kasus.tanggal', $today)
            ->orderBy('tb_catatan_kasus.created_at', 'DESC')
            ->get()->getResultArray();

        // 3. Ambil "Wanted List" (Top 5 Siswa Poin Tertinggi)
        $top_siswa = $this->db->table('tb_catatan_kasus')
            ->select('siswa.id_siswa, siswa.nama_lengkap, kelas.nama_kelas, SUM(ref_pelanggaran.poin) as total_poin')
            ->join('siswa', 'siswa.id_siswa = tb_catatan_kasus.id_siswa')
            ->join('anggota_kelas', 'anggota_kelas.id_siswa = siswa.id_siswa AND anggota_kelas.id_ta = ' . $id_ta, 'left')
            ->join('kelas', 'kelas.id_kelas = anggota_kelas.id_kelas', 'left')
            ->join('ref_pelanggaran', 'ref_pelanggaran.id_jenis = tb_catatan_kasus.id_jenis')
            ->groupBy('siswa.id_siswa')
            ->orderBy('total_poin', 'DESC')
            ->limit(5)
            ->get()->getResultArray();

        // 4. Ambil Master Pelanggaran (Untuk Dropdown)
        $master_pelanggaran = $this->db->table('ref_pelanggaran')
            ->orderBy('kategori', 'ASC')
            ->orderBy('nama_pelanggaran', 'ASC')
            ->get()->getResultArray();

        $data = [
            'title'        => 'Buku Saku Digital (BK)',
            'kasus_harian' => $kasus_harian,
            'top_siswa'    => $top_siswa,
            'pelanggaran'  => $master_pelanggaran,
            'tgl_skrg'     => $today
        ];

        return view('admin/pelanggaran/list_kasus', $data);
    }

    // --- PROSES SIMPAN DATA ---
    public function simpan()
    {
        $id_siswa = $this->request->getPost('id_siswa');
        $id_jenis = $this->request->getPost('id_jenis');
        $tanggal  = $this->request->getPost('tanggal');
        $catatan  = $this->request->getPost('catatan');
        $tindak   = $this->request->getPost('tindak_lanjut');

        // Ambil ID User yang sedang login (Admin/Operator)
        $id_pencatat = session()->get('id_user');

        if (!$id_siswa || !$id_jenis) {
            return redirect()->back()->with('error', 'Data Siswa & Jenis Pelanggaran wajib diisi!');
        }

        $data = [
            'id_siswa'      => $id_siswa,
            'id_jenis'      => $id_jenis,
            'tanggal'       => $tanggal,
            'catatan'       => $catatan,
            'tindak_lanjut' => $tindak,
            'id_pencatat'   => $id_pencatat
        ];

        $this->db->table('tb_catatan_kasus')->insert($data);

        return redirect()->to('admin/pelanggaran')->with('success', 'Pelanggaran berhasil dicatat.');
    }

    // --- AJAX CARI SISWA (Untuk Select2) ---
    public function ajax_cari_siswa()
    {
        if (!$this->request->isAJAX()) return "Akses Ditolak";

        $keyword = $this->request->getGet('q');

        // Ambil TA Aktif
        $ta_aktif = $this->db->table('tahun_ajaran')->where('status', 'aktif')->get()->getRowArray();
        $id_ta = $ta_aktif['id_tahun'] ?? 0;

        // Cari Siswa + Nama Kelas
        $data = $this->db->table('siswa')
            ->select('siswa.id_siswa as id, CONCAT(siswa.nama_lengkap, " (", COALESCE(kelas.nama_kelas, "Belum Masuk Kelas"), ")") as text')
            ->join('anggota_kelas', 'anggota_kelas.id_siswa = siswa.id_siswa AND anggota_kelas.id_ta = ' . $id_ta, 'left')
            ->join('kelas', 'kelas.id_kelas = anggota_kelas.id_kelas', 'left')
            ->groupStart()
            ->like('siswa.nama_lengkap', $keyword)
            ->orLike('siswa.nis_lokal', $keyword) // Pakai nis_lokal sesuai Model
            ->groupEnd()
            ->where('siswa.status_aktif', 1)
            ->limit(10)
            ->get()->getResultArray();

        return $this->response->setJSON(['results' => $data]);
    }

    // --- HAPUS KASUS ---
    public function hapus($id_kasus)
    {
        $this->db->table('tb_catatan_kasus')->where('id_kasus', $id_kasus)->delete();
        return redirect()->to('admin/pelanggaran')->with('success', 'Data kasus berhasil dihapus.');
    }

    // --- [FITUR BARU] REDIRECT PENCARIAN ---
    public function cari_redirect()
    {
        $id_siswa = $this->request->getPost('id_siswa_cari');
        if (!$id_siswa) {
            return redirect()->back()->with('error', 'Silakan pilih siswa terlebih dahulu.');
        }
        return redirect()->to('admin/pelanggaran/history/' . $id_siswa);
    }

    // --- [FITUR BARU] HALAMAN DETAIL HISTORY ---
    public function history($id_siswa)
    {
        // 1. Ambil Data Siswa & Kelas
        $ta_aktif = $this->db->table('tahun_ajaran')->where('status', 'aktif')->get()->getRowArray();
        $id_ta = $ta_aktif['id_tahun'] ?? 0;

        $siswa = $this->db->table('siswa')
            ->select('siswa.*, kelas.nama_kelas, anggota_kelas.id_kelas')
            ->join('anggota_kelas', 'anggota_kelas.id_siswa = siswa.id_siswa AND anggota_kelas.id_ta = ' . $id_ta, 'left')
            ->join('kelas', 'kelas.id_kelas = anggota_kelas.id_kelas', 'left')
            ->where('siswa.id_siswa', $id_siswa)
            ->get()->getRowArray();

        if (!$siswa) {
            return redirect()->to('admin/pelanggaran')->with('error', 'Siswa tidak ditemukan.');
        }

        // 2. Ambil Riwayat Pelanggaran
        $riwayat = $this->db->table('tb_catatan_kasus')
            ->select('tb_catatan_kasus.*, ref_pelanggaran.nama_pelanggaran, ref_pelanggaran.poin, ref_pelanggaran.kategori, users.nama_user as pencatat')
            ->join('ref_pelanggaran', 'ref_pelanggaran.id_jenis = tb_catatan_kasus.id_jenis')
            ->join('users', 'users.id_user = tb_catatan_kasus.id_pencatat', 'left')
            ->where('tb_catatan_kasus.id_siswa', $id_siswa)
            ->orderBy('tb_catatan_kasus.tanggal', 'DESC')
            ->get()->getResultArray();

        // 3. Hitung Total Poin
        $total_poin = 0;
        foreach ($riwayat as $r) {
            $total_poin += $r['poin'];
        }

        $data = [
            'title'      => 'Riwayat Pelanggaran Siswa',
            'siswa'      => $siswa,
            'riwayat'    => $riwayat,
            'total_poin' => $total_poin
        ];

        return view('admin/pelanggaran/detail_siswa', $data);
    }

    // --- [FITUR BARU] EXPORT EXCEL ---
    public function export($id_siswa = null)
    {
        // Set Header untuk Download File Excel
        header("Content-type: application/vnd-ms-excel");
        header("Content-Disposition: attachment; filename=Data_Pelanggaran_" . date('Y-m-d') . ".xls");

        $builder = $this->db->table('tb_catatan_kasus')
            ->select('tb_catatan_kasus.tanggal, siswa.nama_lengkap, siswa.nis_lokal, kelas.nama_kelas, ref_pelanggaran.nama_pelanggaran, ref_pelanggaran.poin, tb_catatan_kasus.catatan, tb_catatan_kasus.tindak_lanjut')
            ->join('siswa', 'siswa.id_siswa = tb_catatan_kasus.id_siswa')
            ->join('ref_pelanggaran', 'ref_pelanggaran.id_jenis = tb_catatan_kasus.id_jenis')
            // Join kelas (ambil yang aktif saja)
            ->join('anggota_kelas', 'anggota_kelas.id_siswa = siswa.id_siswa', 'left')
            ->join('kelas', 'kelas.id_kelas = anggota_kelas.id_kelas', 'left')
            ->join('tahun_ajaran', 'tahun_ajaran.id_tahun = anggota_kelas.id_ta', 'left')
            ->where('tahun_ajaran.status', 'aktif')
            ->orderBy('tb_catatan_kasus.tanggal', 'DESC');

        if ($id_siswa) {
            $builder->where('tb_catatan_kasus.id_siswa', $id_siswa);
        }

        $data = $builder->get()->getResultArray();

        // Render Tabel HTML (Excel akan membacanya sebagai sel)
        echo '<table border="1">';
        echo '<thead><tr>
                <th>TANGGAL</th>
                <th>NIS</th>
                <th>NAMA SISWA</th>
                <th>KELAS</th>
                <th>PELANGGARAN</th>
                <th>POIN</th>
                <th>CATATAN</th>
                <th>TINDAK LANJUT</th>
              </tr></thead>';
        echo '<tbody>';
        foreach ($data as $row) {
            echo '<tr>';
            echo '<td>' . $row['tanggal'] . '</td>';
            echo '<td>' . $row['nis_lokal'] . '</td>'; // Gunakan nis_lokal
            echo '<td>' . $row['nama_lengkap'] . '</td>';
            echo '<td>' . $row['nama_kelas'] . '</td>';
            echo '<td>' . $row['nama_pelanggaran'] . '</td>';
            echo '<td>' . $row['poin'] . '</td>';
            echo '<td>' . $row['catatan'] . '</td>';
            echo '<td>' . $row['tindak_lanjut'] . '</td>';
            echo '</tr>';
        }
        echo '</tbody></table>';
        exit;
    }
}
