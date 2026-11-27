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
        $userId = (int) session()->get('user_id');
        if ($userId > 0) {
            $user = (new UserModel())->find($userId);
            if ($user && (int) $user['is_active'] === 1) {
                session()->set([
                    'user_name' => $user['name'],
                    'user_email' => $user['email'],
                    'role' => $user['role'],
                ]);
                return null;
            }
            session()->destroy();
            return redirect()->to(site_url('login'))->with('error', 'Akun ini sudah tidak aktif. Silakan hubungi Owner.');
        }

        return redirect()->to(site_url('login'))->with('error', 'Silakan masuk untuk melanjutkan.');
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
    }
}
