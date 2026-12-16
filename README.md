1. Dari folder proyek, jalankan:

   ```bash
   composer install
   php spark migrate
   php spark db:seed WarehouseDemoSeeder
   php spark serve
   ```

2. Buka `php spark serve --host 127.0.0.1 --port 8080`.

Data contoh hanya ditambahkan jika tabel pengguna masih kosong. Akun demo memakai kata sandi `GudangDemo!26`:

| Role | Email |
|---|---|
| Staff Gudang | `staff@gudang.local` |
| Manajer | `manajer@gudang.local` |
| Owner | `owner@gudang.local` |

Ganti kata sandi akun contoh sebelum aplikasi dipakai dengan data nyata.

## Role

- **Staff Gudang** mencatat barang, kategori, barang masuk/keluar, penjualan, pinjaman dan pengembalian, perpindahan lokasi, serta pengajuan pemeriksaan stok.
- **Manajer** mengerjakan aktivitas operasional, meninjau pengajuan penyesuaian, serta melihat ringkasan dan laporan penjualan.
- **Owner** melihat semua ringkasan, mengelola akun dan role, serta memiliki akses penuh termasuk meninjau pengajuan.

Hak akses diperiksa oleh filter pada route. Tombol juga menyesuaikan role yang sedang masuk. Seluruh formulir menggunakan perlindungan CSRF.

## Catatan stok dan forecast

Saldo stok hanya berubah melalui layanan transaksi gudang. Perubahan jumlah barang dan baris riwayat disimpan dalam transaksi database yang sama; stok negatif ditolak. Penjualan dan peminjaman otomatis mengurangi saldo. Pengembalian menambah saldo. Perpindahan lokasi menyimpan asal, tujuan, jumlah, dan waktu tanpa mengubah total stok gudang. Pemeriksaan fisik menjadi pengajuan sampai Manajer atau Owner menyetujuinya.

Forecast pada laporan memakai rata-rata penjualan bulanan selama tiga bulan kalender terakhir pada periode yang dipilih dan menampilkan estimasi untuk tiga bulan berikutnya. Forecast disembunyikan bila belum ada catatan penjualan dalam tiga bulan yang berbeda. Grafik dibuat dengan Canvas lokal tanpa layanan grafik eksternal. Tombol **Cetak / simpan PDF** memakai fitur cetak browser.

## Struktur penting

```text
app/
  Config/       Routes, Filters, konfigurasi aplikasi dan database
  Controllers/  Login, dashboard, barang, stok, transaksi dan laporan
  Database/     Migration dan seeder MySQL/MariaDB
  Filters/      Pemeriksaan login dan role
  Helpers/      Format Rupiah, role, dan tanggal
  Models/       Model kategori, barang, pengguna, stok, pinjaman, dan penjualan
  Services/     Transaksi stok dan alur persetujuan
  Views/        Formulir, tabel, dashboard, dan laporan
public/assets/  CSS dan grafik Canvas tanpa paket frontend tambahan
```

Tabel contoh: `users`, `categories`, `locations`, `products`, `stock_movements`, `loans`, `sales`, dan `adjustment_requests`. Barang dan kategori yang sudah dipakai tidak dihapus permanen; nonaktifkan statusnya.

## Deploy dengan Portainer dan Nginx Proxy Manager

1. Pastikan jaringan Docker eksternal `proxy-net` sudah dibuat oleh administrator server.
2. Di Portainer, tambahkan `APP_BASE_URL`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`, `DB_ROOT_PASSWORD`, `ENCRYPTION_KEY`, dan `TRUSTED_PROXY_IPS` sebagai variabel Stack. Gunakan rahasia baru. Minta administrator nilai CIDR khusus jaringan `proxy-net`; jangan mempercayai semua alamat proxy.
3. Deploy stack dari repository. Aplikasi tidak memublikasikan port host; buat Proxy Host Nginx Proxy Manager menuju `web:80`. Untuk phpMyAdmin, gunakan host terpisah menuju `phpmyadmin:80` dan batasi aksesnya.
4. Database membuat skema kosong bernama sesuai `DB_DATABASE`. Impor `inventaris_gudangg.sql` lewat phpMyAdmin bila ingin memakai data awal. Setelah impor, buat atau reset akun aplikasi sebelum digunakan.
5. Nginx Proxy Manager harus meneruskan HTTPS dan header `X-Forwarded-Proto`. Daftar `TRUSTED_PROXY_IPS` hanya memuat alamat/CIDR proxy yang dipercaya.

Template nama variabel Portainer tersedia di `.env.docker.example`. Jangan commit file yang berisi nilai rahasia.
