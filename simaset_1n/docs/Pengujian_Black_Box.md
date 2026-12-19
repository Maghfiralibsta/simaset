# Pengujian Black Box SIMASET

Isi kolom hasil aktual dan status setelah Anda benar-benar menguji aplikasi. Jangan mengisi status PASS sebelum dibuktikan. Simpan screenshot aplikasi, SweetAlert, dan database untuk laporan.

| No | Modul | Skenario | Hasil yang diharapkan | Hasil aktual | Status |
|---|---|---|---|---|---|
| 1 | Pengguna | Wawan dan Wawan@Ipwija.ac.id | Data tersimpan; SweetAlert sukses | | |
| 2 | Pengguna | Nama kosong | Input ditolak, data tidak tersimpan | | |
| 3 | Pengguna | Email Wawan@ipwija | Input ditolak | | |
| 4 | Pengguna | Email yang sudah terdaftar | SweetAlert gagal, tidak ada duplikat | | |
| 5 | Produk | Macbook Pro 1 Tb, harga 10000000, stok 5, pilih pengguna yang terdaftar | Tersimpan; SweetAlert sukses | | |
| 6 | Produk | Harga Sepuluh Ribu | Input ditolak | | |
| 7 | Produk | Stok -1 | Input ditolak | | |
| 8 | Umum | Buka index.php | Kedua tabel tampil | | |
| 9 | Umum | Database tabel masih kosong | Pesan Tidak ada data tampil | | |
| 10 | Umum | Tampilan ukuran ponsel | Tabel responsif dan tombol masih dapat digunakan | | |
| 11 | Pengguna | Edit nama menjadi Budi Santoso | Data terbarui; SweetAlert sukses | | |
| 12 | Produk | Edit stok menjadi -1 | Input ditolak dan data lama tidak berubah | | |
| 13 | Umum | Form edit kemudian Batal | Data lama tidak berubah | | |
| 14 | Umum | Klik Hapus kemudian Batal | Dialog SweetAlert2 tampil; data tetap ada | | |
| 15 | Umum | Klik Hapus produk/pengguna tanpa produk kemudian Ya, Hapus! | Data terhapus; SweetAlert sukses | | |
| 16 | Keamanan | Nama berupa string SQL Injection yang disebut di SRS | Diproses sebagai literal; query lain dan data lain tidak terpengaruh | | |
| 17 | Keamanan | Buka delete.php langsung | Redirect dan pemberitahuan error, tidak ada penghapusan | | |
| 18 | Keamanan | Buka update_pengguna.php?id=99999 saat ID tidak ada | Redirect dan pemberitahuan error | | |
| 19 | Keamanan | Kirim formulir tanpa token CSRF valid | HTTP 403, tidak ada perubahan | | |
| 20 | Kinerja | Jalankan tests/integration.php | Durasi setiap prepare + execute CRUD terukur < 1000 ms | | |
| 21 | Relasi | Tambah dua produk menggunakan pengguna yang sama | Kedua produk tersimpan dengan id_pengguna sama; jumlah produk pengguna 2 | | |
| 22 | Relasi | Tambah produk tanpa memilih pengguna | Input ditolak; tidak ada produk yatim | | |
| 23 | Relasi | Kirim id_pengguna yang tidak terdaftar | Validasi/constraint FK menolak | | |
| 24 | Relasi | Edit produk dan pilih pengguna lain | Nama pendaftar dan jumlah produk kedua pengguna diperbarui | | |
| 25 | Relasi | Hapus pengguna yang masih memiliki produk | Notifikasi gagal; pengguna dan produk tetap tersimpan | | |
| 26 | Relasi | Hapus pengguna setelah seluruh produk dialihkan/dihapus | Pengguna berhasil dihapus | | |
| 27 | Relasi | Periksa SHOW CREATE TABLE produk | FK NOT NULL dan ON DELETE RESTRICT tersedia | | |

## Pengujian unit dan integrasi

```powershell
& "C:\xampp\php\php.exe" tests/unit.php
```

Untuk integrasi, impor tests/database_test.sql ke MySQL terlebih dahulu. Database pengujian db_simaset_1n_test terpisah dari db_simaset_1n.

```powershell
$env:DB_NAME = "db_simaset_1n_test"
& "C:\xampp\php\php.exe" tests/integration.php
Remove-Item Env:DB_NAME
```

Jika menggunakan terminal CMD: gunakan `set DB_NAME=db_simaset_1n_test`, jalankan skrip, lalu `set DB_NAME=`.

Simpan keluaran dari terminal sebagai bukti. Pengukuran dalam model mengukur waktu prepare + execute (milidetik), bukan total waktu memuat halaman atau CDN. Uji waktu halaman secara terpisah menggunakan tab Network di browser.
