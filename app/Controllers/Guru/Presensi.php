<?php

namespace App\Controllers\Guru;

use App\Controllers\BaseController;
use App\Models\PresensiModel;
use App\Models\TahunAjaranModel;

class Presensi extends BaseController
{
    protected $presensiModel;
    protected $taModel;

    public function __construct()
    {
        date_default_timezone_set('Asia/Jakarta');
        $this->presensiModel = new PresensiModel();
        // Bypass model TA untuk keamanan
        $this->taModel = new TahunAjaranModel();
    }

    public function index()
    {
        $db = \Config\Database::connect();
        $id_guru = session()->get('id_guru');
        $role = strtolower(session()->get('role'));

        // Ambil TA Aktif
        $ta_aktif = $db->table('tahun_ajaran')->where('status', 'aktif')->get()->getRowArray();
        $id_ta = $ta_aktif['id_tahun'] ?? 0;

        // Cek Status Wali Kelas
        $walasData = $db->table('mapping_wali')
            ->where(['id_guru' => $id_guru, 'id_ta' => $id_ta])
            ->get()->getRowArray();
        $isWalas = !empty($walasData);

        // Hak Akses Revisi (Hanya Admin, Operator, & Walas yang bersangkutan)
        $akses_revisi = ($role == 'admin' || $role == 'operator' || $isWalas);
        $bisa_ganti_tanggal = $akses_revisi;

        $kelas_list = $db->table('kelas')->orderBy('nama_kelas', 'ASC')->get()->getResultArray();
        $mapel = $db->table('mapel')->orderBy('nama_mapel', 'ASC')->get()->getResultArray();

        $tgl_skrg = date('Y-m-d');
        $bulan = [1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
        $tgl_indo = date('j') . ' ' . $bulan[(int)date('n')] . ' ' . date('Y');

        // --- [PENAMBAHAN BARU: AGAR KONEK KE DASHBOARD] ---
        // Kita hitung sesi otomatis berdasarkan jam server
        $jam_sekarang = (int)date('H');
        $auto_sesi = ($jam_sekarang >= 12) ? 'akhir' : 'awal';
        // ---------------------------------------------------

        $data = [
            'title'              => 'Input Presensi Harian',
            'kelas_list'         => $kelas_list,
            'mapel'              => $mapel,
            'tgl_sekarang'       => $tgl_skrg,
            'tgl_indo'           => $tgl_indo,
            'bisa_ganti_tanggal' => $bisa_ganti_tanggal,
            'akses_revisi'       => $akses_revisi,
            'isWalas'            => $isWalas,
            'locked_kelas'       => ($isWalas) ? $walasData['id_kelas'] : null,

            // Variabel ini dikirim ke View agar JavaScript bisa memilih dropdown otomatis
            'auto_kelas'         => $this->request->getGet('auto_kelas'),
            'auto_sesi'          => $auto_sesi
        ];

        return view('guru/presensi/index', $data);
    }

    private function normalizeSesi($inputSesi)
    {
        if (in_array(strtolower((string)$inputSesi), ['2', 'siang', 'akhir'])) {
            return 'akhir';
        }
        return 'awal';
    }

    // --- LOGIKA INPUT BARU (MENGGUNAKAN KODE ASLI ANDA) ---
    // Keamanan: Cek Duplikat Input & Kolom JK yang benar
    public function load_siswa_input()
    {
        $id_kelas = $this->request->getGet('id_kelas');
        $sesi_raw = $this->request->getGet('sesi');
        $tanggal  = $this->request->getGet('tanggal');
        $sesi = $this->normalizeSesi($sesi_raw);

        $db = \Config\Database::connect();

        // 1. Cek TA Aktif
        $ta = $db->table('tahun_ajaran')->where('status', 'aktif')->get()->getRowArray();
        if (!$ta) return '<div class="alert alert-danger">Error: Tidak ada Tahun Ajaran Aktif.</div>';
        $id_ta = $ta['id_tahun'];

        // 2. Cek Data Ganda (KEAMANAN: Jika sudah absen, tolak!)
        $cek = $db->table('presensi')
            ->where(['id_kelas' => $id_kelas, 'tanggal' => $tanggal, 'sesi' => $sesi])
            ->countAllResults();

        if ($cek > 0) {
            return '<div class="alert alert-warning text-center">
                <strong>DATA SUDAH ADA</strong><br>
                Absensi untuk tanggal & sesi ini sudah diinput.<br>
                Silakan masuk ke tab <b>REVISI</b> untuk mengubah data.
            </div>';
        }

        // 3. Ambil Siswa (FIX: Menggunakan kolom 'jk' sesuai database Anda)
        $siswa = $db->table('anggota_kelas')
            ->select('siswa.id_siswa, siswa.nama_lengkap, siswa.jk')
            ->join('siswa', 'siswa.id_siswa = anggota_kelas.id_siswa')
            ->where('anggota_kelas.id_kelas', $id_kelas)
            ->where('anggota_kelas.id_ta', $id_ta)
            ->orderBy('siswa.nama_lengkap', 'ASC')
            ->get()->getResultArray();

        if (empty($siswa)) {
            return '<div class="alert alert-info">Data siswa kosong. Hubungi admin mapping kelas.</div>';
        }

        // 4. Render HTML
        $html = '<div class="row">';
        foreach ($siswa as $s) {
            $initial = strtoupper(substr($s['nama_lengkap'], 0, 1));
            // FIX: Menggunakan kolom 'jk'
            $bg = ($s['jk'] == 'L') ? 'bg-primary' : 'bg-success';

            $html .= '
            <div class="col-md-6 col-lg-4 mb-3 siswa-card" data-nama="' . strtolower($s['nama_lengkap']) . '">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-3 d-flex align-items-center">
                        <div class="avatar-char ' . $bg . ' text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width:45px; height:45px; font-weight:bold; font-size:18px;">' . $initial . '</div>
                        <div class="flex-grow-1 overflow-hidden">
                            <h6 class="mb-1 text-truncate">' . $s['nama_lengkap'] . '</h6>
                            <div class="btn-group btn-group-sm w-100 btn-group-absen" role="group">
                                <input type="radio" class="btn-check" name="status[' . $s['id_siswa'] . ']" id="h_' . $s['id_siswa'] . '" value="H" checked><label class="btn btn-outline-success" for="h_' . $s['id_siswa'] . '">H</label>
                                <input type="radio" class="btn-check" name="status[' . $s['id_siswa'] . ']" id="s_' . $s['id_siswa'] . '" value="S"><label class="btn btn-outline-info" for="s_' . $s['id_siswa'] . '">S</label>
                                <input type="radio" class="btn-check" name="status[' . $s['id_siswa'] . ']" id="i_' . $s['id_siswa'] . '" value="I"><label class="btn btn-outline-warning" for="i_' . $s['id_siswa'] . '">I</label>
                                <input type="radio" class="btn-check" name="status[' . $s['id_siswa'] . ']" id="a_' . $s['id_siswa'] . '" value="A"><label class="btn btn-outline-danger" for="a_' . $s['id_siswa'] . '">A</label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>';
        }
        $html .= '</div>';
        return $html;
    }

    // --- LOGIKA REVISI (MENGGUNAKAN KODE ASLI ANDA) ---
    public function load_siswa_update()
    {
        $id_kelas = $this->request->getGet('id_kelas');
        $sesi_raw = $this->request->getGet('sesi');
        $tanggal  = $this->request->getGet('tanggal');
        $sesi = $this->normalizeSesi($sesi_raw);

        // KEAMANAN: Validasi Hak Akses Revisi
        if (!$this->cekHakAksesRevisiBool($id_kelas)) {
            return '<div class="alert alert-danger text-center">
                <strong>AKSES DITOLAK</strong><br>
                Anda tidak memiliki akses untuk merevisi kelas ini.<br>
                Hanya Wali Kelas, Admin, atau Operator yang diizinkan.
            </div>';
        }

        $db = \Config\Database::connect();

        // Ambil Data Presensi Existing
        // FIX: Menggunakan kolom 'jk'
        $data_absen = $db->table('presensi')
            ->select('presensi.*, siswa.nama_lengkap, siswa.jk')
            ->join('siswa', 'siswa.id_siswa = presensi.id_siswa')
            ->where(['presensi.id_kelas' => $id_kelas, 'presensi.tanggal' => $tanggal, 'presensi.sesi' => $sesi])
            ->orderBy('siswa.nama_lengkap', 'ASC')
            ->get()->getResultArray();

        if (empty($data_absen)) {
            return '<div class="alert alert-danger text-center">
                <strong>DATA TIDAK DITEMUKAN</strong><br>
                Belum ada data absensi pada Tanggal/Sesi ini.<br>
                Silakan gunakan tab <b>INPUT BARU</b>.
            </div>';
        }

        $html = '<input type="hidden" name="mode_penyimpanan" value="revisi">';
        $html .= '<div class="row">';
        foreach ($data_absen as $row) {
            $initial = strtoupper(substr($row['nama_lengkap'], 0, 1));
            // FIX: Menggunakan kolom 'jk'
            $bg = ($row['jk'] == 'L') ? 'bg-primary' : 'bg-success';

            // Logic Checked Radio Button
            $cH = ($row['status'] == 'H') ? 'checked' : '';
            $cS = ($row['status'] == 'S') ? 'checked' : '';
            $cI = ($row['status'] == 'I') ? 'checked' : '';
            $cA = ($row['status'] == 'A') ? 'checked' : '';

            $html .= '
            <div class="col-md-6 col-lg-4 mb-3 siswa-card" data-nama="' . strtolower($row['nama_lengkap']) . '">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-3 d-flex align-items-center">
                        <div class="avatar-char ' . $bg . ' text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width:45px; height:45px; font-weight:bold; font-size:18px;">' . $initial . '</div>
                        <div class="flex-grow-1 overflow-hidden">
                            <h6 class="mb-1 text-truncate">' . $row['nama_lengkap'] . '</h6>
                            <div class="btn-group btn-group-sm w-100 btn-group-absen" role="group">
                                <input type="radio" class="btn-check" name="status[' . $row['id_siswa'] . ']" id="u_h_' . $row['id_siswa'] . '" value="H" ' . $cH . '><label class="btn btn-outline-success" for="u_h_' . $row['id_siswa'] . '">H</label>
                                <input type="radio" class="btn-check" name="status[' . $row['id_siswa'] . ']" id="u_s_' . $row['id_siswa'] . '" value="S" ' . $cS . '><label class="btn btn-outline-info" for="u_s_' . $row['id_siswa'] . '">S</label>
                                <input type="radio" class="btn-check" name="status[' . $row['id_siswa'] . ']" id="u_i_' . $row['id_siswa'] . '" value="I" ' . $cI . '><label class="btn btn-outline-warning" for="u_i_' . $row['id_siswa'] . '">I</label>
                                <input type="radio" class="btn-check" name="status[' . $row['id_siswa'] . ']" id="u_a_' . $row['id_siswa'] . '" value="A" ' . $cA . '><label class="btn btn-outline-danger" for="u_a_' . $row['id_siswa'] . '">A</label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>';
        }
        $html .= '</div>';
        return $html;
    }

    // Fungsi Simpan (MENGGUNAKAN KODE ASLI ANDA)
    public function simpan()
    {
        $db = \Config\Database::connect();
        $id_guru_session = session()->get('id_guru');
        $id_user_session = session()->get('id_user');
        $role = strtolower(session()->get('role') ?? '');

        // KEAMANAN: Membedakan pencatat Admin vs Guru
        $id_pencatat = (in_array($role, ['admin', 'operator'])) ? $id_user_session : $id_guru_session;

        $mode_raw = $this->request->getPost('mode_penyimpanan');
        $id_kelas = $this->request->getPost('id_kelas');
        $sesi_raw = $this->request->getPost('sesi');
        $tanggal  = $this->request->getPost('tanggal');
        $status   = $this->request->getPost('status');

        if (empty($status)) {
            return redirect()->back()->with('error', 'Gagal: Data presensi kosong.');
        }

        $sesi = $this->normalizeSesi($sesi_raw);
        $mode = ($mode_raw == 'revisi') ? 'revisi' : 'baru';

        // KEAMANAN: Validasi Akses Revisi saat Simpan
        if ($mode == 'revisi') {
            if (!$this->cekHakAksesRevisiBool($id_kelas)) {
                return redirect()->to('presensi')->with('error', 'AKSES DITOLAK: Anda tidak berhak merevisi kelas ini.');
            }
        }

        // KEAMANAN: Cek Duplikat Input (Double Submit Prevention)
        $cek_exist = $db->table('presensi')->where(['id_kelas' => $id_kelas, 'tanggal' => $tanggal, 'sesi' => $sesi])->countAllResults();

        if ($mode == 'baru' && $cek_exist > 0) {
            return redirect()->to('presensi')->with('error', 'Gagal: Presensi sesi ini sudah ada. Gunakan menu REVISI.');
        }

        $db->transStart();
        foreach ($status as $id_siswa => $st) {
            // Jika mode Revisi, lakukan UPDATE
            if ($mode == 'revisi') {
                $db->table('presensi')
                    ->where(['id_siswa' => $id_siswa, 'tanggal' => $tanggal, 'sesi' => $sesi])
                    ->update(['status' => $st, 'id_guru' => $id_pencatat]);
            } else {
                // Jika mode Baru, lakukan INSERT
                $data = [
                    'tanggal'  => $tanggal,
                    'id_kelas' => $id_kelas,
                    'id_siswa' => $id_siswa,
                    'id_guru'  => $id_pencatat,
                    'sesi'     => $sesi,
                    'status'   => $st,
                    'id_mapel' => 0
                ];
                $this->presensiModel->insert($data);
            }
        }
        $db->transComplete();

        $pesan = ($mode == 'revisi') ? 'Data presensi berhasil DIPERBARUI.' : 'Data presensi berhasil DISIMPAN.';
        return redirect()->to('presensi')->with('success', $pesan);
    }

    // Fungsi Helper Keamanan (MENGGUNAKAN KODE ASLI ANDA)
    private function cekHakAksesRevisiBool($id_kelas_req)
    {
        $role = strtolower(session()->get('role'));
        if (in_array($role, ['admin', 'operator'])) return true;

        $db = \Config\Database::connect();
        $id_guru = session()->get('id_guru');
        $ta_aktif = $db->table('tahun_ajaran')->where('status', 'aktif')->get()->getRowArray();
        $id_ta = $ta_aktif['id_tahun'] ?? 0;

        $walas = $db->table('mapping_wali')
            ->where(['id_guru' => $id_guru, 'id_ta' => $id_ta])
            ->get()->getRowArray();

        if (!$walas) return false;
        if ($walas['id_kelas'] != $id_kelas_req) return false;

        return true;
    }
}
