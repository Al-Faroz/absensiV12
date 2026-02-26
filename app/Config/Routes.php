<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// --- 1. HALAMAN PUBLIK & AUTH ---
$routes->get('/', 'Auth::index');
$routes->get('login', 'Auth::index');
$routes->post('login/auth', 'Auth::loginAction');
$routes->get('logout', 'Auth::logout');
$routes->get('dashboard', 'Admin\Dashboard::index');
$routes->get('ews', 'Signage::index');

// --- 2. GRUP UTAMA: ADMIN ---
$routes->group('admin', ['filter' => 'role:admin,operator'], function ($routes) {

    // Dashboard Admin
    $routes->get('dashboard', 'Admin\Dashboard::index', ['filter' => 'role:admin,operator,guru,wali']);
    $routes->get('dashboard/ajax_cari_siswa', 'Admin\Dashboard::ajax_cari_siswa');
    $routes->get('dashboard/ajax_get_profil_siswa', 'Admin\Dashboard::ajax_get_profil_siswa');

    // --- [FIX] MODUL PELANGGARAN (BK) ---
    $routes->group('pelanggaran', ['filter' => 'role:admin,operator'], function ($routes) {
        $routes->get('/', 'Admin\Pelanggaran::index');
        $routes->post('simpan', 'Admin\Pelanggaran::simpan');
        $routes->get('hapus/(:num)', 'Admin\Pelanggaran::hapus/$1');
        $routes->get('history/(:num)', 'Admin\Pelanggaran::history/$1');
        $routes->get('ajax_cari_siswa', 'Admin\Pelanggaran::ajax_cari_siswa');

        // --- TAMBAHAN BARU ---
        $routes->post('cari_redirect', 'Admin\Pelanggaran::cari_redirect'); // Proses cari
        $routes->get('export', 'Admin\Pelanggaran::export'); // Export Semua
        $routes->get('export/(:num)', 'Admin\Pelanggaran::export/$1'); // Export Per Siswa
    });

    // --- MAPPING JADWAL KHUSUS ---
    $routes->get('mapping/jadwal-khusus', 'Admin\Mapping\JadwalKhusus::index');
    $routes->post('mapping/jadwal-khusus/simpan-waktu', 'Admin\Mapping\JadwalKhusus::simpanWaktu');
    $routes->get('mapping/jadwal-khusus/template', 'Admin\Mapping\JadwalKhusus::downloadTemplate');
    $routes->post('mapping/jadwal-khusus/import', 'Admin\Mapping\JadwalKhusus::processImport');
    $routes->get('mapping/jadwal-khusus/hapus/(:num)', 'Admin\Mapping\JadwalKhusus::hapus/$1');
    $routes->get('mapping/jadwal-khusus/reset', 'Admin\Mapping\JadwalKhusus::resetJadwal');

    // --- IMPORT SISWA LENGKAP ---
    $routes->get('import-lengkap', 'Admin\Master\ImportSiswaLengkap::index');
    $routes->post('import-lengkap/proses', 'Admin\Master\ImportSiswaLengkap::process');
    $routes->get('import-lengkap/template', 'Admin\Master\ImportSiswaLengkap::downloadTemplate');

    // Log Activity
    $routes->get('log', 'Admin\Log::index');
    $routes->post('log/fetch', 'Admin\Log::fetch');

    // CRUD Manajemen User
    $routes->get('users', 'Admin\Users::index');
    $routes->post('users/store', 'Admin\Users::store');
    $routes->post('users/update', 'Admin\Users::update');
    $routes->get('users/delete/(:num)', 'Admin\Users::delete/$1');

    // CRUD Master Alamat
    $routes->get('master/alamat', 'Admin\Master\Alamat::index');
    $routes->post('master/alamat/simpan', 'Admin\Master\Alamat::simpan');
    $routes->get('master/alamat/hapus/(:num)', 'Admin\Master\Alamat::hapus/$1');

    // CRUD Master Guru
    $routes->get('master/guru', 'Admin\Master\Guru::index');
    $routes->get('master/guru/tambah', 'Admin\Master\Guru::tambah');
    $routes->get('master/guru/edit/(:num)', 'Admin\Master\Guru::edit/$1');
    $routes->post('master/guru/simpan', 'Admin\Master\Guru::simpan');
    $routes->delete('master/guru/hapus/(:num)', 'Admin\Master\Guru::hapus/$1');
    $routes->get('master/guru/reset/(:num)', 'Admin\Master\Guru::reset/$1');
    $routes->get('master/guru/downloadTemplate', 'Admin\Master\Guru::downloadTemplate');
    $routes->post('master/guru/processImport', 'Admin\Master\Guru::processImport');
    $routes->get('master/guru/export', 'Admin\Master\Guru::export');

    // Grup Master Data
    $routes->group('master', function ($routes) {
        // CRUD Siswa
        $routes->get('siswa', 'Admin\Master\Siswa::index');
        $routes->get('siswa/tambah', 'Admin\Master\Siswa::tambah');
        $routes->get('siswa/edit/(:num)', 'Admin\Master\Siswa::edit/$1');
        $routes->post('siswa/simpan', 'Admin\Master\Siswa::simpan');
        $routes->delete('siswa/hapus/(:num)', 'Admin\Master\Siswa::hapus/$1');
        $routes->get('siswa/reset/(:num)', 'Admin\Master\Siswa::reset/$1');
        $routes->get('siswa/downloadTemplate', 'Admin\Master\Siswa::downloadTemplate');
        $routes->post('siswa/processImport', 'Admin\Master\Siswa::processImport');
        $routes->get('siswa/export', 'Admin\Master\Siswa::export');
    });

    // CRUD Master Kelas
    $routes->get('master/kelas', 'Admin\Master\Kelas::index');
    $routes->post('master/kelas/simpan', 'Admin\Master\Kelas::simpan');
    $routes->get('master/kelas/hapus/(:num)', 'Admin\Master\Kelas::hapus/$1');

    // CRUD Master Mapel
    $routes->get('master/mapel', 'Admin\Master\Mapel::index');
    $routes->post('master/mapel/simpan', 'Admin\Master\Mapel::simpan');
    $routes->get('master/mapel/hapus/(:num)', 'Admin\Master\Mapel::hapus/$1');

    // CRUD Master Tahun Ajaran
    $routes->get('master/tahun_ajaran', 'Admin\Master\TahunAjaran::index');
    $routes->post('master/tahun_ajaran/simpan', 'Admin\Master\TahunAjaran::simpan');
    $routes->get('master/tahun_ajaran/hapus/(:num)', 'Admin\Master\TahunAjaran::hapus/$1');
    $routes->get('master/tahun_ajaran/set_aktif/(:num)', 'Admin\Master\TahunAjaran::set_aktif/$1');

    // MAPPING DATA
    $routes->get('mapping/anggota-kelas', 'Admin\Mapping\AnggotaKelas::index');
    $routes->get('mapping/anggota-kelas/manage/(:num)', 'Admin\Mapping\AnggotaKelas::manage/$1');
    $routes->post('mapping/anggota-kelas/add_siswa', 'Admin\Mapping\AnggotaKelas::add_siswa');
    $routes->get('mapping/anggota-kelas/hapus_siswa/(:num)/(:num)', 'Admin\Mapping\AnggotaKelas::hapus_siswa/$1/$2');

    $routes->get('mapping/wali-kelas', 'Admin\Mapping\WaliKelas::index');
    $routes->post('mapping/wali-kelas/store', 'Admin\Mapping\WaliKelas::store');
    $routes->get('mapping/wali-kelas/hapus/(:num)', 'Admin\Mapping\WaliKelas::hapus/$1');

    $routes->get('mapping/pengajar', 'Admin\Mapping\Pengajar::index');
    $routes->post('mapping/pengajar/update', 'Admin\Mapping\Pengajar::update');

    // SETTINGS MENU
    $routes->get('settings/menu', 'Admin\Settings\Menu::index');
    $routes->post('settings/menu/simpan', 'Admin\Settings\Menu::simpan');
    $routes->get('settings/menu/hapus/(:num)', 'Admin\Settings\Menu::hapus/$1');

    // MANAJEMEN DATABASE (BACKUP)
    $routes->get('backup', 'Admin\Backup::index');
    $routes->get('backup/downloadFull', 'Admin\Backup::downloadFull');
    $routes->get('backup/downloadPresensi', 'Admin\Backup::downloadPresensi');
    $routes->get('backup/deletePresensi', 'Admin\Backup::deletePresensi');
    $routes->post('backup/restorePresensi', 'Admin\Backup::restorePresensi');
});

// --- GRUP PRESENSI ---
$routes->group('presensi', ['filter' => 'role:admin,guru,operator,wali'], function ($routes) {
    $routes->get('/', 'Guru\Presensi::index');
    $routes->get('load_siswa_input', 'Guru\Presensi::load_siswa_input');
    $routes->get('load_siswa_update', 'Guru\Presensi::load_siswa_update');
    $routes->post('simpan', 'Guru\Presensi::simpan');
});

// --- GRUP KHUSUS WALI KELAS ---
$routes->group('walikelas', ['filter' => 'role:admin,guru,wali,operator'], function ($routes) {
    $routes->get('siswa', 'Guru\Siswa::index');
    $routes->get('siswa/get_data/(:num)', 'Guru\Siswa::get_data/$1');
    $routes->post('siswa/update', 'Guru\Siswa::update');
});

// --- GRUP LAPORAN ---
$routes->group('laporan', ['filter' => 'role:admin,wali,operator,guru'], function ($routes) {
    $routes->get('matrix', 'Guru\Laporan::index');
    $routes->get('exportExcel', 'Guru\Laporan::exportExcel');
});
