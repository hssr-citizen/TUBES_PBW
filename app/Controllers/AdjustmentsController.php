<?php

namespace App\Controllers;

use App\Exceptions\InventoryException;
use App\Models\ProductModel;
use App\Services\InventoryService;
use Config\Database;
use Throwable;

class AdjustmentsController extends BaseController
{
    public function index()
    {
        $db = Database::connect();
        $builder = $db->table('adjustment_requests a')->select('a.*, p.code, p.name AS product_name, submitter.name AS submitter_name, reviewer.name AS reviewer_name')
            ->join('products p', 'p.id = a.product_id')
            ->join('users submitter', 'submitter.id = a.submitted_by')
            ->join('users reviewer', 'reviewer.id = a.reviewed_by', 'left');
        $status = (string) $this->request->getGet('status');
        if (in_array($status, ['pending', 'approved', 'rejected'], true)) {
            $builder->where('a.status', $status);
        }
        $transactionBuilder = $db->table('stock_change_requests r')->select('r.*, p.code, p.name AS product_name, p.unit, submitter.name AS submitter_name, reviewer.name AS reviewer_name')
            ->join('products p', 'p.id = r.product_id')
            ->join('users submitter', 'submitter.id = r.submitted_by')
            ->join('users reviewer', 'reviewer.id = r.reviewed_by', 'left');
        if (in_array($status, ['pending', 'approved', 'rejected'], true)) {
            $transactionBuilder->where('r.status', $status);
        }
        $canReview = in_array(session()->get('role'), ['manager', 'owner'], true);
        return $this->renderPage('Pemeriksaan dan penyesuaian stok', 'adjustments/index', [
            'requests' => $builder->orderBy('a.created_at', 'DESC')->get()->getResultArray(),
            'transactionRequests' => $transactionBuilder->orderBy('r.created_at', 'DESC')->get()->getResultArray(),
            'statusFilter' => $status,
            'canReview' => $canReview,
        ]);
    }

    public function new()
    {
        return $this->renderPage('Ajukan penyesuaian stok', 'adjustments/form', ['products' => (new ProductModel())->where('is_active', 1)->orderBy('name')->findAll()]);
    }

    public function create()
    {
        if (! $this->validate(['product_id' => 'required|is_natural_no_zero', 'physical_stock' => 'required|is_natural', 'reason' => 'required|min_length[5]|max_length[2000]'])) {
            return redirect()->back()->withInput()->with('errors', validation_errors_id());
        }
        try {
            (new InventoryService())->requestAdjustment((int) $this->request->getPost('product_id'), (int) $this->request->getPost('physical_stock'), trim((string) $this->request->getPost('reason')), (int) session()->get('user_id'));
            return redirect()->to(site_url('app/adjustments'))->with('success', 'Pengajuan tersimpan. Stok akan berubah setelah disetujui.');
        } catch (InventoryException $exception) {
            return redirect()->back()->withInput()->with('error', $exception->getMessage());
        } catch (Throwable $exception) {
            log_message('error', 'Gagal mengajukan penyesuaian: {error}', ['error' => $exception->getMessage()]);
            return redirect()->back()->withInput()->with('error', 'Pengajuan belum tersimpan. Periksa data dan coba lagi.');
        }
    }

    public function approve(int $id)
    {
        return $this->review($id, true);
    }

    public function reject(int $id)
    {
        return $this->review($id, false);
    }

    public function approveTransaction(int $id)
    {
        return $this->reviewTransaction($id, true);
    }

    public function rejectTransaction(int $id)
    {
        return $this->reviewTransaction($id, false);
    }

    private function review(int $id, bool $approve)
    {
        if (! $this->validate(['review_note' => 'permit_empty|max_length[1000]'])) {
            return redirect()->back()->withInput()->with('errors', validation_errors_id());
        }
        try {
            (new InventoryService())->reviewAdjustment($id, (int) session()->get('user_id'), $approve, trim((string) $this->request->getPost('review_note')) ?: null);
            return redirect()->to(site_url('app/adjustments'))->with('success', $approve ? 'Penyesuaian disetujui dan stok diperbarui.' : 'Pengajuan ditolak. Stok tidak berubah.');
        } catch (InventoryException $exception) {
            return redirect()->to(site_url('app/adjustments'))->with('error', $exception->getMessage());
        } catch (Throwable $exception) {
            log_message('error', 'Gagal meninjau pengajuan stok: {error}', ['error' => $exception->getMessage()]);
            return redirect()->to(site_url('app/adjustments'))->with('error', 'Keputusan belum tersimpan. Coba lagi.');
        }
    }

    private function reviewTransaction(int $id, bool $approve)
    {
        if (! $this->validate(['review_note' => 'permit_empty|max_length[1000]'])) {
            return redirect()->back()->withInput()->with('errors', validation_errors_id());
        }
        try {
            (new InventoryService())->reviewStockChange($id, (int) session()->get('user_id'), $approve, trim((string) $this->request->getPost('review_note')) ?: null);
            return redirect()->to(site_url('app/adjustments'))->with('success', $approve ? 'Pengajuan disetujui dan perubahan stok diterapkan.' : 'Pengajuan ditolak. Stok tidak berubah.');
        } catch (InventoryException $exception) {
            return redirect()->to(site_url('app/adjustments'))->with('error', $exception->getMessage());
        } catch (Throwable $exception) {
            log_message('error', 'Gagal meninjau transaksi stok: {error}', ['error' => $exception->getMessage()]);
            return redirect()->to(site_url('app/adjustments'))->with('error', 'Keputusan belum tersimpan. Coba lagi.');
        }
    }
}
