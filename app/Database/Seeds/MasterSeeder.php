<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class MasterSeeder extends Seeder
{
    public function run()
    {
        // --- 1. CONFIG SYSTEM ---
        $this->db->table('config_system')->insert([
            'param' => 'nama_sekolah',
            'value' => 'MTsN 4 Jombang'
        ]);

        // --- 2. TAHUN AJARAN ---
        $this->db->table('tahun_ajaran')->insert([
            'tahun'    => '2025/2026',
            'semester' => 'Ganjil',
            'status'   => 'aktif'
        ]);
        $id_ta = $this->db->insertID();

        // --- 3. USERS (Admin, Operator, Guru) ---
        $pass = password_hash('password123', PASSWORD_BCRYPT);
        $users = [
            [
                'username'     => 'admin',
                'password'     => $pass,
                'role'         => 'admin',
                'nama_lengkap' => 'Administrator Utama'
            ],
            [
                'username'     => 'operator',
                'password'     => $pass,
                'role'         => 'operator',
                'nama_lengkap' => 'Staf Operator MTsN'
            ],
            [
                'username'     => 'wali7a',
                'password'     => $pass,
                'role'         => 'wali_kelas',
                'nama_lengkap' => 'Drs. Ahmad Mudzakir'
            ],
            [
                'username'     => 'guru01',
                'password'     => $pass,
                'role'         => 'guru_mapel',
                'nama_lengkap' => 'Siti Aminah, S.Pd.'
            ]
        ];
        $this->db->table('users')->insertBatch($users);
        $id_wali = $this->db->insertID() - 1; // ID untuk wali7a (berdasarkan urutan insert)

        // --- 4. KELAS ---
        $kelas = [
            ['nama_kelas' => 'VII-A'],
            ['nama_kelas' => 'VII-B'],
            ['nama_kelas' => 'VIII-A'],
        ];
        $this->db->table('kelas')->insertBatch($kelas);
        $id_kelas_7a = $this->db->insertID() - 2; // ID untuk VII-A

        // --- 5. MAPEL (Khas MTs) ---
        $mapel = [
            ['nama_mapel' => 'Al-Qur\'an Hadits', 'kelompok' => 'A'],
            ['nama_mapel' => 'Akidah Akhlak', 'kelompok' => 'A'],
            ['nama_mapel' => 'Fikih', 'kelompok' => 'A'],
            ['nama_mapel' => 'Bahasa Arab', 'kelompok' => 'B'],
            ['nama_mapel' => 'Matematika', 'kelompok' => 'A'],
        ];
        $this->db->table('mapel')->insertBatch($mapel);

        // --- 6. SISWA (Data Induk) ---
        $siswa = [
            ['nisn' => '0011223301', 'nama_siswa' => 'ADITYA WICAKSONO'],
            ['nisn' => '0011223302', 'nama_siswa' => 'BUNGA CITRA LESTARI'],
            ['nisn' => '0011223303', 'nama_siswa' => 'CANDRA ADI PUTRA'],
            ['nisn' => '0011223304', 'nama_siswa' => 'DINA MARDIANA'],
            ['nisn' => '0011223305', 'nama_siswa' => 'EKO PRASETYO'],
        ];
        $this->db->table('siswa')->insertBatch($siswa);
        $start_siswa_id = $this->db->insertID();

        // --- 7. MAPPING ANGGOTA KELAS (Relasi Siswa -> Kelas -> TA) ---
        $anggota = [];
        for ($i = 0; $i < 5; $i++) {
            $anggota[] = [
                'id_siswa' => $start_siswa_id + $i,
                'id_kelas' => $id_kelas_7a,
                'id_ta'    => $id_ta
            ];
        }
        $this->db->table('anggota_kelas')->insertBatch($anggota);

        // --- 8. MAPPING WALI KELAS (Relasi Guru -> Kelas -> TA) ---
        $this->db->table('mapping_wali')->insert([
            'id_user'  => $id_wali,
            'id_kelas' => $id_kelas_7a,
            'id_ta'    => $id_ta
        ]);
    }
}
