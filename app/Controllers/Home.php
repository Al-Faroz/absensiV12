<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index()
    {
        $db = \Config\Database::connect();
        echo "Database Aktif: " . $db->getDatabase() . "<br>";

        echo "Daftar Tabel yang Ditemukan:<br>";
        $tables = $db->listTables();
        foreach ($tables as $table) {
            echo "- " . $table . "<br>";
        }

        if (in_array('users', $tables)) {
            echo "<br><b>STATUS: TABEL USERS DITEMUKAN!</b>";
        } else {
            echo "<br><b style='color:red;'>STATUS: TABEL USERS TIDAK ADA DI DB INI!</b>";
        }
    }
}
