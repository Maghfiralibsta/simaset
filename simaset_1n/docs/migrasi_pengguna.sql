-- OPSIONAL: jalankan setelah database.sql diimpor.
-- Hanya untuk database tujuan baru yang tabel penggunanya masih kosong.
-- Tidak ada penghapusan/perubahan pada database lama.
INSERT INTO db_simaset_1n.pengguna (id_pengguna, nama, email)
SELECT id_pengguna, nama, email FROM db_simaset.pengguna;
