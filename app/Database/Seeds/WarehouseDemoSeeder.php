<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;
use DateTimeImmutable;

class WarehouseDemoSeeder extends Seeder
{
    public function run()
    {
        if ($this->db->table('users')->countAllResults() > 0) {
            return;
        }

        $now = date('Y-m-d H:i:s');
        $users = [
            ['name' => 'Rani Putri', 'email' => 'staff@gudang.local', 'password_hash' => password_hash('GudangDemo!26', PASSWORD_DEFAULT), 'role' => 'staff', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Bima Santoso', 'email' => 'manajer@gudang.local', 'password_hash' => password_hash('GudangDemo!26', PASSWORD_DEFAULT), 'role' => 'manager', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Dewi Anggraini', 'email' => 'owner@gudang.local', 'password_hash' => password_hash('GudangDemo!26', PASSWORD_DEFAULT), 'role' => 'owner', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
        ];
        $this->db->table('users')->insertBatch($users);
        $usersByEmail = [];
        foreach ($this->db->table('users')->get()->getResultArray() as $user) {
            $usersByEmail[$user['email']] = (int) $user['id'];
        }
        $staffId = $usersByEmail['staff@gudang.local'];
        $managerId = $usersByEmail['manajer@gudang.local'];

        $this->db->table('categories')->insertBatch([
            ['name' => 'Sepatu olahraga', 'description' => 'Sepatu untuk lari dan latihan.', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Sepatu kasual', 'description' => 'Sepatu harian untuk aktivitas santai.', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Sepatu sekolah', 'description' => 'Sepatu harian untuk sekolah.', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Perawatan sepatu', 'description' => 'Produk pelengkap untuk perawatan alas kaki.', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
        ]);
        $categories = [];
        foreach ($this->db->table('categories')->get()->getResultArray() as $category) {
            $categories[$category['name']] = (int) $category['id'];
        }
        $this->db->table('locations')->insertBatch([
            ['name' => 'Rak A', 'description' => 'Rak utama barang olahraga.', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Rak B', 'description' => 'Rak barang kasual dan sekolah.', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Area display', 'description' => 'Area barang yang siap ditampilkan.', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
        ]);
        $locations = [];
        foreach ($this->db->table('locations')->get()->getResultArray() as $location) {
            $locations[$location['name']] = (int) $location['id'];
        }

        $finalStocks = [28, 17, 5, 3, 12, 40];
        $monthlyQty = [
            0 => [6, 4, 2, 1],
            1 => [8, 5, 3, 2],
            2 => [7, 6, 2, 1],
            3 => [9, 4, 4, 2],
            4 => [8, 7, 3, 1],
            5 => [10, 6, 3, 2],
        ];
        $soldTotals = [0, 0, 0, 0];
        foreach ($monthlyQty as $row) {
            foreach ($row as $index => $quantity) {
                $soldTotals[$index] += $quantity;
            }
        }
        $products = [
            ['code' => 'LAR-039', 'name' => 'Sepatu lari Aero', 'category_id' => $categories['Sepatu olahraga'], 'brand' => 'Langkah', 'shoe_type' => 'Lari', 'size' => '39', 'unit' => 'pasang', 'minimum_stock' => 8, 'selling_price' => 589000, 'stock' => $finalStocks[0] + $soldTotals[0], 'location_id' => $locations['Rak A'], 'description' => 'Sepatu lari ringan untuk pemakaian harian.', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['code' => 'KAS-040', 'name' => 'Sepatu kasual Urban', 'category_id' => $categories['Sepatu kasual'], 'brand' => 'Langkah', 'shoe_type' => 'Kasual', 'size' => '40', 'unit' => 'pasang', 'minimum_stock' => 7, 'selling_price' => 475000, 'stock' => $finalStocks[1] + $soldTotals[1], 'location_id' => $locations['Rak B'], 'description' => 'Model sederhana dengan sol nyaman.', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['code' => 'OLA-038', 'name' => 'Sepatu latihan Flex', 'category_id' => $categories['Sepatu olahraga'], 'brand' => 'Gerak', 'shoe_type' => 'Latihan', 'size' => '38', 'unit' => 'pasang', 'minimum_stock' => 5, 'selling_price' => 429000, 'stock' => $finalStocks[2] + $soldTotals[2], 'location_id' => $locations['Rak A'], 'description' => 'Sepatu latihan dengan bantalan lembut.', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['code' => 'SEK-037', 'name' => 'Sepatu sekolah Basic', 'category_id' => $categories['Sepatu sekolah'], 'brand' => 'Pelajar', 'shoe_type' => 'Sekolah', 'size' => '37', 'unit' => 'pasang', 'minimum_stock' => 4, 'selling_price' => 315000, 'stock' => $finalStocks[3] + $soldTotals[3], 'location_id' => $locations['Rak B'], 'description' => 'Sepatu sekolah hitam dengan sol ringan.', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['code' => 'KAS-041', 'name' => 'Slip-on Santai', 'category_id' => $categories['Sepatu kasual'], 'brand' => 'Langkah', 'shoe_type' => 'Slip-on', 'size' => '41', 'unit' => 'pasang', 'minimum_stock' => 6, 'selling_price' => 365000, 'stock' => $finalStocks[4] + 2, 'location_id' => $locations['Rak B'], 'description' => 'Model tanpa tali untuk aktivitas santai.', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['code' => 'RAW-001', 'name' => 'Pembersih sepatu lembut', 'category_id' => $categories['Perawatan sepatu'], 'brand' => 'Bersih', 'shoe_type' => 'Perawatan', 'size' => '100 ml', 'unit' => 'botol', 'minimum_stock' => 10, 'selling_price' => 59000, 'stock' => $finalStocks[5], 'location_id' => $locations['Area display'], 'description' => 'Cairan pembersih untuk bahan kain dan sintetis.', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
        ];
        $this->db->table('products')->insertBatch($products);
        $productIds = [];
        foreach ($this->db->table('products')->get()->getResultArray() as $product) {
            $productIds[$product['code']] = (int) $product['id'];
        }

        $availableStock = [];
        foreach ($products as $product) {
            $productId = $productIds[$product['code']];
            $initial = (int) $product['stock'];
            $availableStock[$productId] = $initial;
            $this->db->table('stock_movements')->insert([
                'product_id' => $productId, 'type' => 'inbound', 'quantity' => $initial, 'stock_delta' => $initial,
                'stock_before' => 0, 'stock_after' => $initial, 'source_location' => 'Saldo awal', 'destination_location' => $product['location_id'] ? array_search($product['location_id'], $locations, true) : null,
                'reference_type' => 'opening', 'reference_id' => null, 'note' => 'Saldo awal data contoh.', 'created_by' => $managerId,
                'created_at' => (new DateTimeImmutable('-6 months'))->format('Y-m-d H:i:s'),
            ]);
        }

        $saleProducts = ['LAR-039', 'KAS-040', 'OLA-038', 'SEK-037'];
        $baseDate = new DateTimeImmutable('first day of this month');
        for ($monthBack = 5; $monthBack >= 0; $monthBack--) {
            $monthDate = $baseDate->modify('-' . $monthBack . ' months');
            $saleDay = min(12, (int) date('d'));
            if ($monthBack > 0) {
                $saleDay = 12;
            }
            $soldAt = $monthDate->setDate((int) $monthDate->format('Y'), (int) $monthDate->format('m'), $saleDay)->format('Y-m-d');
            $row = $monthlyQty[5 - $monthBack];
            foreach ($saleProducts as $index => $code) {
                $productId = $productIds[$code];
                $quantity = $row[$index];
                $product = $products[$index];
                $price = (float) $product['selling_price'];
                $total = number_format($price * $quantity, 2, '.', '');
                $this->db->table('sales')->insert([
                    'product_id' => $productId, 'sold_at' => $soldAt, 'quantity' => $quantity, 'unit_price' => number_format($price, 2, '.', ''),
                    'total' => $total, 'created_by' => $staffId, 'note' => 'Penjualan contoh bulan ' . $monthDate->format('m/Y'), 'created_at' => $soldAt . ' 11:00:00',
                ]);
                $saleId = (int) $this->db->insertID();
                $before = $availableStock[$productId];
                $after = $before - $quantity;
                $this->db->table('stock_movements')->insert([
                    'product_id' => $productId, 'type' => 'sale', 'quantity' => $quantity, 'stock_delta' => -$quantity, 'stock_before' => $before, 'stock_after' => $after,
                    'source_location' => null, 'destination_location' => null, 'reference_type' => 'sales', 'reference_id' => $saleId,
                    'note' => 'Penjualan contoh.', 'created_by' => $staffId, 'created_at' => $soldAt . ' 11:00:00',
                ]);
                $availableStock[$productId] = $after;
            }
        }

        foreach ($saleProducts as $code) {
            $productId = $productIds[$code];
            $this->db->table('products')->where('id', $productId)->update(['stock' => $availableStock[$productId], 'updated_at' => $now]);
        }

        $loanProductId = $productIds['KAS-041'];
        $loanBefore = $availableStock[$loanProductId];
        $loanQuantity = 2;
        $this->db->table('loans')->insert([
            'product_id' => $loanProductId, 'borrower' => 'Tim Foto Produk', 'borrowed_at' => date('Y-m-d H:i:s', strtotime('-3 days')),
            'due_at' => date('Y-m-d', strtotime('+4 days')), 'quantity' => $loanQuantity, 'status' => 'borrowed', 'created_by' => $staffId,
            'note' => 'Contoh peminjaman untuk sesi foto katalog.', 'created_at' => $now, 'updated_at' => $now,
        ]);
        $loanId = (int) $this->db->insertID();
        $this->db->table('stock_movements')->insert([
            'product_id' => $loanProductId, 'type' => 'loan', 'quantity' => $loanQuantity, 'stock_delta' => -$loanQuantity,
            'stock_before' => $loanBefore, 'stock_after' => $loanBefore - $loanQuantity, 'destination_location' => 'Tim Foto Produk',
            'reference_type' => 'loans', 'reference_id' => $loanId, 'note' => 'Peminjaman contoh.', 'created_by' => $staffId,
            'created_at' => date('Y-m-d H:i:s', strtotime('-3 days')),
        ]);

        $this->db->table('products')->where('id', $productIds['KAS-041'])->update(['stock' => $finalStocks[4], 'updated_at' => $now]);
        $adjustmentProductId = $productIds['RAW-001'];
        $this->db->table('adjustment_requests')->insert([
            'product_id' => $adjustmentProductId, 'stock_before' => $finalStocks[5], 'physical_stock' => $finalStocks[5] - 2,
            'difference' => -2, 'reason' => 'Contoh hasil pemeriksaan fisik: dua botol tidak ditemukan di area penyimpanan.',
            'status' => 'pending', 'submitted_by' => $staffId, 'created_at' => $now, 'updated_at' => $now,
        ]);
    }
}
