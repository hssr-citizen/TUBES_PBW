<?php

namespace App\Services;

use Config\Database;
use App\Exceptions\InventoryException;
use Throwable;

class InventoryService
{
    private $db;

    public function __construct()
    {
        $this->db = Database::connect();
    }

    public function recordMovement(int $productId, string $type, int $quantity, int $delta, int $userId, ?string $note = null, ?string $source = null, ?string $destination = null, ?string $referenceType = null, ?int $referenceId = null): int
    {
        $allowed = ['inbound', 'outbound', 'loan', 'return', 'transfer', 'adjustment'];
        if (! in_array($type, $allowed, true) || $quantity < 1) {
            throw new InventoryException('Jenis transaksi atau jumlah barang tidak valid.');
        }
        if (($type === 'transfer' && $delta !== 0) || ($type === 'adjustment' && $delta === 0)) {
            throw new InventoryException('Perubahan stok tidak valid.');
        }
        if (in_array($type, ['outbound', 'loan'], true) && $delta >= 0) {
            throw new InventoryException('Jenis transaksi ini harus mengurangi stok.');
        }
        if (in_array($type, ['inbound', 'return'], true) && $delta <= 0) {
            throw new InventoryException('Jenis transaksi ini harus menambah stok.');
        }

        $this->db->transBegin();
        try {
            $product = $this->db->query('SELECT id, stock FROM products WHERE id = ? FOR UPDATE', [$productId])->getRowArray();
            if (! $product) {
                throw new InventoryException('Barang tidak ditemukan.');
            }

            $before = (int) $product['stock'];
            $after = $before + $delta;
            if ($after < 0) {
                throw new InventoryException('Stok tidak cukup. Stok saat ini: ' . $before . '.');
            }

            $now = date('Y-m-d H:i:s');
            if ($delta !== 0) {
                $this->db->table('products')->where('id', $productId)->update(['stock' => $after, 'updated_at' => $now]);
            }
            $this->db->table('stock_movements')->insert([
                'product_id' => $productId,
                'type' => $type,
                'quantity' => $quantity,
                'stock_delta' => $delta,
                'stock_before' => $before,
                'stock_after' => $after,
                'source_location' => $source,
                'destination_location' => $destination,
                'reference_type' => $referenceType,
                'reference_id' => $referenceId,
                'note' => $note,
                'created_by' => $userId,
                'created_at' => $now,
            ]);
            $movementId = (int) $this->db->insertID();
            if ($this->db->transStatus() === false) {
                throw new InventoryException('Transaksi stok tidak dapat disimpan.');
            }
            $this->db->transCommit();
            return $movementId;
        } catch (Throwable $exception) {
            $this->db->transRollback();
            throw $exception;
        }
    }

