# SenjaPOS — Sistem Informasi Kasir Kedai Kopi Senja

SenjaPOS adalah aplikasi Point of Sale (POS) berbasis PHP Native dan MySQL/MariaDB untuk mengelola menu, kategori, transaksi multi-item, pembayaran tunai/QRIS, nota, stok, riwayat stok, pengguna, dan laporan penjualan. Antarmuka menggunakan Bootstrap 5.3.3 dan CSS responsif bernuansa forest green, cream, dan white.

## Fitur aplikasi

- Login, logout, session, dan role Owner, Admin, Kasir.
- Dashboard ringkasan omzet harian/bulanan, jumlah menu, stok minimum, dan transaksi terbaru.
- CRUD menu, foto menu JPG/PNG/WEBP maksimal 2 MB, kategori, harga, status ketersediaan, dan batas minimum stok.
- Pengelolaan stok manual: stok masuk, stok keluar, dan penyesuaian; seluruh perubahan dicatat dengan stok sebelum/sesudah, pengguna, waktu, dan alasan.
- Transaksi multi-item, nama pelanggan wajib, nomor telepon opsional, perhitungan total, validasi stok server, dan penyimpanan atomik menggunakan transaksi SQL serta `SELECT ... FOR UPDATE`.
- Pembayaran tunai dengan uang diterima dan kembalian; QRIS menggunakan konfirmasi manual (tidak terhubung payment gateway).
- Nota dengan snapshot nama/harga produk, detail transaksi, dan cetak melalui dialog browser (dapat disimpan sebagai PDF).
- Riwayat transaksi dengan filter tanggal, detail nota, dan pembatalan oleh Admin dengan alasan serta pengembalian stok otomatis.
- Laporan omzet, jumlah transaksi, rata-rata transaksi, rekap harian, produk terlaris, dan rekap nota. Ekspor Excel menggunakan format Spreadsheet XML `.xls` yang dapat dibuka di Microsoft Excel/LibreOffice; PDF melalui Cetak / Save as PDF browser.
- Manajemen akun. Owner dapat mengelola semua akun; Admin dapat mengelola akun non-Owner tetapi tidak dapat melihat/mengubah akun Owner.
- Pembatasan akses dilakukan di backend, prepared statements PDO, CSRF token, password hashing, regenerasi session ID, validasi input dan upload.

## Matriks hak akses

| Fitur | Owner | Admin | Kasir |
|---|:---:|:---:|:---:|
| Dashboard | ✓ | ✓ | ✓ |
| Transaksi baru | ✓ | ✓ | ✓ |
| Menu, kategori, harga, stok | ✓ | ✓ | — |
| Riwayat seluruh transaksi | ✓ | ✓ | — |
| Riwayat transaksi sendiri | ✓ | ✓ | ✓ |
| Detail nota | ✓ | ✓ | Nota sendiri |
| Batalkan transaksi | — | ✓ | — |
| Laporan dan ekspor | ✓ | ✓ | — |
| Riwayat stok | ✓ | ✓ | — |
| Kelola akun | Semua akun | Non-Owner | — |
| Ubah password sendiri | ✓ | ✓ | ✓ |

> Admin memiliki akses operasional penuh sesuai keputusan proyek, kecuali pengelolaan akun Owner. Pembatalan transaksi hanya dapat dilakukan Admin. Owner tidak memiliki tombol pembatalan pada versi ini.

## Struktur folder

```text
kedai-kopi-senja/
├── actions/                 # Handler POST (login, checkout, stok, user, cancel)
├── app/                     # Helper, autentikasi, CSRF, upload
├── assets/                  # CSS, JavaScript, placeholder gambar
├── config/                  # Konfigurasi aplikasi dan database
├── database/schema.sql      # Skema database + akun demo + data awal
├── docs/                    # ERD dan skenario pengujian
├── includes/                # Header dan footer
├── pages/                   # Dashboard, POS, menu, transaksi, laporan, dll.
├── uploads/menus/           # Foto menu yang diunggah
├── .env.example
├── .gitignore
├── index.php                # Front controller
└── README.md
```

## Persyaratan

- PHP 8.1+ (disarankan PHP 8.2/8.3 pada hosting).
- MySQL 8.0+ atau MariaDB 10.4+.
- Apache dengan `mod_rewrite` opsional (routing menggunakan query `?page=`).
- Ekstensi PHP: `PDO`, `pdo_mysql`, `fileinfo`, `mbstring`.
- Browser modern dengan JavaScript aktif.

## Instalasi lokal (XAMPP)

