# Panduan keamanan dan deploy

## Pengamanan aplikasi

- Semua route menggunakan route eksplisit; auto-routing CodeIgniter dimatikan.
- Semua aksi perubahan data memakai POST dan perlindungan CSRF berbasis session.
- Login memakai CodeIgniter Shield, hash password yang dikelola library, pencatatan percobaan login, regenerasi session setelah login, pesan gagal generik, dan throttling per IP serta akun.
- Pendaftaran mandiri, magic link, dan remember-me dinonaktifkan. Tabel autentikasi memakai awalan `shield_`; ID akun disinkronkan dengan `users` agar relasi inventaris tetap konsisten.
- Query data memakai Query Builder atau query berparameter. Jangan menyisipkan input pengguna ke SQL mentah; ekspresi SQL mentah harus konstan dan ditinjau.
- Output dari pengguna di-escape pada view. Route internal memerlukan autentikasi; akses laporan dan pengelolaan pengguna dibatasi melalui filter role.
- Header keamanan mencakup CSP tanpa inline script, frame blocking, MIME sniffing protection, Permissions Policy, Referrer Policy, dan `Cache-Control: no-store`.
- Cookie session menggunakan HttpOnly, SameSite=Lax, Secure pada production; session ID lama dihancurkan saat regenerasi.
- Pada development Windows, file session memakai folder khusus aplikasi di direktori temp milik akun pengguna. Production tetap memakai `writable/session` di luar document root.

Pengamanan kode mengurangi risiko umum, tetapi keamanan deployment juga bergantung pada HTTPS, konfigurasi server, database, dependency patching, backup, dan secret management.

## Menyiapkan production

1. Salin `.env.example` menjadi `.env` di server. Jangan commit `.env` atau membagikan secret.
2. Atur `CI_ENVIRONMENT = production`, `app.baseURL = 'https://nama-domain-perusahaan/'`, dan database production. Batasi `Config\App::$allowedHostnames` ke domain perusahaan. Jalankan `php spark key:generate` di server untuk membuat `encryption.key`. Gunakan user database khusus dengan hak hanya pada database aplikasi; hindari `root` dan password kosong.
3. Aktifkan TLS/HTTPS sebelum melayani pengguna. Aplikasi akan memaksa HTTPS pada production dan menandai cookie session `Secure`.
4. Jika database berada di server lain, gunakan jaringan privat atau koneksi TLS database. Jika memakai reverse proxy/load balancer, masukkan hanya IP proxy tepercaya beserta header client-IP yang benar ke `Config\App::$proxyIPs`. Jangan mempercayai forwarded header dari semua alamat.
5. Arahkan document root web server ke folder `public/`. Jangan jadikan root proyek sebagai document root; folder `app`, `system`, `vendor`, `writable`, dan `.env` tidak boleh dapat diakses langsung dari web.
6. Pasang dependency production dengan `composer install --no-dev --optimize-autoloader`, jalankan `php spark migrate --all` di jendela deploy agar migrasi Shield dan aplikasi sama-sama berjalan, lalu periksa `php spark config:check App` dan `php spark phpini:check`.
7. Pastikan direktori `writable/` hanya dapat ditulis oleh akun service PHP. Simpan backup database dan uji pemulihannya.
8. Jangan jalankan `WarehouseDemoSeeder` pada production. Seeder memang menolak berjalan saat `CI_ENVIRONMENT=production`.
9. Jalankan `composer audit` dan perbarui CodeIgniter serta dependency secara berkala.

## Akun uji lokal

Gunakan alamat lokal `http://127.0.0.1:8080/` agar stylesheet, form, dan cookie memakai host yang sama. Jalankan migrasi terlebih dahulu, lalu `php spark db:seed WarehouseDemoSeeder` di development. Seeder membuat atau mereset tiga akun uji berikut. Seeder ditolak saat `CI_ENVIRONMENT=production`.

Passphrase berikut hanya untuk pengujian lokal; buat passphrase baru untuk akun yang dipakai di hosting.

| Role | Nama | Email | Passphrase lokal |
| --- | --- | --- |
| Staff | Arga Wicaksana | `arga.wicaksana@inventaris.test` | `SepatuPagi-26` |
| Manajer | Nadira Kencana | `nadira.kencana@inventaris.test` | `RakBiruPagi-26` |
| Owner | Raka Adinata | `raka.adinata@inventaris.test` | `StokGudang-2026` |


## Database lama

Schema baru tidak membuat tabel transaksi atau kolom harga. Pada database yang telah menjalankan migrasi lama, data transaksi dan kolom lama tetap disimpan agar riwayat tidak terhapus diam-diam; fitur tersebut sudah dikeluarkan dari route dan tampilan aplikasi.

Fitur chat telah dihapus dari route dan tampilan. Migrasi tabel chat lama tetap disimpan agar riwayat skema tidak diubah; tabel atau pesan lama tidak dihapus otomatis.
