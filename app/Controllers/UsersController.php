<?php

namespace App\Controllers;

use App\Models\UserModel;
use CodeIgniter\Shield\Models\UserModel as ShieldUserModel;
use Throwable;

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
        if (! $this->validate(['name' => 'required|max_length[120]', 'email' => 'required|valid_email|max_length[190]', 'role' => 'required|in_list[staff,manager,owner]', 'password' => 'required|min_length[12]|max_length[256]'])) {
            return redirect()->back()->withInput()->with('errors', validation_errors_id());
        }
        $model = new UserModel();
        $email = strtolower(trim((string) $this->request->getPost('email')));
        if ($model->where('email', $email)->first()) {
            return redirect()->back()->withInput()->with('error', 'Email sudah digunakan.');
        }

        $db = db_connect();
        $shieldModel = new ShieldUserModel();
        $password = (string) $this->request->getPost('password');
        $role = (string) $this->request->getPost('role');
        $db->transBegin();

        try {
            $shieldUser = $shieldModel->createNewUser([
                'active'   => true,
                'email'    => $email,
                'password' => $password,
            ]);
            $shieldId = (int) $shieldModel->insert($shieldUser);
            if ($shieldId < 1) {
                throw new \RuntimeException('Shield did not create an authentication account.');
            }

            $shieldUser = $shieldModel->findById($shieldId);
            if (! $shieldUser) {
                throw new \RuntimeException('The new Shield account could not be reloaded.');
            }
            $shieldUser->syncGroups($role);

            $db->table('users')->insert([
                'id'           => $shieldId,
                'name'         => trim((string) $this->request->getPost('name')),
                'email'        => $email,
                'password_hash'=> service('passwords')->hash($password),
                'role'         => $role,
                'is_active'    => 1,
                'created_at'   => date('Y-m-d H:i:s'),
                'updated_at'   => date('Y-m-d H:i:s'),
            ]);

            if (! $db->transStatus()) {
                throw new \RuntimeException('The database rejected the new business account.');
            }
            $db->transCommit();
        } catch (Throwable $e) {
            $db->transRollback();
            log_message('error', 'User and Shield account creation failed: {message}', ['message' => $e->getMessage()]);
            return redirect()->back()->withInput()->with('error', 'Akun tidak berhasil dibuat. Silakan coba lagi.');
        }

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
        $role = (string) $this->request->getPost('role');
        $db = db_connect();
        $shieldModel = new ShieldUserModel();
        $shieldUser = $shieldModel->findById($id);
        if (! $shieldUser) {
            return redirect()->to(site_url('app/users'))->with('error', 'Data autentikasi pengguna tidak ditemukan.');
        }

        $db->transBegin();
        try {
            $shieldUser->syncGroups($role);
            $db->table('users')->where('id', $id)->update(['role' => $role, 'updated_at' => date('Y-m-d H:i:s')]);
            if (! $db->transStatus()) {
                throw new \RuntimeException('The database rejected the role update.');
            }
            $db->transCommit();
        } catch (Throwable $e) {
            $db->transRollback();
            log_message('error', 'User role synchronization failed: {message}', ['message' => $e->getMessage()]);
            return redirect()->to(site_url('app/users'))->with('error', 'Role pengguna tidak berhasil diperbarui.');
        }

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
        $isActive = (int) ! (bool) $user['is_active'];
        $db = db_connect();
        $db->transBegin();
        $db->table('users')->where('id', $id)->update(['is_active' => $isActive, 'updated_at' => date('Y-m-d H:i:s')]);
        $db->table('shield_users')->where('id', $id)->update(['active' => $isActive, 'updated_at' => date('Y-m-d H:i:s')]);
        if (! $db->transStatus()) {
            $db->transRollback();
            return redirect()->to(site_url('app/users'))->with('error', 'Status pengguna tidak berhasil diperbarui.');
        }
        $db->transCommit();
        return redirect()->to(site_url('app/users'))->with('success', 'Status pengguna berhasil diperbarui.');
    }
}
