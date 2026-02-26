<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table            = 'users';
    protected $primaryKey       = 'id_user';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array'; // Wajib array agar controller mudah baca

    // Sesuai dengan Schema V9 yang sudah dikunci
    protected $allowedFields    = [
        'nama_user',
        'username',
        'password',
        'role',
        'is_active',
        'id_guru',
        'id_siswa',
        'is_first_login'
    ];
}
