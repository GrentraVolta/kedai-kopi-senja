SET FOREIGN_KEY_CHECKS=0;
DROP TABLE IF EXISTS riwayat_stok, detail_transaksis, transaksi, menus, kategori_menu, users;
SET FOREIGN_KEY_CHECKS=1;
CREATE TABLE users (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY, nama VARCHAR(100) NOT NULL,
 username VARCHAR(50) NOT NULL UNIQUE, password_hash VARCHAR(255) NOT NULL,
 role ENUM('owner','admin','kasir') NOT NULL DEFAULT 'kasir', is_active TINYINT(1) NOT NULL DEFAULT 1,
 created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP, updated_at DATETIME NULL ON UPDATE CURRENT_TIMESTAMP,
 INDEX idx_user_role(role,is_active)
) ENGINE=InnoDB;
CREATE TABLE kategori_menu (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY, nama_kategori VARCHAR(50) NOT NULL UNIQUE,
 deskripsi VARCHAR(255) NULL, created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;
CREATE TABLE menus (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY, kategori_id INT UNSIGNED NOT NULL,
 nama_menu VARCHAR(100) NOT NULL, deskripsi TEXT NULL, harga DECIMAL(12,2) UNSIGNED NOT NULL,
 stok INT UNSIGNED NOT NULL DEFAULT 0, stok_minimum INT UNSIGNED NOT NULL DEFAULT 5,
 gambar VARCHAR(255) NULL, status ENUM('tersedia','tidak_tersedia') NOT NULL DEFAULT 'tersedia',
 created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP, updated_at DATETIME NULL ON UPDATE CURRENT_TIMESTAMP,
 CONSTRAINT fk_menu_kategori FOREIGN KEY(kategori_id) REFERENCES kategori_menu(id) ON UPDATE CASCADE ON DELETE RESTRICT,
 INDEX idx_menu_kategori(kategori_id), INDEX idx_menu_stok(stok), INDEX idx_menu_status(status)
) ENGINE=InnoDB;
CREATE TABLE transaksi (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY, no_invoice VARCHAR(30) NOT NULL UNIQUE,
 kasir_id INT UNSIGNED NOT NULL, nama_pelanggan VARCHAR(100) NOT NULL, no_telepon VARCHAR(20) NULL,
 total DECIMAL(12,2) UNSIGNED NOT NULL, metode_pembayaran ENUM('tunai','qris') NOT NULL,
 uang_diterima DECIMAL(12,2) UNSIGNED NULL, kembalian DECIMAL(12,2) UNSIGNED NULL,
 status ENUM('berhasil','dibatalkan') NOT NULL DEFAULT 'berhasil',
 alasan_pembatalan TEXT NULL, dibatalkan_oleh INT UNSIGNED NULL, waktu_pembatalan DATETIME NULL,
 created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
 CONSTRAINT fk_transaksi_kasir FOREIGN KEY(kasir_id) REFERENCES users(id) ON UPDATE CASCADE ON DELETE RESTRICT,
 CONSTRAINT fk_transaksi_pembatal FOREIGN KEY(dibatalkan_oleh) REFERENCES users(id) ON UPDATE CASCADE ON DELETE RESTRICT,
 INDEX idx_transaksi_tanggal(created_at), INDEX idx_transaksi_kasir(kasir_id,created_at), INDEX idx_transaksi_status(status)
) ENGINE=InnoDB;
CREATE TABLE detail_transaksis (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY, transaksi_id INT UNSIGNED NOT NULL, menu_id INT UNSIGNED NOT NULL,
 nama_menu VARCHAR(100) NOT NULL, harga_satuan DECIMAL(12,2) UNSIGNED NOT NULL,
 jumlah INT UNSIGNED NOT NULL, subtotal DECIMAL(12,2) UNSIGNED NOT NULL,
 CONSTRAINT fk_detail_transaksi FOREIGN KEY(transaksi_id) REFERENCES transaksi(id) ON UPDATE CASCADE ON DELETE CASCADE,
 CONSTRAINT fk_detail_menu FOREIGN KEY(menu_id) REFERENCES menus(id) ON UPDATE CASCADE ON DELETE RESTRICT,
 UNIQUE KEY uq_transaksi_menu(transaksi_id,menu_id), INDEX idx_detail_menu(menu_id)
) ENGINE=InnoDB;
CREATE TABLE riwayat_stok (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY, menu_id INT UNSIGNED NOT NULL, user_id INT UNSIGNED NOT NULL,
 jenis_aktivitas ENUM('masuk','keluar','penyesuaian') NOT NULL, jumlah_perubahan INT NOT NULL,
 stok_sebelum INT UNSIGNED NOT NULL, stok_sesudah INT UNSIGNED NOT NULL,
 keterangan VARCHAR(255) NULL, transaksi_id INT UNSIGNED NULL, created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
 CONSTRAINT fk_stok_menu FOREIGN KEY(menu_id) REFERENCES menus(id) ON UPDATE CASCADE ON DELETE RESTRICT,
 CONSTRAINT fk_stok_user FOREIGN KEY(user_id) REFERENCES users(id) ON UPDATE CASCADE ON DELETE RESTRICT,
 CONSTRAINT fk_stok_transaksi FOREIGN KEY(transaksi_id) REFERENCES transaksi(id) ON UPDATE CASCADE ON DELETE SET NULL,
 INDEX idx_stok_menu_tanggal(menu_id,created_at), INDEX idx_stok_jenis( jenis_aktivitas,created_at)
) ENGINE=InnoDB;
INSERT INTO users(nama,username,password_hash,role) VALUES
('Pemilik Kedai','owner','$2y$12$sIu4vjr1B8qWe5rN6hpLyuw9hqea8qKO/CXjSzinf3uma1qIlCZ4q','owner'),
('Admin Operasional','admin','$2y$12$wP15Gr9io23BCYVBR6kQtel3B5wcquIZ4kpCytq/pQVAaomriGKoe','admin'),
('Kasir Senja','kasir','$2y$12$9fddLje39fCxUbxHQ6Rd8e2lLSET3ZJ3qe0d557pW.THCCR/i8tZO','kasir');
INSERT INTO kategori_menu(nama_kategori,deskripsi) VALUES ('Kopi','Minuman berbasis kopi'),('Non-Coffee','Minuman tanpa kopi'),('Tea','Teh dan racikan'),('Makanan','Makanan ringan dan pastry');
INSERT INTO menus(kategori_id,nama_menu,deskripsi,harga,stok,stok_minimum) VALUES
(1,'Senja Latte','Espresso, susu, dan gula aren',28000,35,5),(1,'Aren Latte','Kopi susu gula aren',30000,28,5),(1,'Americano','Espresso dan air',22000,30,5),(1,'Espresso','Single shot espresso',18000,20,5),(2,'Matcha Cloud','Matcha creamy',29000,18,5),(2,'Dark Chocolate','Cokelat pekat',26000,16,5),(4,'Roti Bakar Gula Aren','Roti panggang',18000,12,5),(4,'Butter Croissant','Pastry butter',22000,4,5);
