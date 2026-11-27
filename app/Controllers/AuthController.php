<?php

namespace App\Controllers;

use App\Models\UserModel;

class AuthController extends BaseController
{
    public function index()
    {
        if (session()->get('user_id')) {
            return redirect()->to(site_url('app'));
        }

        helper('inventory');
        return view('auth/login');
    }

    public function login()
    {
        $rules = ['email' => 'required|valid_email', 'password' => 'required'];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', validation_errors_id());
        }

        $user = (new UserModel())->where('email', trim((string) $this->request->getPost('email')))->first();
        if (! $user || ! (int) $user['is_active'] || ! password_verify((string) $this->request->getPost('password'), $user['password_hash'])) {
            return redirect()->back()->withInput()->with('error', 'Email atau kata sandi belum sesuai.');
        }

        session()->regenerate(true);
        session()->set([
            'user_id' => (int) $user['id'],
            'user_name' => $user['name'],
            'user_email' => $user['email'],
            'role' => $user['role'],
        ]);
        (new UserModel())->update((int) $user['id'], ['last_login' => date('Y-m-d H:i:s')]);

        return redirect()->to(site_url('app'))->with('success', 'Selamat datang, ' . $user['name'] . '.');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to(site_url('login'))->with('success', 'Anda telah keluar dari aplikasi.');
    }
}
