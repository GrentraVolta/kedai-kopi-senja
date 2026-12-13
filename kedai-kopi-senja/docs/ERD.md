# ERD SenjaPOS

```mermaid
erDiagram
 USERS ||--o{ TRANSAKSI : memproses
 USERS ||--o{ TRANSAKSI : membatalkan
 USERS ||--o{ RIWAYAT_STOK : mencatat
 KATEGORI_MENU ||--o{ MENUS : mengelompokkan
 MENUS ||--o{ DETAIL_TRANSAKSIS : dijual
 TRANSAKSI ||--|{ DETAIL_TRANSAKSIS : berisi
 MENUS ||--o{ RIWAYAT_STOK : memiliki
 TRANSAKSI ||--o{ RIWAYAT_STOK : referensi
```

## Tabel

- `users`: akun Owner/Admin/Kasir.
- `kategori_menu`: kategori produk.
- `menus`: master menu, harga, stok, batas stok minimum, foto, dan status.
- `transaksi`: invoice, kasir, snapshot pelanggan, pembayaran, status, dan metadata pembatalan.
- `detail_transaksis`: item per nota dengan snapshot nama dan harga.
- `riwayat_stok`: ledger stok masuk/keluar/penyesuaian, stok sebelum/sesudah, aktor, alasan, dan transaksi terkait.

## Aturan relasi dan integritas

- Satu kategori memiliki banyak menu; menu tidak dapat menghapus kategori yang masih dipakai.
- Satu transaksi memiliki banyak detail; detail menyimpan nama dan harga saat transaksi terjadi.
- Menu yang sudah direferensikan detail transaksi tidak dapat dihapus.
- Pembatalan tidak menghapus transaksi. Stok dikembalikan dan ledger mencatat aktivitas masuk.
- Seluruh perubahan stok manual dan transaksi dilakukan di dalam transaksi SQL.
- `riwayat_stok.transaksi_id` boleh NULL untuk aktivitas stok manual.
- Tidak ada tabel pelanggan terpisah; nama wajib dan telepon opsional disimpan pada tabel `transaksi`.
