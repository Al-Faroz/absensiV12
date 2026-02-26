<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\UserModel;

class Users extends BaseController
{
    protected $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    public function index()
    {
        // FILTER KERAS: HANYA TAMPILKAN ADMIN & OPERATOR
        // Kita buang Guru & Siswa dari view ini agar tidak bikin bingung
        $data['users'] = $this->userModel
            ->whereIn('role', ['admin', 'operator'])
            ->orderBy('role', 'ASC')
            ->findAll();

        return view('admin/users/index', $data);
    }

    public function store()
    {
        // Validasi input
        if (!$this->validate([
            'nama_user' => 'required',
            'username'  => 'required|is_unique[users.username]',
            'password'  => 'required|min_length[6]',
            'role'      => 'required'
        ])) {
            return redirect()->back()->with('error', 'Username sudah dipakai atau data kurang lengkap.');
        }

        // Simpan Data
        $this->userModel->insert([
            'nama_user' => $this->request->getPost('nama_user'),
            'username'  => $this->request->getPost('username'),
            'password'  => password_hash($this->request->getPost('password'), PASSWORD_BCRYPT),
            'role'      => $this->request->getPost('role'),
            'is_active' => 1
        ]);

        return redirect()->to('admin/users')->with('success', 'User Operator berhasil ditambahkan.');
    }

    public function update()
    {
        $id = $this->request->getPost('id_user');

        // Proteksi
        if (!$id) return redirect()->back()->with('error', 'ID User error.');

        $dataUpdate = [
            'nama_user' => $this->request->getPost('nama_user'),
            'is_active' => $this->request->getPost('is_active')
        ];

        // Cek Ganti Password
        $pass = $this->request->getPost('password');
        if (!empty($pass)) {
            $dataUpdate['password'] = password_hash($pass, PASSWORD_BCRYPT);
        }

        $this->userModel->update($id, $dataUpdate);
        return redirect()->to('admin/users')->with('success', 'Data User berhasil diupdate.');
    }

    public function delete($id)
    {
        if ($id == 1) return redirect()->back()->with('error', 'Super Admin tidak boleh dihapus!');
        $this->userModel->delete($id);
        return redirect()->to('admin/users')->with('success', 'User dihapus.');
    }
}
