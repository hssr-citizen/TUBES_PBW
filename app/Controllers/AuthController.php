<?php

namespace App\Controllers;

use App\Models\UserModel;

class AuthController extends BaseController
{
    public function index()
    {
        if (auth('session')->loggedIn()) {
            return redirect()->to(site_url('app'));
        }

        helper('inventory');
        return view('auth/login');
    }

    public function login()
    {
        $email = strtolower(trim((string) $this->request->getPost('email')));
        $ipKey = hash('sha256', (string) $this->request->getIPAddress());
        $accountKey = hash('sha256', $ipKey . ':' . $email);
        $throttler = service('throttler');
        if (! $throttler->check('login-ip-' . $ipKey, 30, 60) || ! $throttler->check('login-account-' . $accountKey, 8, 60)) {
            return redirect()->back()->with('error', 'Terlalu banyak percobaan masuk. Coba lagi dalam satu menit.');
        }

        $rules = ['email' => 'required|valid_email|max_length[190]', 'password' => 'required|max_length[256]'];
        if (! $this->validate($rules)) {
            return redirect()->back()->with('errors', validation_errors_id());
        }

        $model = new UserModel();
        $businessUser = $model->where('email', $email)->first();
        $result = auth('session')->attempt([
            'email'    => $email,
            'password' => (string) $this->request->getPost('password'),
        ]);
        if (! $result->isOK()) {
            return redirect()->back()->with('error', 'Email atau kata sandi belum sesuai.');
        }

        $shieldUser = auth('session')->user();
        if (! $businessUser || ! (int) $businessUser['is_active'] || ! $shieldUser
            || (int) $shieldUser->id !== (int) $businessUser['id'] || ! (bool) $shieldUser->active) {
            auth('session')->logout();
            return redirect()->back()->with('error', 'Email atau kata sandi belum sesuai.');
        }

        session()->set([
            'user_id'    => (int) $businessUser['id'],
            'user_name'  => $businessUser['name'],
            'user_email' => $businessUser['email'],
            'role'       => $businessUser['role'],
        ]);

        $updates = ['last_login' => date('Y-m-d H:i:s')];
        $identity = $shieldUser->getEmailIdentity();
        if ($identity && is_string($identity->secret2) && $identity->secret2 !== '') {
            $updates['password_hash'] = $identity->secret2;
        }
        $model->update((int) $businessUser['id'], $updates);

        return redirect()->to(site_url('app'))->with('success', 'Selamat datang, ' . $businessUser['name'] . '.');
    }

    public function logout()
    {
        auth('session')->logout();
        return redirect()->to(site_url('login'))->with('success', 'Anda telah keluar dari aplikasi.');
    }
}
