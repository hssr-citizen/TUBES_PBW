<?php

if (! function_exists('rupiah')) {
    function rupiah($amount): string
    {
        return 'Rp ' . number_format((float) $amount, 0, ',', '.');
    }
}

if (! function_exists('role_label')) {
    function role_label(?string $role): string
    {
        return ['staff' => 'Staff Gudang', 'manager' => 'Manajer', 'owner' => 'Owner'][$role ?? ''] ?? 'Pengguna';
    }
}

if (! function_exists('movement_label')) {
    function movement_label(?string $type): string
    {
        return ['inbound' => 'Barang masuk', 'outbound' => 'Barang keluar', 'sale' => 'Penjualan', 'loan' => 'Peminjaman', 'return' => 'Pengembalian', 'transfer' => 'Perpindahan', 'adjustment' => 'Penyesuaian stok'][$type ?? ''] ?? 'Aktivitas';
    }
}

if (! function_exists('date_id')) {
    function date_id(?string $value, bool $withTime = false): string
    {
        if (! $value) {
            return '—';
        }
        return date($withTime ? 'd/m/Y H:i' : 'd/m/Y', strtotime($value));
    }
}

if (! function_exists('validation_errors_id')) {
    function validation_errors_id(): array
    {
        $labels = [
            'name' => 'Nama', 'email' => 'Email', 'password' => 'Kata sandi', 'role' => 'Role',
            'description' => 'Keterangan', 'code' => 'Kode barang', 'category_id' => 'Kategori',
            'brand' => 'Merek', 'shoe_type' => 'Jenis sepatu', 'size' => 'Ukuran', 'unit' => 'Satuan',
            'minimum_stock' => 'Batas stok minimum', 'selling_price' => 'Harga jual', 'product_id' => 'Barang',
            'quantity' => 'Jumlah', 'source' => 'Lokasi asal', 'destination' => 'Lokasi tujuan',
            'sold_at' => 'Tanggal penjualan', 'borrower' => 'Nama peminjam', 'due_at' => 'Batas pengembalian',
            'physical_stock' => 'Jumlah fisik', 'reason' => 'Alasan', 'review_note' => 'Catatan tinjauan',
        ];
        $errors = service('validation')->getErrors();
        $friendly = [];
        foreach ($errors as $field => $message) {
            $label = $labels[$field] ?? ucfirst(str_replace('_', ' ', $field));
            $friendly[] = str_replace((string) $field, $label, (string) $message);
        }
        return $friendly;
    }
}
