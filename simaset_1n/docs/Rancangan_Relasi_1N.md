# Perubahan rancangan SIMASET (1:N)

ERD konseptual: PENGGUNA (0..N produk) — Mendaftarkan — PRODUK (tepat 1 pengguna). Pada notasi Chen, 1 di sisi PENGGUNA, N di sisi PRODUK; garis ganda di sisi PRODUK jika menggambarkan partisipasi total.

LRS / model data:
* pengguna: id_pengguna (INT PK AUTO_INCREMENT), nama (VARCHAR(100) NOT NULL), email (VARCHAR(100) NOT NULL UNIQUE).
* produk: id_produk (INT PK AUTO_INCREMENT), nama_produk (VARCHAR(100) NOT NULL), harga (INT nonnegatif NOT NULL), stok (INT nonnegatif NOT NULL), id_pengguna (INT FK NOT NULL -> pengguna.id_pengguna, indexed, tidak unik).
* Constraint FK ON DELETE RESTRICT (pengguna dengan produk tidak dapat dihapus) dan ON UPDATE RESTRICT (PK pengguna tidak diubah).

Perubahan kebutuhan fungsional:
1. Form tambah/edit produk wajib memilih pengguna terdaftar.
2. Dashboard produk menampilkan pendaftar; dashboard pengguna menampilkan jumlah produk.
3. Sistem menolak produk tanpa pengguna valid.
4. Sistem menolak penghapusan pengguna yang masih terkait dengan satu atau lebih produk. Produk dapat dialihkan melalui Edit Produk.
5. Aktor tetap admin operator lokal, bukan akun yang login. Jika login per pengguna diperlukan, itu kebutuhan tambahan yang harus dirancang terpisah.

SRS awal tidak mendefinisikan relasi ini. Perbarui SRS, ERD, LRS, class diagram, activity diagram create/update/delete serta kasus pengujiannya untuk konsistensi dengan aplikasi baru.
