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
        $allowed = ['inbound', 'outbound', 'sale', 'loan', 'return', 'transfer', 'adjustment'];
        if (! in_array($type, $allowed, true) || $quantity < 1) {
            throw new InventoryException('Jenis transaksi atau jumlah barang tidak valid.');
        }
        if (($type === 'transfer' && $delta !== 0) || ($type === 'adjustment' && $delta === 0)) {
            throw new InventoryException('Perubahan stok tidak valid.');
        }
        if (in_array($type, ['outbound', 'sale', 'loan'], true) && $delta >= 0) {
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

    public function createSale(int $productId, int $quantity, string $soldAt, ?string $note, int $userId): int
    {
        $this->db->transBegin();
        try {
            $product = $this->db->query('SELECT * FROM products WHERE id = ? AND is_active = 1 FOR UPDATE', [$productId])->getRowArray();
            if (! $product) {
                throw new InventoryException('Pilih barang yang masih aktif.');
            }
            $price = (float) $product['selling_price'];
            $total = number_format($price * $quantity, 2, '.', '');
            $this->db->table('sales')->insert([
                'product_id' => $productId,
                'sold_at' => $soldAt,
                'quantity' => $quantity,
                'unit_price' => number_format($price, 2, '.', ''),
                'total' => $total,
                'created_by' => $userId,
                'note' => $note,
                'created_at' => date('Y-m-d H:i:s'),
            ]);
            $saleId = (int) $this->db->insertID();
            $this->recordMovement($productId, 'sale', $quantity, -$quantity, $userId, $note, null, null, 'sales', $saleId);
            if ($this->db->transStatus() === false) {
                throw new InventoryException('Penjualan tidak dapat disimpan.');
            }
            $this->db->transCommit();
            return $saleId;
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
}
