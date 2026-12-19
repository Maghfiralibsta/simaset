# SIMASET 1:N — Sistem Manajemen Multi-Tabel Sederhana

Versi revisi: PHP Native (8.1+), MySQL/MariaDB (InnoDB), Bootstrap 5.3.3, SweetAlert2, OOP, prepared statements, validasi input, CSRF dan CRUD.

## Perubahan kebutuhan

Satu pengguna boleh memiliki nol atau banyak produk; setiap produk wajib didaftarkan oleh tepat satu pengguna. Kolom produk.id_pengguna adalah FK NOT NULL, tidak UNIQUE agar satu pengguna boleh terhubung dengan banyak produk. ON DELETE RESTRICT mencegah penghapusan pengguna yang masih memiliki produk. Pengguna produk dipilih oleh admin pada formulir tambah/edit produk; aplikasi demonstrasi ini belum memiliki modul login atau otorisasi.

Versi 1:N merupakan perubahan terhadap SRS asli yang belum mendefinisikan FK. Sesuaikan SRS, ERD, LRS, class diagram, activity diagram, serta skenario pengujian laporan.

## A. Instalasi Windows dengan XAMPP

1. Jika belum ada, instal VS Code dari https://code.visualstudio.com/ dan XAMPP dari https://www.apachefriends.org/download.html. Gunakan XAMPP PHP minimal 8.1 (PHP 8.2/8.3 dianjurkan). Pastikan ekstensi mysqli dan mysqlnd aktif.
2. Hentikan Laragon atau server lokal lain bila sedang berjalan untuk mencegah konflik port. Buka XAMPP Control Panel, tekan Start pada Apache dan MySQL. Pastikan keduanya Running.
3. Ekstrak ZIP. Salin folder **simaset_1n** ke **C:\xampp\htdocs\simaset_1n**. Jangan menimpa folder simaset lama. Pastikan index.php berada langsung di folder simaset_1n.
4. Buka folder tersebut melalui File > Open Folder pada VS Code.
5. Buka http://localhost/phpmyadmin. Klik ikon Home di pojok kiri atas agar berada pada tingkat server, lalu pilih Import. Pilih **database.sql** dari simaset_1n dan klik Go/Import. Database baru **db_simaset_1n** terbentuk. Database dan folder SIMASET lama tidak dihapus.
6. Periksa panel kiri phpMyAdmin; buka db_simaset_1n (mungkin dikelompokkan di bawah db). Terdapat tabel pengguna dan produk. Menu Structure pada produk menampilkan id_pengguna; Relation view menampilkan fk_produk_pengguna.
7. Konfigurasi default **config/Database.php**: host 127.0.0.1, user root, password kosong, database db_simaset_1n, port 3306. Ubah hanya jika pengaturan lokal berbeda. Variabel lingkungan DB_HOST, DB_USER, DB_PASS, DB_NAME, DB_PORT juga tersedia.
8. Buka http://localhost/simaset_1n/. Jika Apache menggunakan port 8080, buka http://localhost:8080/simaset_1n/ dan phpMyAdmin pada port yang sama. Jangan menggunakan ekstensi Live Server untuk PHP.
9. Bootstrap dan SweetAlert2 terhubung melalui CDN di views/header.php dan views/footer.php. Pastikan internet aktif untuk tampilan dan dialog penuh. Gunakan hanya di komputer lokal untuk demonstrasi; jangan publikasikan tanpa autentikasi dan otorisasi.

## B. Cara menggunakan dan membuktikan hubungan 1:N

- Tambah pengguna: Andi Saputra, andi@example.com. Tambah pengguna lain: Budi, budi@example.com.
- Tambah produk: pilih Andi dari dropdown. Isi Laptop, harga 7500000, stok 10, simpan.
- Tambah produk kedua: pilih Andi lagi. Isi Mouse, harga 150000, stok 20, simpan.
- Dashboard menampilkan jumlah produk 2 untuk Andi, 0 untuk Budi. Kedua produk menampilkan Andi sebagai pendaftar.
- Coba produk tanpa pengguna; input ditolak. Coba hapus Andi; database menolak jika masih memiliki produk.
- Edit salah satu produk dan pilih Budi; jumlah produk tiap pengguna berubah.
- Hapus atau alihkan seluruh produk Andi terlebih dahulu, barulah Andi dapat dihapus.
- **Perhatian:** penghapusan produk bersifat permanen; periksa pilihan konfirmasi sebelum menghapus.

