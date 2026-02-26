<?php

namespace App\Models;

use CodeIgniter\Model;

class UserMenuModel extends Model
{
    protected $table            = 'user_menu';
    protected $primaryKey       = 'id';
    protected $allowedFields    = ['parent_id', 'title', 'url', 'icon', 'type', 'urutan', 'is_active'];

    // 1. Ambil Menu Sesuai Role (Untuk Sidebar Layout)
    public function getMenuByRole($role)
    {
        return $this->select('user_menu.*')
            ->join('user_access_menu', 'user_access_menu.menu_id = user_menu.id')
            ->where('user_access_menu.role', $role)
            ->where('user_menu.is_active', 1)
            ->orderBy('user_menu.urutan', 'ASC')
            ->distinct()
            ->findAll();
    }

    // 2. Ambil Semua Menu untuk CRUD (Admin) - Diurutkan agar rapi
    public function getAllMenu()
    {
        // Urutkan berdasarkan Parent dulu, baru urutan itemnya
        return $this->orderBy('parent_id', 'ASC')
            ->orderBy('urutan', 'ASC')
            ->findAll();
    }

    // 3. Ambil List Menu yang bisa jadi Parent (Hanya type Header atau Item Utama)
    public function getParentMenus()
    {
        return $this->where('parent_id', 0)
            ->orderBy('urutan', 'ASC')
            ->findAll();
    }

    // 4. Helper: Ambil Role yang punya akses ke menu ini
    public function getAccessRoles($menu_id)
    {
        $db = \Config\Database::connect();
        $query = $db->table('user_access_menu')->where('menu_id', $menu_id)->get();
        return array_column($query->getResultArray(), 'role');
    }

    // 5. Update Akses Role
    public function updateAccess($menu_id, $roles = [])
    {
        $db = \Config\Database::connect();

        // Hapus akses lama
        $db->table('user_access_menu')->where('menu_id', $menu_id)->delete();

        // Masukkan akses baru
        if (!empty($roles)) {
            $dataInsert = [];
            foreach ($roles as $role) {
                $dataInsert[] = [
                    'role'    => $role,
                    'menu_id' => $menu_id
                ];
            }
            $db->table('user_access_menu')->insertBatch($dataInsert);
        }
    }
}
