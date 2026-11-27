<?php

namespace App\Controllers;

use App\Exceptions\InventoryException;
use App\Models\ProductModel;
use App\Services\InventoryService;
use Config\Database;
use Throwable;

class SalesController extends BaseController
{
    public function index()
    {
        $db = Database::connect();
        $builder = $db->table('sales s')->select('s.*, p.code, p.name AS product_name, u.name AS user_name')->join('products p', 'p.id = s.product_id')->join('users u', 'u.id = s.created_by');
        $from = (string) $this->request->getGet('from');
        $to = (string) $this->request->getGet('to');
        if ($from !== '') {
            $builder->where('s.sold_at >=', $from);
        }
        if ($to !== '') {
            $builder->where('s.sold_at <=', $to);
        }
        $sales = $builder->orderBy('s.sold_at', 'DESC')->orderBy('s.id', 'DESC')->limit(300)->get()->getResultArray();
        return $this->renderPage('Pencatatan penjualan', 'sales/index', ['sales' => $sales, 'filters' => compact('from', 'to')]);
    }

    public function new()
    {
        return $this->renderPage('Catat penjualan', 'sales/form', [
            'products' => (new ProductModel())->where('is_active', 1)->orderBy('name')->findAll(),
            'today' => date('Y-m-d'),
        ]);
    }

    public function create()
    {
        if (! $this->validate([
            'product_id' => 'required|is_natural_no_zero',
            'quantity' => 'required|is_natural_no_zero',
            'sold_at' => 'required|valid_date[Y-m-d]',
            'note' => 'permit_empty|max_length[1000]',
        ])) {
            return redirect()->back()->withInput()->with('errors', validation_errors_id());
        }
        if ((string) $this->request->getPost('sold_at') > date('Y-m-d')) {
            return redirect()->back()->withInput()->with('error', 'Tanggal penjualan tidak boleh melewati hari ini.');
        }
        try {
            (new InventoryService())->createSale(
                (int) $this->request->getPost('product_id'),
                (int) $this->request->getPost('quantity'),
                (string) $this->request->getPost('sold_at'),
                trim((string) $this->request->getPost('note')) ?: null,
                (int) session()->get('user_id')
            );
            return redirect()->to(site_url('app/sales'))->with('success', 'Penjualan tersimpan dan stok barang telah diperbarui.');
        } catch (InventoryException $exception) {
            return redirect()->back()->withInput()->with('error', $exception->getMessage());
        } catch (Throwable $exception) {
            log_message('error', 'Gagal mencatat penjualan: {error}', ['error' => $exception->getMessage()]);
            return redirect()->back()->withInput()->with('error', 'Penjualan belum tersimpan. Periksa data dan coba lagi.');
        }
    }
}
