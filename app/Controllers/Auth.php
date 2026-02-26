<?php

namespace App\Controllers;

use App\Models\UserModel;
use App\Models\GuruModel;
use App\Models\SiswaModel;

class Auth extends BaseController
{
    public function index()
    {
        if (session()->get('isLoggedIn')) {
            return redirect()->to('dashboard');
        }
        return view('auth/login');
    }

    public function loginAction()
    {
        $db = \Config\Database::connect();
        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');

        // Cari user di tabel 'users'
        $user = $db->table('users')->where('username', $username)->get()->getRowArray();

        if ($user) {
            if ($user['is_active'] == 0) {
                return redirect()->back()->with('error', 'Akun dinonaktifkan.');
            }

            if (password_verify($password, $user['password'])) {

                $nama_tampil = '';
                $id_mapel = null;
                $role_lower = strtolower($user['role']);

                // --- 🛡️ LOGIKA PENGAMBILAN DATA (SANGAT TELITI) ---

                if (in_array($role_lower, ['admin', 'operator'])) {
                    // Ambil 'nama_user' dari tabel 'users'
                    $nama_tampil = !empty($user['nama_user']) ? $user['nama_user'] : $user['username'];
                } elseif (in_array($role_lower, ['guru', 'wali', 'wali kelas'])) {
                    // Ambil 'nama_guru' dari tabel 'guru'
                    if (!empty($user['id_guru'])) {
                        $guru = $db->table('guru')->where('id_guru', $user['id_guru'])->get()->getRowArray();
                        if ($guru) {
                            $nama_tampil = $guru['nama_guru'];
                            $id_mapel = $guru['id_mapel'];
                        }
                    }
                } elseif ($role_lower == 'siswa') {
                    // Ambil 'nama_lengkap' dari tabel 'siswa'
                    if (!empty($user['id_siswa'])) {
                        $siswa = $db->table('siswa')->where('id_siswa', $user['id_siswa'])->get()->getRowArray();
                        if ($siswa) {
                            $nama_tampil = $siswa['nama_lengkap'];
                        }
                    }
                }

                // Jika semua gagal, paksa pakai Username
                if (empty($nama_tampil)) {
                    $nama_tampil = $user['username'];
                }

                // --- 💾 SET SESSION ---
                session()->set([
                    'id_user'      => $user['id_user'],
                    'username'     => $user['username'],
                    'role'         => $user['role'],
                    'nama_lengkap' => $nama_tampil, // Key ini yang dipanggil di Sidebar
                    'id_guru'      => $user['id_guru'],
                    'id_siswa'     => $user['id_siswa'],
                    'id_mapel'     => $id_mapel,
                    'isLoggedIn'   => true
                ]);

                save_log('LOGIN', "User {$nama_tampil} Login.");

                return redirect()->to('dashboard');
            } else {
                return redirect()->back()->with('error', 'Kata Sandi salah!');
            }
        } else {
            return redirect()->back()->with('error', 'Username tidak ditemukan!');
        }
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('login');
    }
}