## C. Migrasi opsional dari SIMASET versi lama

Instalasi baru tidak mengubah data lama. Jika data lama perlu disalin, ekspor/backup db_simaset dahulu. Lakukan migrasi sebelum mengisi database baru secara manual. Lihat **docs/Migrasi_Data_Lama.md** untuk proses yang tidak menebak siapa pendaftar produk.

## D. Struktur utama

- database.sql — skema baru 1:N.
- index.php — dashboard, jumlah produk per pengguna (LEFT JOIN dan COUNT), serta nama pendaftar produk (INNER JOIN).
- config/Database.php — koneksi database.
- models/Model.php — kelas abstrak CRUD dan eksekusi prepared statement.
- models/Pengguna.php — CRUD pengguna, jumlah produk, pengecekan email unik.
- models/Produk.php — CRUD produk termasuk id_pengguna, validasi ID pengguna, query JOIN.
- includes/form_data.php — formulir tambah/edit, dropdown pengguna, validasi server.
- delete.php — POST dan CSRF; penanganan kesalahan FK untuk pengguna yang masih memiliki produk.
- views/header.php dan footer.php — Bootstrap 5 serta SweetAlert2.
- tests/ — pengujian unit dan integrasi pada database terpisah.
- docs/ — checklist pengujian dan migrasi.

## E. Pengujian melalui terminal Visual Studio Code

Pastikan folder proyek simaset_1n terbuka, Apache dan MySQL berjalan. Gunakan terminal PowerShell dan jalankan dari root proyek:
```powershell
& "C:\xampp\php\php.exe" -v
& "C:\xampp\php\php.exe" tests/unit.php
```
Untuk integrasi, impor tests/database_test.sql melalui phpMyAdmin. Database pengujian **db_simaset_1n_test**, bukan database utama. Jalankan:
```powershell
$env:DB_NAME = "db_simaset_1n_test"
& "C:\xampp\php\php.exe" tests/integration.php
Remove-Item Env:DB_NAME
```
Skrip hanya membuat dan membersihkan data pengujian pada database yang ditentukan. Isi hasil aktual di docs/Pengujian_Black_Box.md setelah uji nyata.

## F. Pemeriksaan relasi dengan phpMyAdmin

Pilih database db_simaset_1n dan tab SQL:
```sql
SHOW CREATE TABLE produk;
```
Hasil perlu memuat FOREIGN KEY (id_pengguna) REFERENCES pengguna (id_pengguna) dan ON DELETE RESTRICT.

```sql
SELECT u.id_pengguna, u.nama, COUNT(p.id_produk) AS jumlah_produk
FROM pengguna u
LEFT JOIN produk p ON p.id_pengguna = u.id_pengguna
GROUP BY u.id_pengguna, u.nama
ORDER BY u.id_pengguna;

SELECT p.id_produk, p.nama_produk, p.id_pengguna,
       u.nama AS nama_pengguna, p.harga, p.stok
FROM produk p
JOIN pengguna u ON u.id_pengguna = p.id_pengguna
ORDER BY p.id_produk;
```

## G. Jika muncul error

- 404: pastikan nama folder simaset_1n benar dan index.php berada langsung di dalamnya.
- Unknown database: impor database.sql, bukan database lama.
- MySQL tidak bisa start: cek konflik port, jangan hapus folder data XAMPP.
- 500/koneksi gagal: cek config/Database.php, aktifkan MySQL, konfirmasi PHP 8.1+ dan ekstensi mysqli.
- Bootstrap/SweetAlert2 tidak muncul: cek CDN dan jaringan. Jangan menambahkan link CSS ganda.
- Data lama tidak muncul: wajar, versi baru memakai database berbeda. Ikuti dokumen migrasi jika ingin menyalin.

Untuk melihat aturan FK secara eksplisit:
```sql
SELECT CONSTRAINT_NAME, UPDATE_RULE, DELETE_RULE
FROM information_schema.REFERENTIAL_CONSTRAINTS
WHERE CONSTRAINT_SCHEMA = 'db_simaset_1n'
  AND TABLE_NAME = 'produk';
```
