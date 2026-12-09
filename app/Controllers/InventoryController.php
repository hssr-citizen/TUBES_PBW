<?php

namespace App\Controllers;

use App\Exceptions\InventoryException;
use App\Models\ProductModel;
use App\Services\InventoryService;
use Config\Database;
use Throwable;

class InventoryController extends BaseController
{
    public function index()
    {
        $db = Database::connect();
        $builder = $db->table('stock_movements m')->select('m.*, p.code, p.name AS product_name, u.name AS user_name')->join('products p', 'p.id = m.product_id')->join('users u', 'u.id = m.created_by');
        $productId = $this->request->getGet('product');
        $userId = $this->request->getGet('user');
        $type = (string) $this->request->getGet('type');
        $from = (string) $this->request->getGet('from');
        $to = (string) $this->request->getGet('to');
        if (ctype_digit((string) $productId)) {
            $builder->where('m.product_id', (int) $productId);
        }
        if (ctype_digit((string) $userId)) {
            $builder->where('m.created_by', (int) $userId);
        }
        if (in_array($type, ['inbound', 'outbound', 'loan', 'return', 'transfer', 'adjustment'], true)) {
            $builder->where('m.type', $type);
        }
        if ($from !== '') {
            $builder->where('m.created_at >=', $from . ' 00:00:00');
        }
        if ($to !== '') {
            $builder->where('m.created_at <=', $to . ' 23:59:59');
        }
        return $this->renderPage('Riwayat pergerakan stok', 'stock/index', [
            'movements' => $builder->orderBy('m.created_at', 'DESC')->limit(250)->get()->getResultArray(),
            'products' => (new ProductModel())->orderBy('name')->findAll(),
            'users' => $db->table('users')->select('id, name')->orderBy('name')->get()->getResultArray(),
            'filters' => compact('productId', 'userId', 'type', 'from', 'to'),
            'canManage' => in_array(session()->get('role'), ['manager', 'owner'], true),
        ]);
    }

    public function new()
    {
        return $this->renderPage('Catat perubahan stok', 'stock/form', [
            'products' => (new ProductModel())->where('is_active', 1)->orderBy('name')->findAll(),
            'canManage' => in_array(session()->get('role'), ['manager', 'owner'], true),
        ]);
    }

    public function inbound()
    {
        if (! $this->validate(['product_id' => 'required|is_natural_no_zero', 'quantity' => 'required|is_natural_no_zero', 'source' => 'permit_empty|max_length[100]', 'note' => 'permit_empty|max_length[1000]'])) {
            return redirect()->back()->withInput()->with('errors', validation_errors_id());
        }
        return $this->applyMovement('inbound', (int) $this->request->getPost('quantity'));
    }

    public function outbound()
    {
        if (! $this->validate(['product_id' => 'required|is_natural_no_zero', 'quantity' => 'required|is_natural_no_zero', 'destination' => 'permit_empty|max_length[100]', 'note' => 'permit_empty|max_length[1000]'])) {
            return redirect()->back()->withInput()->with('errors', validation_errors_id());
        }
        return $this->applyMovement('outbound', -(int) $this->request->getPost('quantity'));
    }

    public function transfer()
    {
        if (! $this->validate(['product_id' => 'required|is_natural_no_zero', 'quantity' => 'required|is_natural_no_zero', 'source' => 'required|max_length[100]', 'destination' => 'required|max_length[100]', 'note' => 'permit_empty|max_length[1000]'])) {
            return redirect()->back()->withInput()->with('errors', validation_errors_id());
        }
        if (trim((string) $this->request->getPost('source')) === trim((string) $this->request->getPost('destination'))) {
            return redirect()->back()->withInput()->with('error', 'Lokasi asal dan tujuan harus berbeda.');
        }
        return $this->applyMovement('transfer', 0);
    }

    private function applyMovement(string $type, int $delta)
    {
        $quantity = (int) $this->request->getPost('quantity');
        try {
            $inventory = new InventoryService();
            if (session()->get('role') === 'staff') {
                $inventory->requestStockChange(
                    $type,
                    (int) $this->request->getPost('product_id'),
                    $quantity,
                    (int) session()->get('user_id'),
                    trim((string) $this->request->getPost('source')) ?: null,
                    trim((string) $this->request->getPost('destination')) ?: null,
                    null,
                    null,
                    null,
                    trim((string) $this->request->getPost('note')) ?: null
                );
                return redirect()->to(site_url('app/adjustments'))->with('success', 'Pengajuan tersimpan dan menunggu persetujuan Manager atau Owner. Stok belum berubah.');
            }

            $inventory->recordMovement(
                (int) $this->request->getPost('product_id'),
                $type,
                $quantity,
                $delta,
                (int) session()->get('user_id'),
                trim((string) $this->request->getPost('note')) ?: null,
                trim((string) $this->request->getPost('source')) ?: null,
                trim((string) $this->request->getPost('destination')) ?: null
            );
            return redirect()->to(site_url('app/stock'))->with('success', 'Perubahan stok berhasil dicatat.');
        } catch (InventoryException $exception) {
            return redirect()->back()->withInput()->with('error', $exception->getMessage());
        } catch (Throwable $exception) {
            log_message('error', 'Gagal mencatat perubahan stok: {error}', ['error' => $exception->getMessage()]);
            return redirect()->back()->withInput()->with('error', 'Perubahan stok belum tersimpan. Periksa data dan coba lagi.');
        }
    }
}
