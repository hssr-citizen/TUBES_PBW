<?php

namespace App\Controllers;

use App\Models\UserModel;

class UsersController extends BaseController
{
    public function index()
    {
        $users = (new UserModel())->select('id, name, email, role, is_active, last_login, created_at')->orderBy('name')->findAll();
        return $this->renderPage('Pengguna dan akses', 'users/index', ['users' => $users]);
    }

    public function new()
    {
        return $this->renderPage('Tambah pengguna', 'users/form');
    }

    public function create()
    {
        if (! $this->validate(['name' => 'required|max_length[120]', 'email' => 'required|valid_email|max_length[190]', 'role' => 'required|in_list[staff,manager,owner]', 'password' => 'required|min_length[8]|max_length[100]'])) {
            return redirect()->back()->withInput()->with('errors', validation_errors_id());
        }
        $model = new UserModel();
        $email = strtolower(trim((string) $this->request->getPost('email')));
        if ($model->where('email', $email)->first()) {
            return redirect()->back()->withInput()->with('error', 'Email sudah digunakan.');
        }
        $model->insert([
            'name' => trim((string) $this->request->getPost('name')),
            'email' => $email,
            'password_hash' => password_hash((string) $this->request->getPost('password'), PASSWORD_DEFAULT),
            'role' => (string) $this->request->getPost('role'),
            'is_active' => 1,
        ]);
        return redirect()->to(site_url('app/users'))->with('success', 'Pengguna baru berhasil ditambahkan.');
    }

    public function changeRole(int $id)
    {
        if ($id === (int) session()->get('user_id')) {
            return redirect()->to(site_url('app/users'))->with('error', 'Role akun yang sedang digunakan tidak dapat diubah.');
        }
        if (! $this->validate(['role' => 'required|in_list[staff,manager,owner]'])) {
            return redirect()->to(site_url('app/users'))->with('error', 'Role yang dipilih tidak valid.');
        }
        $model = new UserModel();
        if (! $model->find($id)) {
            return redirect()->to(site_url('app/users'))->with('error', 'Pengguna tidak ditemukan.');
        }
        $model->update($id, ['role' => (string) $this->request->getPost('role')]);
        return redirect()->to(site_url('app/users'))->with('success', 'Role pengguna berhasil diperbarui.');
    }

    public function toggleStatus(int $id)
    {
        if ($id === (int) session()->get('user_id')) {
            return redirect()->to(site_url('app/users'))->with('error', 'Akun yang sedang digunakan tidak dapat dinonaktifkan.');
        }
        $model = new UserModel();
        $user = $model->find($id);
        if (! $user) {
            return redirect()->to(site_url('app/users'))->with('error', 'Pengguna tidak ditemukan.');
        }
        $model->update($id, ['is_active' => (int) ! (bool) $user['is_active']]);
        return redirect()->to(site_url('app/users'))->with('success', 'Status pengguna berhasil diperbarui.');
    }
}
