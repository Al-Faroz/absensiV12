<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;

class Log extends BaseController
{
    public function index()
    {
        return view('admin/log/index', ['title' => 'Log Aktivitas Sistem']);
    }

    // --- API untuk Server-side DataTables ---
    public function fetch()
    {
        $db = \Config\Database::connect();
        $request = \Config\Services::request();

        // Parameter dari DataTables
        $draw   = $request->getPost('draw');
        $start  = $request->getPost('start');
        $length = $request->getPost('length');
        $search = $request->getPost('search')['value'];

        // Query Utama
        $builder = $db->table('log_activity l')
            ->select('l.*, u.username, u.role')
            ->join('users u', 'u.id_user = l.id_user');

        // Total data tanpa filter
        $totalData = $db->table('log_activity')->countAllResults();

        // Filtering jika ada pencarian
        if (!empty($search)) {
            $builder->groupStart()
                ->like('u.username', $search)
                ->orLike('l.action', $search)
                ->orLike('l.keterangan', $search)
                ->groupEnd();
        }

        $totalFiltered = $builder->countAllResults(false);

        // Sorting & Paging
        $logs = $builder->orderBy('l.created_at', 'DESC')
            ->limit($length, $start)
            ->get()->getResultArray();

        // Format data untuk DataTables
        $data = [];
        foreach ($logs as $l) {
            $badge = match ($l['action']) {
                'LOGIN'  => 'success',
                'LOGOUT' => 'warning',
                'ABSEN'  => 'primary',
                'UPDATE' => 'danger',
                default  => 'secondary'
            };

            $data[] = [
                date('d/m/Y H:i', strtotime($l['created_at'])),
                "<strong>{$l['username']}</strong>",
                "<span class='badge badge-info'>" . strtoupper($l['role']) . "</span>",
                "<span class='badge badge-$badge'>{$l['action']}</span>",
                $l['keterangan'],
                "<small>{$l['ip_address']} <br> {$l['platform']}</small>"
            ];
        }

        return $this->response->setJSON([
            "draw"            => intval($draw),
            "recordsTotal"    => intval($totalData),
            "recordsFiltered" => intval($totalFiltered),
            "data"            => $data
        ]);
    }
}