1. Ekstrak folder `kedai-kopi-senja` ke `C:/xampp/htdocs/`.
2. Jalankan Apache dan MySQL dari XAMPP Control Panel.
3. Buka `http://localhost/phpmyadmin`.
4. Buat database bernama `kedai_kopi_senja` dengan collation `utf8mb4_unicode_ci` (atau gunakan nama database lain dan samakan konfigurasi).
5. Pilih database tersebut, buka tab **Import**, lalu impor `database/schema.sql`. Skema ini menghapus tabel SenjaPOS yang bernama sama sebelum membuat ulang; gunakan hanya untuk instalasi baru atau reset data.
6. Default lokal XAMPP sudah tersedia di `config/database.php`: host `127.0.0.1`, port `3306`, database `kedai_kopi_senja`, user `root`, password kosong. Jika perlu kredensial khusus, buat `config/database.local.php` dari file contoh.
7. Buka `http://localhost/kedai-kopi-senja/`.

### Akun demo lokal

| Role | Username | Password |
|---|---|---|
| Owner | `owner` | `OwnerSenja#2026` |
| Admin | `admin` | `AdminSenja#2026` |
| Kasir | `kasir` | `KasirSenja#2026` |

Ganti password demo sebelum aplikasi digunakan secara publik. Akun demo hanya untuk uji awal.

## Hosting InfinityFree

1. Buat database MySQL melalui **Control Panel → MySQL Databases**. Catat hostname, nama database, username, dan password yang diberikan panel. Host database InfinityFree biasanya bukan `localhost`; gunakan hostname persis dari panel.
2. Buka phpMyAdmin dari panel hosting, pilih database yang baru dibuat, lalu impor `database/schema.sql`. Jika phpMyAdmin hosting menolak `CREATE DATABASE`, hapus baris `CREATE DATABASE ...` dan `USE kedai_kopi_senja;` dari salinan file SQL, lalu pilih database hosting terlebih dahulu sebelum import. Jangan mengubah nama tabel pada file SQL.
3. Salin `config/database.local.php.example` menjadi `config/database.local.php`, lalu isi `DB_HOST`, `DB_NAME`, `DB_USER`, dan `DB_PASS` sesuai panel hosting. File lokal tersebut sudah diabaikan oleh Git sehingga password tidak ikut terpublikasi. Jangan pernah menaruh kredensial hosting pada file contoh.
4. Unggah **isi folder** `kedai-kopi-senja` ke folder `htdocs` akun hosting menggunakan File Manager/FTP. Pastikan `index.php` berada langsung di dalam `htdocs` jika aplikasi akan menjadi halaman utama domain.
5. Pastikan folder `uploads/menus` dapat ditulisi oleh PHP. Jangan mengubahnya menjadi izin publik yang terlalu longgar.
6. Buka domain, login menggunakan akun demo, lalu segera ganti password masing-masing akun. Uji transaksi, upload foto, riwayat stok, laporan, dan ekspor.
7. Aktifkan HTTPS/SSL dari panel hosting jika tersedia.

**Catatan hosting gratis:** batas versi PHP, ekstensi, ukuran unggahan, waktu eksekusi, dan kebijakan database ditentukan oleh paket hosting aktif. Pastikan `pdo_mysql`, `fileinfo`, dan `mbstring` tersedia di panel PHP hosting sebelum deployment. Jangan mengasumsikan seluruh fitur dapat diuji hanya dari hasil lint lokal.

## Publikasi GitHub

1. Buat repository kosong bernama `senjapos` atau `kedai-kopi-senja`.
2. Dari terminal pada folder proyek:

```bash
git init
git add .
git commit -m "Release SenjaPOS 2.0"
git branch -M main
git remote add origin https://github.com/USERNAME/senjapos.git
git push -u origin main
```

3. Ganti `USERNAME` dengan username GitHub Anda.
4. `.gitignore` mengabaikan konfigurasi lokal, kredensial, dan foto unggahan. Jangan commit data pelanggan/nota sungguhan, password hosting, atau file backup database produksi.

## Pengujian

Ikuti checklist `docs/TESTING.md`. Pemeriksaan sintaks PHP dapat dilakukan dengan `find . -name '*.php' -print0 | xargs -0 -n1 php -l`. Uji fungsional akhir harus dilakukan setelah database diimpor ke XAMPP/hosting karena runtime pembuatan ini tidak menyediakan driver `pdo_mysql`.

## Batasan versi akademik

- QRIS hanya mencatat metode pembayaran dan konfirmasi manual; tidak ada payment gateway.
- PDF dihasilkan melalui fitur cetak browser → Save as PDF. Excel diekspor dalam format Spreadsheet XML `.xls` tanpa dependensi Composer.
- Belum mencakup multi-cabang, pajak/discount kompleks, pembelian bahan baku, sinkronisasi pembayaran, atau integrasi akuntansi.