    public function createLoan(int $productId, int $quantity, string $borrower, string $dueAt, ?string $note, int $userId): int
    {
        $this->db->transBegin();
        try {
            $product = $this->db->query('SELECT * FROM products WHERE id = ? AND is_active = 1 FOR UPDATE', [$productId])->getRowArray();
            if (! $product) {
                throw new InventoryException('Pilih barang yang masih aktif.');
            }
            $now = date('Y-m-d H:i:s');
            $this->db->table('loans')->insert([
                'product_id' => $productId,
                'borrower' => $borrower,
                'borrowed_at' => $now,
                'due_at' => $dueAt,
                'quantity' => $quantity,
                'status' => 'borrowed',
                'created_by' => $userId,
                'note' => $note,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
            $loanId = (int) $this->db->insertID();
            $this->recordMovement($productId, 'loan', $quantity, -$quantity, $userId, $note, null, $borrower, 'loans', $loanId);
            if ($this->db->transStatus() === false) {
                throw new InventoryException('Peminjaman tidak dapat disimpan.');
            }
            $this->db->transCommit();
            return $loanId;
        } catch (Throwable $exception) {
            $this->db->transRollback();
            throw $exception;
        }
    }

    public function returnLoan(int $loanId, int $userId, ?string $note = null): void
    {
        $this->db->transBegin();
        try {
            $loan = $this->db->query('SELECT * FROM loans WHERE id = ? FOR UPDATE', [$loanId])->getRowArray();
            if (! $loan || $loan['status'] !== 'borrowed') {
                throw new InventoryException('Peminjaman ini sudah dikembalikan atau tidak ditemukan.');
            }
            $this->recordMovement((int) $loan['product_id'], 'return', (int) $loan['quantity'], (int) $loan['quantity'], $userId, $note, $loan['borrower'], null, 'loans', $loanId);
            $this->db->table('loans')->where('id', $loanId)->update(['status' => 'returned', 'returned_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')]);
            if ($this->db->transStatus() === false) {
                throw new InventoryException('Pengembalian tidak dapat disimpan.');
            }
            $this->db->transCommit();
        } catch (Throwable $exception) {
            $this->db->transRollback();
            throw $exception;
        }
    }

    public function requestStockChange(string $type, int $productId, int $quantity, int $userId, ?string $source = null, ?string $destination = null, ?string $borrower = null, ?string $dueAt = null, ?int $loanId = null, ?string $note = null): int
    {
        if (! in_array($type, ['inbound', 'outbound', 'transfer', 'loan', 'return'], true)) {
            throw new InventoryException('Jenis pengajuan stok tidak valid.');
        }

        $this->db->transBegin();
        try {
            if ($type === 'return') {
                if (! $loanId) {
                    throw new InventoryException('Pilih peminjaman yang akan dikembalikan.');
                }
                $loan = $this->db->query('SELECT id, product_id, quantity, status FROM loans WHERE id = ? FOR UPDATE', [$loanId])->getRowArray();
                if (! $loan || $loan['status'] !== 'borrowed') {
                    throw new InventoryException('Peminjaman sudah dikembalikan atau tidak ditemukan.');
                }
                if ($this->db->table('stock_change_requests')->where('loan_id', $loanId)->where('type', 'return')->where('status', 'pending')->countAllResults() > 0) {
                    throw new InventoryException('Pengajuan pengembalian untuk peminjaman ini masih menunggu tinjauan.');
                }
                $productId = (int) $loan['product_id'];
                $quantity = (int) $loan['quantity'];
            } else {
                if ($productId < 1 || $quantity < 1) {
                    throw new InventoryException('Pilih barang dan jumlah yang valid.');
                }
                $product = $this->db->query('SELECT id, stock FROM products WHERE id = ? AND is_active = 1 FOR UPDATE', [$productId])->getRowArray();
                if (! $product) {
                    throw new InventoryException('Pilih barang yang masih aktif.');
                }
                if (in_array($type, ['outbound', 'loan'], true) && (int) $product['stock'] < $quantity) {
                    throw new InventoryException('Stok tidak cukup. Stok saat ini: ' . (int) $product['stock'] . '.');
                }
                if ($type === 'transfer' && (! $source || ! $destination || $source === $destination)) {
                    throw new InventoryException('Lokasi asal dan tujuan harus berbeda.');
                }
                if ($type === 'loan' && (! $borrower || ! $dueAt || $dueAt < date('Y-m-d'))) {
                    throw new InventoryException('Nama peminjam dan batas pengembalian harus valid.');
                }
            }

            $now = date('Y-m-d H:i:s');
            $this->db->table('stock_change_requests')->insert([
                'product_id' => $productId,
                'type' => $type,
                'quantity' => $quantity,
                'source_location' => $source,
                'destination_location' => $destination,
                'borrower' => $borrower,
                'due_at' => $dueAt,
                'loan_id' => $loanId,
                'note' => $note,
                'status' => 'pending',
                'submitted_by' => $userId,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
            $requestId = (int) $this->db->insertID();
            if ($this->db->transStatus() === false) {
                throw new InventoryException('Pengajuan perubahan stok tidak dapat disimpan.');
            }
            $this->db->transCommit();
            return $requestId;
        } catch (Throwable $exception) {
            $this->db->transRollback();
            throw $exception;
        }
    }

    public function requestAdjustment(int $productId, int $physicalStock, string $reason, int $userId): int
    {
        $this->db->transBegin();
        try {
            $product = $this->db->query('SELECT id, stock FROM products WHERE id = ? FOR UPDATE', [$productId])->getRowArray();
            if (! $product) {
                throw new InventoryException('Barang tidak ditemukan.');
            }
            $before = (int) $product['stock'];
            $difference = $physicalStock - $before;
            if ($difference === 0) {
                throw new InventoryException('Jumlah fisik sama dengan catatan. Tidak perlu mengajukan perubahan.');
            }
            $now = date('Y-m-d H:i:s');
            $this->db->table('adjustment_requests')->insert([
                'product_id' => $productId,
                'stock_before' => $before,
                'physical_stock' => $physicalStock,
                'difference' => $difference,
                'reason' => $reason,
                'status' => 'pending',
                'submitted_by' => $userId,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
            $requestId = (int) $this->db->insertID();
            if ($this->db->transStatus() === false) {
                throw new InventoryException('Pengajuan penyesuaian tidak dapat disimpan.');
            }
            $this->db->transCommit();
            return $requestId;
        } catch (Throwable $exception) {
            $this->db->transRollback();
            throw $exception;
        }
    }

    public function reviewAdjustment(int $requestId, int $reviewerId, bool $approve, ?string $reviewNote): void
    {
        $this->db->transBegin();
        try {
            $reviewer = $this->db->query('SELECT role FROM users WHERE id = ? FOR UPDATE', [$reviewerId])->getRowArray();
            if (! $reviewer || ! in_array($reviewer['role'], ['manager', 'owner'], true)) {
                throw new InventoryException('Hanya Manajer atau Owner yang dapat meninjau pengajuan.');
            }

            $request = $this->db->query('SELECT * FROM adjustment_requests WHERE id = ? FOR UPDATE', [$requestId])->getRowArray();
            if (! $request || $request['status'] !== 'pending') {
                throw new InventoryException('Pengajuan sudah ditinjau atau tidak ditemukan.');
            }
            if ($approve) {
                $product = $this->db->query('SELECT stock FROM products WHERE id = ? FOR UPDATE', [(int) $request['product_id']])->getRowArray();
                if (! $product || (int) $product['stock'] !== (int) $request['stock_before']) {
                    throw new InventoryException('Stok berubah setelah pemeriksaan diajukan. Silakan minta pemeriksaan ulang sebelum menyetujui.');
                }
                $this->recordMovement((int) $request['product_id'], 'adjustment', abs((int) $request['difference']), (int) $request['difference'], $reviewerId, $reviewNote ?: $request['reason'], null, null, 'adjustment_requests', $requestId);
                $status = 'approved';
            } else {
                $status = 'rejected';
            }
            $this->db->table('adjustment_requests')->where('id', $requestId)->update([
                'status' => $status,
                'reviewed_by' => $reviewerId,
                'reviewed_at' => date('Y-m-d H:i:s'),
                'review_note' => $reviewNote,
                'updated_at' => date('Y-m-d H:i:s'),
            ]);
            if ($this->db->transStatus() === false) {
                throw new InventoryException('Keputusan penyesuaian tidak dapat disimpan.');
            }
            $this->db->transCommit();
        } catch (Throwable $exception) {
            $this->db->transRollback();
            throw $exception;
        }
    }

    public function reviewStockChange(int $requestId, int $reviewerId, bool $approve, ?string $reviewNote): void
    {
        $this->db->transBegin();
        try {
            $reviewer = $this->db->query('SELECT role FROM users WHERE id = ? FOR UPDATE', [$reviewerId])->getRowArray();
            if (! $reviewer || ! in_array($reviewer['role'], ['manager', 'owner'], true)) {
                throw new InventoryException('Hanya Manajer atau Owner yang dapat meninjau pengajuan.');
            }

            $request = $this->db->query('SELECT * FROM stock_change_requests WHERE id = ? FOR UPDATE', [$requestId])->getRowArray();
            if (! $request || $request['status'] !== 'pending') {
                throw new InventoryException('Pengajuan sudah ditinjau atau tidak ditemukan.');
            }

            if ($approve) {
                $productId = (int) $request['product_id'];
                $quantity = (int) $request['quantity'];
                $note = $reviewNote ?: $request['note'];
                if ($request['type'] !== 'return') {
                    $product = $this->db->query('SELECT is_active FROM products WHERE id = ? FOR UPDATE', [$productId])->getRowArray();
                    if (! $product || (int) $product['is_active'] !== 1) {
                        throw new InventoryException('Barang sudah tidak aktif atau tidak ditemukan. Pengajuan tidak dapat disetujui.');
                    }
                }
                switch ($request['type']) {
                    case 'inbound':
                    case 'outbound':
                        $delta = $request['type'] === 'inbound' ? $quantity : -$quantity;
                        $this->recordMovement($productId, $request['type'], $quantity, $delta, $reviewerId, $note, $request['source_location'], $request['destination_location'], 'stock_change_requests', $requestId);
                        break;
                    case 'transfer':
                        $this->recordMovement($productId, 'transfer', $quantity, 0, $reviewerId, $note, $request['source_location'], $request['destination_location'], 'stock_change_requests', $requestId);
                        break;
                    case 'loan':
                        $this->createLoan($productId, $quantity, (string) $request['borrower'], (string) $request['due_at'], $note, $reviewerId);
                        break;
                    case 'return':
                        $this->returnLoan((int) $request['loan_id'], $reviewerId, $note);
                        break;
                    default:
                        throw new InventoryException('Jenis pengajuan tidak dapat diproses.');
                }
                $status = 'approved';
            } else {
                $status = 'rejected';
            }

            $this->db->table('stock_change_requests')->where('id', $requestId)->update([
                'status' => $status,
                'reviewed_by' => $reviewerId,
                'reviewed_at' => date('Y-m-d H:i:s'),
                'review_note' => $reviewNote,
                'updated_at' => date('Y-m-d H:i:s'),
            ]);
            if ($this->db->transStatus() === false) {
                throw new InventoryException('Keputusan pengajuan stok tidak dapat disimpan.');
            }
            $this->db->transCommit();
        } catch (Throwable $exception) {
            $this->db->transRollback();
            throw $exception;
        }
    }
}
