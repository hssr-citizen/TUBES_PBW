<?php

namespace App\Controllers;

use App\Models\CategoryModel;
use App\Models\ProductModel;
use Config\Database;

class ProductsController extends BaseController
{
    public function index()
    {
        $db = Database::connect();
        $builder = $db->table('products')->select('products.*, categories.name AS category_name')
            ->select('(SELECT COUNT(*) FROM stock_movements sm WHERE sm.product_id = products.id) AS movement_count', false)
            ->select('(SELECT COUNT(*) FROM loans l WHERE l.product_id = products.id) AS loan_count', false)
            ->select('(SELECT COUNT(*) FROM adjustment_requests a WHERE a.product_id = products.id) AS adjustment_count', false)
            ->join('categories', 'categories.id = products.category_id');
        $query = trim((string) $this->request->getGet('q'));
        $category = $this->request->getGet('category');
        $status = $this->request->getGet('status');
        if ($query !== '') {
            $builder->groupStart()->like('products.code', $query)->orLike('products.name', $query)->orLike('products.brand', $query)->groupEnd();
        }
        if ($category !== null && ctype_digit((string) $category)) {
            $builder->where('products.category_id', (int) $category);
        }
        if ($status === 'active' || $status === 'inactive') {
            $builder->where('products.is_active', $status === 'active' ? 1 : 0);
        }
        $products = $builder->orderBy('products.name')->get()->getResultArray();
        $imageCatalogPath = ROOTPATH . 'public/assets/data/drive-product-images.json';
        $imageCatalog = json_decode(file_get_contents($imageCatalogPath) ?: '[]', true);
        $driveImages = [];
        foreach (is_array($imageCatalog) ? $imageCatalog : [] as $image) {
            if (! isset($image['name'], $image['file'])) {
                continue;
            }
            $driveImages[strtolower(trim((string) $image['name']))] = [
                'url' => base_url('assets/images/products/' . rawurlencode((string) $image['file'])),
                'match' => (string) ($image['match'] ?? 'exact'),
                'sourceName' => (string) ($image['sourceName'] ?? $image['name']),
            ];
        }
        return $this->renderPage('Daftar barang', 'products/index', [
            'products' => $products,
            'driveImages' => $driveImages,
            'categories' => (new CategoryModel())->orderBy('name')->findAll(),
            'filters' => ['q' => $query, 'category' => $category, 'status' => $status],
            'canManage' => in_array(session()->get('role'), ['manager', 'owner'], true),
        ]);
    }

    public function new()
    {
        return $this->renderPage('Tambah barang', 'products/form', ['product' => null, 'categories' => (new CategoryModel())->where('is_active', 1)->orderBy('name')->findAll()]);
    }

    public function create()
    {
        return $this->saveProduct(null);
    }

    public function edit(int $id)
    {
        $product = (new ProductModel())->find($id);
        if (! $product) {
            return redirect()->to(site_url('app/products'))->with('error', 'Barang tidak ditemukan.');
        }
        return $this->renderPage('Ubah barang', 'products/form', ['product' => $product, 'categories' => (new CategoryModel())->orderBy('name')->findAll()]);
    }

    public function update(int $id)
    {
        return $this->saveProduct($id);
    }

    private function saveProduct(?int $id)
    {
        $model = new ProductModel();
        $existing = $id ? $model->find($id) : null;
        if ($id && ! $existing) {
            return redirect()->to(site_url('app/products'))->with('error', 'Barang tidak ditemukan.');
        }
        $rules = [
            'code' => 'required|max_length[40]',
            'name' => 'required|max_length[150]',
            'category_id' => 'required|is_natural_no_zero',
            'brand' => 'permit_empty|max_length[80]',
            'shoe_type' => 'permit_empty|max_length[80]',
            'size' => 'required|max_length[20]',
            'unit' => 'required|max_length[30]',
            'minimum_stock' => 'required|is_natural',
            'description' => 'permit_empty|max_length[3000]',
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', validation_errors_id());
        }
        $code = strtoupper(trim((string) $this->request->getPost('code')));
        $duplicate = $model->where('code', $code);
        if ($id) {
            $duplicate->where('id !=', $id);
        }
        if ($duplicate->first()) {
            return redirect()->back()->withInput()->with('error', 'Kode barang sudah digunakan.');
        }
        $categoryModel = new CategoryModel();
        $category = $categoryModel->find((int) $this->request->getPost('category_id'));
        $categoryIsAllowed = $category && ((int) $category['is_active'] === 1 || ($existing && (int) $existing['category_id'] === (int) $category['id']));
        if (! $categoryIsAllowed) {
            return redirect()->back()->withInput()->with('error', 'Pilih kategori yang masih aktif.');
        }
        $payload = [
            'code' => $code,
            'name' => trim((string) $this->request->getPost('name')),
            'category_id' => (int) $this->request->getPost('category_id'),
            'brand' => trim((string) $this->request->getPost('brand')) ?: null,
            'shoe_type' => trim((string) $this->request->getPost('shoe_type')) ?: null,
            'size' => trim((string) $this->request->getPost('size')),
            'unit' => trim((string) $this->request->getPost('unit')),
            'minimum_stock' => (int) $this->request->getPost('minimum_stock'),
            'description' => trim((string) $this->request->getPost('description')) ?: null,
        ];
        if ($id) {
            $model->update($id, $payload);
        } else {
            $payload['is_active'] = 1;
            $model->insert($payload);
        }
        return redirect()->to(site_url('app/products'))->with('success', $id ? 'Perubahan barang berhasil disimpan.' : 'Barang berhasil ditambahkan.');
    }

    public function toggleStatus(int $id)
    {
        $model = new ProductModel();
        $product = $model->find($id);
        if (! $product) {
            return redirect()->to(site_url('app/products'))->with('error', 'Barang tidak ditemukan.');
        }
        $model->update($id, ['is_active' => (int) ! (bool) $product['is_active']]);
        return redirect()->to(site_url('app/products'))->with('success', 'Status barang berhasil diperbarui.');
    }

    public function delete(int $id)
    {
        $model = new ProductModel();
        $product = $model->find($id);
        if (! $product) {
            return redirect()->to(site_url('app/products'))->with('error', 'Barang tidak ditemukan.');
        }
        $db = Database::connect();
        $hasHistory = $db->table('stock_movements')->where('product_id', $id)->countAllResults()
            + $db->table('loans')->where('product_id', $id)->countAllResults()
            + $db->table('adjustment_requests')->where('product_id', $id)->countAllResults()
            + $db->table('stock_change_requests')->where('product_id', $id)->countAllResults();
        if ($hasHistory > 0 || (int) $product['stock'] > 0) {
            return redirect()->to(site_url('app/products'))->with('error', 'Barang ini sudah memiliki stok atau riwayat. Nonaktifkan barangnya supaya data tetap utuh.');
        }
        $model->delete($id);
        return redirect()->to(site_url('app/products'))->with('success', 'Barang yang belum digunakan berhasil dihapus.');
    }
}
