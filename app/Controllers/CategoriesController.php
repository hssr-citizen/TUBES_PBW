<?php

namespace App\Controllers;

use App\Models\CategoryModel;
use Config\Database;

class CategoriesController extends BaseController
{
    public function index()
    {
        $model = new CategoryModel();
        $categories = $model->orderBy('name')->findAll();
        $db = Database::connect();
        foreach ($categories as &$category) {
            $category['product_count'] = $db->table('products')->where('category_id', $category['id'])->countAllResults();
        }
        return $this->renderPage('Kategori barang', 'categories/index', [
            'categories' => $categories,
            'canManage' => in_array(session()->get('role'), ['manager', 'owner'], true),
        ]);
    }

    public function new()
    {
        return $this->renderPage('Tambah kategori', 'categories/form', ['category' => null]);
    }

    public function create()
    {
        $rules = ['name' => 'required|max_length[100]', 'description' => 'permit_empty|max_length[3000]'];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', validation_errors_id());
        }
        $name = trim((string) $this->request->getPost('name'));
        if ((new CategoryModel())->where('name', $name)->first()) {
            return redirect()->back()->withInput()->with('error', 'Nama kategori sudah digunakan. Pilih nama lain.');
        }
        (new CategoryModel())->insert(['name' => $name, 'description' => trim((string) $this->request->getPost('description')), 'is_active' => 1]);
        return redirect()->to(site_url('app/categories'))->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function edit(int $id)
    {
        $category = (new CategoryModel())->find($id);
        if (! $category) {
            return redirect()->to(site_url('app/categories'))->with('error', 'Kategori tidak ditemukan.');
        }
        return $this->renderPage('Ubah kategori', 'categories/form', ['category' => $category]);
    }

    public function update(int $id)
    {
        $model = new CategoryModel();
        $category = $model->find($id);
        if (! $category) {
            return redirect()->to(site_url('app/categories'))->with('error', 'Kategori tidak ditemukan.');
        }
        if (! $this->validate(['name' => 'required|max_length[100]', 'description' => 'permit_empty|max_length[3000]'])) {
            return redirect()->back()->withInput()->with('errors', validation_errors_id());
        }
        $name = trim((string) $this->request->getPost('name'));
        if ($model->where('name', $name)->where('id !=', $id)->first()) {
            return redirect()->back()->withInput()->with('error', 'Nama kategori sudah digunakan. Pilih nama lain.');
        }
        $model->update($id, ['name' => $name, 'description' => trim((string) $this->request->getPost('description'))]);
        return redirect()->to(site_url('app/categories'))->with('success', 'Perubahan kategori berhasil disimpan.');
    }

    public function toggleStatus(int $id)
    {
        $model = new CategoryModel();
        $category = $model->find($id);
        if (! $category) {
            return redirect()->to(site_url('app/categories'))->with('error', 'Kategori tidak ditemukan.');
        }
        $model->update($id, ['is_active' => (int) ! (bool) $category['is_active']]);
        return redirect()->to(site_url('app/categories'))->with('success', 'Status kategori berhasil diperbarui.');
    }

    public function delete(int $id)
    {
        $model = new CategoryModel();
        $category = $model->find($id);
        if (! $category) {
            return redirect()->to(site_url('app/categories'))->with('error', 'Kategori tidak ditemukan.');
        }
        $used = Database::connect()->table('products')->where('category_id', $id)->countAllResults();
        if ($used > 0) {
            return redirect()->to(site_url('app/categories'))->with('error', 'Kategori ini masih dipakai barang. Nonaktifkan kategorinya supaya riwayat tetap utuh.');
        }
        $model->delete($id);
        return redirect()->to(site_url('app/categories'))->with('success', 'Kategori yang belum digunakan berhasil dihapus.');
    }
}
