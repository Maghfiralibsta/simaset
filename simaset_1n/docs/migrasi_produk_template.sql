-- OPSIONAL, JANGAN impor tanpa mengisi kedua ID.
-- Pilih ID produk lama dan ID pengguna yang benar berdasarkan data Anda.
-- Ganti NULL dengan bilangan ID yang sesuai. Ulangi untuk tiap produk lama.
-- Contoh: SET @id_produk_lama = 1; SET @id_pengguna_baru = 2;
SET @id_produk_lama = NULL;
SET @id_pengguna_baru = NULL;

INSERT INTO db_simaset_1n.produk (id_produk, nama_produk, harga, stok, id_pengguna)
SELECT p.id_produk, p.nama_produk, p.harga, p.stok, u.id_pengguna
FROM db_simaset.produk p
INNER JOIN db_simaset_1n.pengguna u ON u.id_pengguna = @id_pengguna_baru
WHERE p.id_produk = @id_produk_lama;
-- Jika hasil 0 baris, cek kedua ID. Jangan menghapus data lama.
