-- SIMASET 1:N — instalasi baru, tidak menyentuh database lama db_simaset.
CREATE DATABASE IF NOT EXISTS db_simaset_1n_test
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE db_simaset_1n_test;

CREATE TABLE IF NOT EXISTS pengguna (
  id_pengguna INT NOT NULL AUTO_INCREMENT,
  nama VARCHAR(100) NOT NULL,
  email VARCHAR(100) NOT NULL,
  PRIMARY KEY (id_pengguna),
  UNIQUE KEY uq_pengguna_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS produk (
  id_produk INT NOT NULL AUTO_INCREMENT,
  nama_produk VARCHAR(100) NOT NULL,
  harga INT NOT NULL,
  stok INT NOT NULL,
  id_pengguna INT NOT NULL,
  PRIMARY KEY (id_produk),
  KEY idx_produk_pengguna (id_pengguna),
  CONSTRAINT fk_produk_pengguna FOREIGN KEY (id_pengguna)
    REFERENCES pengguna (id_pengguna)
    ON UPDATE RESTRICT ON DELETE RESTRICT,
  CONSTRAINT chk_produk_harga CHECK (harga >= 0),
  CONSTRAINT chk_produk_stok CHECK (stok >= 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
