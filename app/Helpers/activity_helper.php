<?php

function save_log($action, $keterangan)
{
    $db = \Config\Database::connect();
    $session = session();
    $request = \Config\Services::request();

    $id_user = $session->get('id_user');

    if (!$id_user) return; // Jangan catat jika user tidak teridentifikasi

    $data = [
        'id_user'    => $id_user,
        'action'     => $action,
        'keterangan' => $keterangan,
        'ip_address' => $request->getIPAddress(),
        'platform'   => $request->getUserAgent()->getBrowser() . ' on ' . $request->getUserAgent()->getPlatform(),
        'created_at' => date('Y-m-d H:i:s')
    ];

    $db->table('log_activity')->insert($data);

    // Update Last Active di tabel users
    $db->table('users')->where('id_user', $id_user)->update([
        'last_active' => date('Y-m-d H:i:s')
    ]);
}
