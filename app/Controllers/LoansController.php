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
        return $this->renderPage('Peminjaman barang', 'loans/index', ['loans' => $loans]);
    }

    public function new()
    {
        return $this->renderPage('Catat peminjaman', 'loans/form', ['products' => (new ProductModel())->where('is_active', 1)->orderBy('name')->findAll()]);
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
            (new InventoryService())->createLoan(
                (int) $this->request->getPost('product_id'),
                (int) $this->request->getPost('quantity'),
                trim((string) $this->request->getPost('borrower')),
                (string) $this->request->getPost('due_at'),
                trim((string) $this->request->getPost('note')) ?: null,
                (int) session()->get('user_id')
            );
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
        try {
            (new InventoryService())->returnLoan($id, (int) session()->get('user_id'), trim((string) $this->request->getPost('note')) ?: null);
            return redirect()->to(site_url('app/loans'))->with('success', 'Pengembalian tercatat dan stok telah ditambahkan kembali.');
        } catch (InventoryException $exception) {
            return redirect()->to(site_url('app/loans'))->with('error', $exception->getMessage());
        } catch (Throwable $exception) {
            log_message('error', 'Gagal mencatat pengembalian: {error}', ['error' => $exception->getMessage()]);
            return redirect()->to(site_url('app/loans'))->with('error', 'Pengembalian belum tersimpan. Coba lagi.');
        }
    }
}
