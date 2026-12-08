<?php

namespace App\Filters;

use App\Models\UserModel;
use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class AuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $shieldUser = auth('session')->user();
        if (! $shieldUser) {
            session()->remove(['user_id', 'user_name', 'user_email', 'role']);
            return redirect()->to(site_url('login'))->with('error', 'Silakan masuk untuk melanjutkan.');
        }

        $user = (new UserModel())->find((int) $shieldUser->id);
        if (! $user || (int) $user['is_active'] !== 1 || ! (bool) $shieldUser->active) {
            auth('session')->logout();
            return redirect()->to(site_url('login'))->with('error', 'Akun ini sudah tidak aktif. Silakan hubungi Owner.');
        }

        session()->set([
            'user_id'    => (int) $user['id'],
            'user_name'  => $user['name'],
            'user_email' => $user['email'],
            'role'       => $user['role'],
        ]);

        return null;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
    }
}
