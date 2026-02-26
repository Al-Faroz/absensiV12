<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class RoleFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to(base_url('login'));
        }

        $role = session()->get('role');
        if ($arguments && !in_array($role, $arguments)) {
            return redirect()->to(base_url('dashboard'))->with('error', 'Akses Ditolak');
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null) {}
}
