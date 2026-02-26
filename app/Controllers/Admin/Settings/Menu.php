<?php

namespace App\Controllers\Admin\Settings;

use App\Controllers\BaseController;
use App\Models\UserMenuModel;

class Menu extends BaseController
{
    protected $menuModel;

    public function __construct()
    {
        $this->menuModel = new UserMenuModel();
    }

    public function index()
    {
        // Ambil semua menu
        $menus = $this->menuModel->getAllMenu();

        // Inject data 'roles' ke setiap menu
        foreach ($menus as &$m) {
            $m['roles'] = $this->menuModel->getAccessRoles($m['id']);
        }

        // Ambil Parent (Hanya yang type header atau parent_id 0)
        $parents = $this->menuModel->getParentMenus();

        // DAFTAR ROLE (Hardcode sesuai Database Ndan / atau bisa ambil dari tabel role jika ada)
        // Sesuai CSV: admin, operator, guru, wali kelas, siswa
        $availableRoles = ['admin', 'operator', 'guru', 'wali kelas', 'siswa'];

        $data = [
            'title'   => 'Manajemen Sidebar',
            'menus'   => $menus,
            'parents' => $parents,
            'roles'   => $availableRoles
        ];
        return view('admin/settings/menu/index', $data);
    }

    public function simpan()
    {
        $id = $this->request->getPost('id');
        $roles = $this->request->getPost('roles') ?? [];

        // Handle Parent ID (Jika null set 0)
        $parentId = $this->request->getPost('parent_id');
        $parentId = (empty($parentId)) ? 0 : $parentId;

        $dataMenu = [
            'parent_id' => $parentId,
            'title'     => $this->request->getPost('title'),
            'url'       => $this->request->getPost('url'),
            'icon'      => $this->request->getPost('icon'),
            'type'      => $this->request->getPost('type'),
            'urutan'    => $this->request->getPost('urutan'),
            'is_active' => $this->request->getPost('is_active'),
        ];

        // Validasi Sederhana
        if (empty($dataMenu['title'])) {
            return redirect()->back()->with('error', 'Label Menu tidak boleh kosong!');
        }

        $db = \Config\Database::connect();
        $db->transStart(); // Mulai Transaksi

        if ($id) {
            // Update
            $this->menuModel->update($id, $dataMenu);
            $this->menuModel->updateAccess($id, $roles);
            $msg = "Menu berhasil diperbarui.";
        } else {
            // Insert Baru
            $this->menuModel->insert($dataMenu);
            $newID = $this->menuModel->getInsertID();
            $this->menuModel->updateAccess($newID, $roles);
            $msg = "Menu baru berhasil ditambahkan.";
        }

        $db->transComplete(); // Selesai Transaksi

        if ($db->transStatus() === FALSE) {
            return redirect()->back()->with('error', 'Gagal menyimpan ke database.');
        }

        return redirect()->to('admin/settings/menu')->with('success', $msg);
    }

    public function hapus($id)
    {
        $db = \Config\Database::connect();
        $db->transStart();

        // Hapus akses dulu
        $db->table('user_access_menu')->where('menu_id', $id)->delete();
        // Hapus menu
        $this->menuModel->delete($id);

        $db->transComplete();

        return redirect()->to('admin/settings/menu')->with('success', 'Menu berhasil dihapus.');
    }
}
