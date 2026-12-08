<?php

namespace App\Database\Seeds;

use CodeIgniter\CLI\CLI;
use CodeIgniter\Database\Seeder;

class WarehouseDemoSeeder extends Seeder
{
    public function run()
    {
        if (ENVIRONMENT === 'production') {
            CLI::write('Seeder akun dan data contoh tidak dijalankan pada production.', 'yellow');
            return;
        }

        $now = date('Y-m-d H:i:s');
        $accountSpecs = [
            ['role' => 'staff', 'name' => 'Arga Wicaksana', 'email' => 'arga.wicaksana@inventaris.test', 'legacy' => 'staff@gudang.local', 'password' => 'SepatuPagi-26'],
            ['role' => 'manager', 'name' => 'Nadira Kencana', 'email' => 'nadira.kencana@inventaris.test', 'legacy' => 'manajer@gudang.local', 'password' => 'RakBiruPagi-26'],
            ['role' => 'owner', 'name' => 'Raka Adinata', 'email' => 'raka.adinata@inventaris.test', 'legacy' => 'owner@gudang.local', 'password' => 'StokGudang-2026'],
        ];
        $accountIds = [];
        $issuedCredentials = [];

        foreach ($accountSpecs as $spec) {
            $target = $this->db->table('users')->where('email', $spec['email'])->get()->getRowArray();
            $legacy = $this->db->table('users')->where('email', $spec['legacy'])->get()->getRowArray();
            if ($target) {
                $accountIds[$spec['role']] = (int) $target['id'];
                $this->db->table('users')->where('id', (int) $target['id'])->update([
                    'name' => $spec['name'],
                    'password_hash' => service('passwords')->hash($spec['password']),
                    'role' => $spec['role'],
                    'is_active' => 1,
                    'updated_at' => $now,
                ]);
                $issuedCredentials[] = ['name' => $spec['name'], 'email' => $spec['email'], 'password' => $spec['password']];
                if ($legacy && (int) $legacy['id'] !== (int) $target['id']) {
                    $this->db->table('users')->where('id', (int) $legacy['id'])->update(['is_active' => 0, 'updated_at' => $now]);
                    $legacy['is_active'] = 0;
                    $legacy['updated_at'] = $now;
                    $this->syncShieldAccount($legacy, $spec['role'], $now);
                }
                continue;
            }

            $password = $spec['password'];
            $record = [
                'name' => $spec['name'], 'email' => $spec['email'],
                'password_hash' => service('passwords')->hash($password),
                'role' => $spec['role'], 'is_active' => 1, 'updated_at' => $now,
            ];
            if ($legacy) {
                $this->db->table('users')->where('id', (int) $legacy['id'])->update($record);
                $accountId = (int) $legacy['id'];
            } else {
                $record['created_at'] = $now;
                $this->db->table('users')->insert($record);
                $accountId = (int) $this->db->insertID();
            }
            $accountIds[$spec['role']] = $accountId;
            $issuedCredentials[] = ['name' => $spec['name'], 'email' => $spec['email'], 'password' => $password];
        }

        foreach ($accountIds as $role => $userId) {
            $businessUser = $this->db->table('users')->where('id', $userId)->get()->getRowArray();
            if ($businessUser) {
                $this->syncShieldAccount($businessUser, $role, $now);
            }
        }

        CLI::write('Akun uji lokal dan passphrase:', 'green');
        foreach ($issuedCredentials as $credential) {
            CLI::write($credential['name'] . ' | ' . $credential['email'] . ' | kata sandi: ' . $credential['password']);
        }

        if ($this->db->table('products')->countAllResults() > 0 || $this->db->table('categories')->countAllResults() > 0) {
            return;
        }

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

        $products = [
            ['code' => 'LAR-039', 'name' => 'Sepatu lari Aero', 'category_id' => $categories['Sepatu olahraga'], 'brand' => 'Langkah', 'shoe_type' => 'Lari', 'size' => '39', 'unit' => 'pasang', 'minimum_stock' => 8, 'stock' => 28, 'location_id' => $locations['Rak A'], 'description' => 'Sepatu lari ringan untuk pemakaian harian.'],
            ['code' => 'KAS-040', 'name' => 'Sepatu kasual Urban', 'category_id' => $categories['Sepatu kasual'], 'brand' => 'Langkah', 'shoe_type' => 'Kasual', 'size' => '40', 'unit' => 'pasang', 'minimum_stock' => 7, 'stock' => 17, 'location_id' => $locations['Rak B'], 'description' => 'Model sederhana dengan sol nyaman.'],
            ['code' => 'OLA-038', 'name' => 'Sepatu latihan Flex', 'category_id' => $categories['Sepatu olahraga'], 'brand' => 'Gerak', 'shoe_type' => 'Latihan', 'size' => '38', 'unit' => 'pasang', 'minimum_stock' => 5, 'stock' => 5, 'location_id' => $locations['Rak A'], 'description' => 'Sepatu latihan dengan bantalan lembut.'],
            ['code' => 'SEK-037', 'name' => 'Sepatu sekolah Basic', 'category_id' => $categories['Sepatu sekolah'], 'brand' => 'Pelajar', 'shoe_type' => 'Sekolah', 'size' => '37', 'unit' => 'pasang', 'minimum_stock' => 4, 'stock' => 3, 'location_id' => $locations['Rak B'], 'description' => 'Sepatu sekolah hitam dengan sol ringan.'],
            ['code' => 'KAS-041', 'name' => 'Slip-on Santai', 'category_id' => $categories['Sepatu kasual'], 'brand' => 'Langkah', 'shoe_type' => 'Slip-on', 'size' => '41', 'unit' => 'pasang', 'minimum_stock' => 6, 'stock' => 12, 'location_id' => $locations['Rak B'], 'description' => 'Model tanpa tali untuk aktivitas santai.'],
            ['code' => 'RAW-001', 'name' => 'Pembersih sepatu lembut', 'category_id' => $categories['Perawatan sepatu'], 'brand' => 'Bersih', 'shoe_type' => 'Perawatan', 'size' => '100 ml', 'unit' => 'botol', 'minimum_stock' => 10, 'stock' => 40, 'location_id' => $locations['Area display'], 'description' => 'Cairan pembersih untuk bahan kain dan sintetis.'],
        ];
        foreach ($products as &$product) {
            $product['is_active'] = 1;
            $product['created_at'] = $now;
            $product['updated_at'] = $now;
        }
        unset($product);
        $this->db->table('products')->insertBatch($products);
        $productIds = [];
        foreach ($this->db->table('products')->get()->getResultArray() as $product) {
            $productIds[$product['code']] = (int) $product['id'];
        }

        $locationNames = array_flip($locations);
        foreach ($products as $product) {
            $this->db->table('stock_movements')->insert([
                'product_id' => $productIds[$product['code']], 'type' => 'inbound', 'quantity' => $product['stock'],
                'stock_delta' => $product['stock'], 'stock_before' => 0, 'stock_after' => $product['stock'],
                'source_location' => 'Saldo awal', 'destination_location' => $locationNames[$product['location_id']],
                'reference_type' => 'opening', 'reference_id' => null, 'note' => 'Saldo awal data contoh.',
                'created_by' => $accountIds['manager'], 'created_at' => $now,
            ]);
        }

        $loanProductId = $productIds['KAS-041'];
        $loanQuantity = 2;
        $this->db->table('loans')->insert([
            'product_id' => $loanProductId, 'borrower' => 'Tim Foto Produk', 'borrowed_at' => date('Y-m-d H:i:s', strtotime('-3 days')),
            'due_at' => date('Y-m-d', strtotime('+4 days')), 'quantity' => $loanQuantity, 'status' => 'borrowed',
            'created_by' => $accountIds['staff'], 'note' => 'Peminjaman contoh untuk sesi foto katalog.', 'created_at' => $now, 'updated_at' => $now,
        ]);
        $loanId = (int) $this->db->insertID();
        $this->db->table('products')->where('id', $loanProductId)->update(['stock' => 10, 'updated_at' => $now]);
        $this->db->table('stock_movements')->insert([
            'product_id' => $loanProductId, 'type' => 'loan', 'quantity' => $loanQuantity, 'stock_delta' => -$loanQuantity,
            'stock_before' => 12, 'stock_after' => 10, 'destination_location' => 'Tim Foto Produk',
            'reference_type' => 'loans', 'reference_id' => $loanId, 'note' => 'Peminjaman contoh.',
            'created_by' => $accountIds['staff'], 'created_at' => date('Y-m-d H:i:s', strtotime('-3 days')),
        ]);

        $this->db->table('adjustment_requests')->insert([
            'product_id' => $productIds['RAW-001'], 'stock_before' => 40, 'physical_stock' => 38,
            'difference' => -2, 'reason' => 'Contoh hasil pemeriksaan fisik: dua botol tidak ditemukan di area penyimpanan.',
            'status' => 'pending', 'submitted_by' => $accountIds['staff'], 'created_at' => $now, 'updated_at' => $now,
        ]);
    }

