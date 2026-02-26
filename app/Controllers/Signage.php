<?php

namespace App\Controllers;

use App\Controllers\BaseController;

class Signage extends BaseController
{
    public function index()
    {
        // 1. FIX TIMEZONE: Paksa Server ikut Jam Indonesia
        date_default_timezone_set('Asia/Jakarta');

        $db = \Config\Database::connect();

        // Tanggal sekarang (WIB)
        $tanggal = date('Y-m-d');

        // Kunci Sesi
        $sesi = 'awal';

        // 2. QUERY GLOBAL
        $summaryGlobal = $db->table('presensi')
            ->select("
                SUM(CASE WHEN status = 'H' THEN 1 ELSE 0 END) as H,
                SUM(CASE WHEN status = 'S' THEN 1 ELSE 0 END) as S,
                SUM(CASE WHEN status = 'I' THEN 1 ELSE 0 END) as I,
                SUM(CASE WHEN status = 'A' THEN 1 ELSE 0 END) as A
            ")
            ->where(['tanggal' => $tanggal, 'sesi' => $sesi])
            ->get()->getRowArray();

        if (!$summaryGlobal) {
            $summaryGlobal = ['H' => 0, 'S' => 0, 'I' => 0, 'A' => 0];
        }

        $totalTerabsen = array_sum($summaryGlobal);
        $persentase = ($totalTerabsen > 0) ? round(($summaryGlobal['H'] / $totalTerabsen) * 100, 1) : 0;

        // 3. DATA PER JENJANG
        $jenjangs = ['7', '8', '9'];
        $statsJenjang = [];
        foreach ($jenjangs as $j) {
            $statsJenjang[$j] = $db->table('presensi p')
                ->select("
                    SUM(CASE WHEN p.status = 'S' THEN 1 ELSE 0 END) as S,
                    SUM(CASE WHEN p.status = 'I' THEN 1 ELSE 0 END) as I,
                    SUM(CASE WHEN p.status = 'A' THEN 1 ELSE 0 END) as A
                ")
                ->join('kelas k', 'k.id_kelas = p.id_kelas')
                ->where('p.tanggal', $tanggal)
                ->where('p.sesi', $sesi)
                ->where('k.tingkat', $j)
                ->get()->getRowArray();
        }

        // 4. RADAR EWS (FIX TOTAL: CURDATE DIGANTI PARAMETER)
        // Masalah Logic Timezone di SQL selesai disini.
        $top20 = $db->query("
            SELECT 
                s.nama_lengkap, 
                k.nama_kelas,
                SUM(CASE WHEN p.status = 'A' THEN 1 ELSE 0 END) as alfa,
                SUM(CASE WHEN p.status = 'S' THEN 1 ELSE 0 END) as sakit,
                SUM(CASE WHEN p.status = 'I' THEN 1 ELSE 0 END) as izin
            FROM presensi p 
            JOIN siswa s ON s.id_siswa = p.id_siswa 
            JOIN kelas k ON k.id_kelas = p.id_kelas
            WHERE p.tanggal >= DATE_SUB(?, INTERVAL 14 DAY) 
            AND p.tanggal <= ?
            GROUP BY p.id_siswa 
            HAVING (alfa + sakit + izin) > 0 
            ORDER BY alfa DESC, sakit DESC 
            LIMIT 20
        ", [$tanggal, $tanggal])->getResultArray();

        // 5. MONITORING KELAS
        $listKelas = $db->table('kelas k')
            ->select("k.nama_kelas, 
                 (SELECT COUNT(id_presensi) FROM presensi WHERE id_kelas = k.id_kelas AND tanggal = '$tanggal' AND status = 'H' AND sesi = '$sesi') as hadir,
                 (SELECT COUNT(id_presensi) FROM presensi WHERE id_kelas = k.id_kelas AND tanggal = '$tanggal' AND sesi = '$sesi') as total")
            ->orderBy('nama_kelas', 'ASC')
            ->get()->getResultArray();

        return view('public/signage', [
            'persentase'    => $persentase,
            'summaryGlobal' => $summaryGlobal,
            'statsJenjang'  => $statsJenjang,
            'radarEWS'      => $top20,
            'listKelas'     => $listKelas,
            'totalTerabsen' => $totalTerabsen
        ]);
    }
}
