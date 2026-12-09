<?php

namespace App\Controllers;

use App\Exceptions\InventoryException;
use App\Models\ProductModel;
use App\Services\InventoryService;
use Config\Database;
use Throwable;

class LoansController extends BaseController
{
    public function index()
    {
        $db = Database::connect();
        $loans = $db->table('loans l')->select('l.*, p.code, p.name AS product_name, u.name AS user_name')->join('products p', 'p.id = l.product_id')->join('users u', 'u.id = l.created_by')->orderBy('l.status', 'ASC')->orderBy('l.due_at', 'ASC')->get()->getResultArray();
        $pendingReturns = array_fill_keys(array_map(
            static fn (array $request): int => (int) $request['loan_id'],
            $db->table('stock_change_requests')->select('loan_id')->where('type', 'return')->where('status', 'pending')->where('loan_id IS NOT NULL', null, false)->get()->getResultArray()
        ), true);
        return $this->renderPage('Peminjaman barang', 'loans/index', [
            'loans' => $loans,
            'pendingReturns' => $pendingReturns,
            'canManage' => in_array(session()->get('role'), ['manager', 'owner'], true),
        ]);
    }

    public function new()
    {
        return $this->renderPage('Catat peminjaman', 'loans/form', [
            'products' => (new ProductModel())->where('is_active', 1)->orderBy('name')->findAll(),
            'canManage' => in_array(session()->get('role'), ['manager', 'owner'], true),
        ]);
    }

    public function create()
    {
        if (! $this->validate([
            'product_id' => 'required|is_natural_no_zero',
            'borrower' => 'required|max_length[140]',
            'quantity' => 'required|is_natural_no_zero',
            'due_at' => 'required|valid_date[Y-m-d]',
            'note' => 'permit_empty|max_length[1000]',
        ])) {
            return redirect()->back()->withInput()->with('errors', validation_errors_id());
        }
        if ((string) $this->request->getPost('due_at') < date('Y-m-d')) {
            return redirect()->back()->withInput()->with('error', 'Batas pengembalian tidak boleh sebelum hari ini.');
        }
        try {
            $inventory = new InventoryService();
            $productId = (int) $this->request->getPost('product_id');
            $quantity = (int) $this->request->getPost('quantity');
            $borrower = trim((string) $this->request->getPost('borrower'));
            $dueAt = (string) $this->request->getPost('due_at');
            $note = trim((string) $this->request->getPost('note')) ?: null;
            if (session()->get('role') === 'staff') {
                $inventory->requestStockChange('loan', $productId, $quantity, (int) session()->get('user_id'), null, null, $borrower, $dueAt, null, $note);
                return redirect()->to(site_url('app/adjustments'))->with('success', 'Pengajuan peminjaman tersimpan dan menunggu persetujuan Manager atau Owner. Stok belum berubah.');
            }
            $inventory->createLoan($productId, $quantity, $borrower, $dueAt, $note, (int) session()->get('user_id'));
            return redirect()->to(site_url('app/loans'))->with('success', 'Peminjaman tercatat dan stok telah dikurangi.');
        } catch (InventoryException $exception) {
            return redirect()->back()->withInput()->with('error', $exception->getMessage());
        } catch (Throwable $exception) {
            log_message('error', 'Gagal mencatat peminjaman: {error}', ['error' => $exception->getMessage()]);
            return redirect()->back()->withInput()->with('error', 'Peminjaman belum tersimpan. Periksa data dan coba lagi.');
        }
    }

    public function return(int $id)
    {
        if (! $this->validate(['note' => 'permit_empty|max_length[1000]'])) {
            return redirect()->back()->withInput()->with('errors', validation_errors_id());
        }
        try {
            $inventory = new InventoryService();
            $note = trim((string) $this->request->getPost('note')) ?: null;
            if (session()->get('role') === 'staff') {
                $inventory->requestStockChange('return', 0, 0, (int) session()->get('user_id'), null, null, null, null, $id, $note);
                return redirect()->to(site_url('app/loans'))->with('success', 'Pengajuan pengembalian tersimpan dan menunggu persetujuan Manager atau Owner. Stok belum berubah.');
            }
            $inventory->returnLoan($id, (int) session()->get('user_id'), $note);
            return redirect()->to(site_url('app/loans'))->with('success', 'Pengembalian tercatat dan stok telah ditambahkan kembali.');
        } catch (InventoryException $exception) {
            return redirect()->to(site_url('app/loans'))->with('error', $exception->getMessage());
        } catch (Throwable $exception) {
            log_message('error', 'Gagal mencatat pengembalian: {error}', ['error' => $exception->getMessage()]);
            return redirect()->to(site_url('app/loans'))->with('error', 'Pengembalian belum tersimpan. Coba lagi.');
        }
    }
}
