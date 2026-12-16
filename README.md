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

## Menjalankan dengan Docker

1. Pastikan Docker Desktop aktif. Salin `.env.docker.example` menjadi `.env.docker`, lalu isi password database yang berbeda dan kuat.
2. Buat encryption key dengan `php spark key:generate` dari folder proyek. Salin nilai `encryption.key` yang dibuat ke `ENCRYPTION_KEY` di `.env.docker`. Untuk hosting, ubah `CI_ENVIRONMENT` menjadi `production` dan `APP_BASE_URL` ke alamat HTTPS situs Anda.
3. Jalankan `docker compose --env-file .env.docker up --build -d`.
4. Buka `http://localhost:8080`. Database `inventaris_gudangg` dibuat dan diisi dari `inventaris_gudangg.sql` saat volume MySQL pertama kali dibuat. Volume database menyimpan data setelah container dihentikan.
5. Untuk akun uji lokal, jalankan `docker compose --env-file .env.docker exec app php spark db:seed WarehouseDemoSeeder`; terminal menampilkan akun dan passphrase yang disiapkan.

Berkas `.env.docker` berisi rahasia dan jangan di-commit. Sebelum hosting, ganti semua akun uji dengan kredensial baru, gunakan HTTPS, dan simpan backup database. File SQL hanya diimpor otomatis ketika volume database masih kosong.
