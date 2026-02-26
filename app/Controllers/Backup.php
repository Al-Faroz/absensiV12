<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use CodeIgniter\Files\File;

class Backup extends BaseController
{
    public function index()
    {
        $db = \Config\Database::connect();

        // Ambil riwayat backup terakhir dari log (opsional jika ada tabel log)
        // Atau kita simpan di file config sederhana
        $lastBackup = cache()->get('last_database_backup');

        $data = [
            'title' => 'Database Backup System',
            'last_backup' => $lastBackup
        ];

        return view('admin/backup/index', $data);
    }

    public function download()
    {
        // Memuat Database Utility
        $db = \Config\Database::connect();
        $util = \Config\Database::utils();

        // Pengaturan Backup
        $prefs = [
            'format'             => 'sql',
            'filename'           => 'backup_mtsn4jbg_' . date('Y-m-d_H-i-s') . '.sql',
            'add_drop'           => TRUE,
            'add_insert'         => TRUE,
            'newline'            => "\n",
            'foreign_key_checks' => FALSE,
        ];

        // Proses Backup
        $backup = $util->backup($prefs, $db);

        // Simpan waktu backup ke cache untuk peringatan berkala
        cache()->save('last_database_backup', date('Y-m-d H:i:s'), 2592000); // Simpan 30 hari

        // Download file ke browser
        return $this->response->download($prefs['filename'], $backup);
    }
}