    /** @param array<string, mixed> $businessUser */
    private function syncShieldAccount(array $businessUser, string $role, string $now): void
    {
        $userId = (int) $businessUser['id'];
        $email = strtolower(trim((string) $businessUser['email']));
        $passwordHash = (string) $businessUser['password_hash'];

        $shieldUser = $this->db->table('shield_users')->where('id', $userId)->get()->getRowArray();
        $shieldData = [
            'username'   => 'employee-' . $userId,
            'active'     => (int) $businessUser['is_active'],
            'updated_at' => $now,
            'deleted_at' => null,
        ];
        if ($shieldUser) {
            $this->db->table('shield_users')->where('id', $userId)->update($shieldData);
        } else {
            $this->db->table('shield_users')->insert($shieldData + [
                'id'         => $userId,
                'created_at' => $businessUser['created_at'] ?: $now,
            ]);
        }

        $identity = $this->db->table('shield_identities')
            ->where('user_id', $userId)
            ->where('type', 'email_password')
            ->get()
            ->getRowArray();
        $identityData = [
            'name'        => $email,
            'secret'      => $email,
            'secret2'     => $passwordHash,
            'force_reset' => 0,
            'updated_at'  => $now,
        ];
        if ($identity) {
            $this->db->table('shield_identities')->where('id', (int) $identity['id'])->update($identityData);
        } else {
            $this->db->table('shield_identities')->insert($identityData + [
                'user_id'    => $userId,
                'type'       => 'email_password',
                'created_at' => $now,
            ]);
        }

        $role = in_array($role, ['staff', 'manager', 'owner'], true) ? $role : 'staff';
        $this->db->table('shield_groups_users')->where('user_id', $userId)->delete();
        $this->db->table('shield_groups_users')->insert([
            'user_id'    => $userId,
            'group'      => $role,
            'created_at' => $now,
        ]);
    }
}
