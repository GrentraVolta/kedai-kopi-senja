# Checklist Pengujian SenjaPOS

## A. Instalasi dan autentikasi
- [ ] Import `database/schema.sql` ke database kosong.
- [ ] Login Owner, Admin, Kasir menggunakan akun demo.
- [ ] Login salah ditolak dan sesi login diregenerasi.
- [ ] Logout mengakhiri sesi.
- [ ] Akses halaman/aksi tanpa role yang sesuai ditolak.
- [ ] Ubah password melalui Profil & Keamanan; password lama tidak lagi berlaku.

## B. Pengguna dan akses
- [ ] Owner dapat membuat, mengubah, dan menonaktifkan akun.
- [ ] Admin dapat mengelola akun non-Owner.
- [ ] Admin tidak dapat melihat, mengedit, menonaktifkan, atau membuat akun Owner.
- [ ] Kasir tidak dapat membuka manajemen pengguna.

## C. Menu, kategori, dan stok
- [ ] Owner/Admin dapat membuat dan mengubah menu.
- [ ] Foto JPG/PNG/WEBP di bawah 2 MB diterima; file lain/lebih besar ditolak.
- [ ] Kategori yang masih digunakan tidak dapat dihapus.
- [ ] Menu yang telah memiliki transaksi tidak dapat dihapus.
- [ ] Stok masuk menambah stok dan membuat ledger.
- [ ] Stok keluar mengurangi stok dan tidak boleh menghasilkan stok negatif.
- [ ] Penyesuaian menetapkan stok akhir dan menyimpan delta.
- [ ] Batas stok minimum dapat diubah dan dashboard/menu memberi penanda stok rendah.

## D. Transaksi dan pembayaran
- [ ] Nama pelanggan wajib; nomor telepon boleh kosong.
- [ ] Satu nota dapat memuat beberapa menu.
- [ ] Harga/subtotal/total dihitung di browser dan dihitung ulang di server.
- [ ] Menu yang sama digabungkan oleh server.
- [ ] Jika satu item melebihi stok, seluruh transaksi rollback dan stok tidak berubah.
- [ ] Pembayaran tunai memvalidasi uang diterima dan menghitung kembalian.
- [ ] QRIS tersimpan sebagai metode QRIS dengan konfirmasi manual.
- [ ] Header, detail, pengurangan stok, dan ledger tersimpan konsisten.
- [ ] Nota mempertahankan snapshot nama/harga walau data menu berubah.

## E. Riwayat, nota, dan pembatalan
- [ ] Owner/Admin melihat seluruh transaksi.
- [ ] Kasir hanya melihat transaksi miliknya.
- [ ] Nota dapat dicetak atau disimpan sebagai PDF.
- [ ] Hanya Admin dapat membatalkan transaksi.
- [ ] Alasan pembatalan wajib diisi.
- [ ] Pembatalan tidak menghapus transaksi; stok dikembalikan dan ledger bertambah.
- [ ] Transaksi yang sudah dibatalkan tidak dapat dibatalkan ulang.

## F. Laporan dan ekspor
- [ ] Laporan menghitung transaksi berhasil saja.
- [ ] Filter tanggal mengubah rekap omzet, jumlah transaksi, rata-rata, dan produk terlaris.
- [ ] Ekspor Excel menghasilkan file `.xls` yang dapat dibuka di Excel/LibreOffice.
- [ ] Cetak laporan dapat disimpan sebagai PDF dari browser.
- [ ] Kasir tidak dapat mengakses laporan.

## G. Deployment
- [ ] Kredensial database hosting benar dan tidak tersimpan di Git.
- [ ] Folder `uploads/menus` dapat ditulisi.
- [ ] HTTPS aktif.
- [ ] Password demo diganti sebelum domain dibagikan.
- [ ] Repository tidak memuat `.env`, backup DB produksi, atau data pelanggan.

**Catatan validasi:** lint PHP tidak menggantikan pengujian fungsional. Jalankan checklist setelah schema diimpor pada MySQL/MariaDB dengan ekstensi PHP `pdo_mysql` aktif.
