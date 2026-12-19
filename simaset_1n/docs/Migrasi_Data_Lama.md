# Migrasi opsional, tanpa menghapus database lama

Migrasi hanya diperlukan jika Anda ingin membawa data dari versi sebelumnya (db_simaset). Database baru db_simaset_1n wajib memiliki pendaftar untuk setiap produk. Karena data lama tidak menyimpan id_pengguna, pendaftar tidak bisa diputuskan otomatis.

## 1. Backup
Buka phpMyAdmin, klik database db_simaset, pilih Export > Quick > SQL > Go. Simpan file hasil ekspor. Jangan menghapus database lama.

## 2. Buat skema baru
Impor database.sql dari root proyek. Buat database baru sebelum menyalin data. Pastikan tabel tujuan masih kosong dan Anda belum menambahkan data secara manual.

## 3. Salin pengguna lama
Impor docs/migrasi_pengguna.sql satu kali dari halaman server phpMyAdmin. File menyalin ID, nama, dan email lama apa adanya. Tidak menghapus data lama. Apabila muncul error duplikat, hentikan dan periksa tabel tujuan; jangan menghapus tabel untuk mengatasi error.

## 4. Tentukan pendaftar setiap produk lama
Pada database lama, buka tabel produk > Browse. Pada database baru buka tabel pengguna > Browse. Catat ID produk serta ID pengguna yang memang mendaftarkan produk tersebut.

Pilih salah satu:
- **Mudah:** di aplikasi baru, tambah produk sesuai nama, harga, stok lama dan pilih pengguna yang benar. ID produk akan dibuat otomatis.
- **Pertahankan ID produk lama:** gunakan SQL pada docs/migrasi_produk_template.sql sebagai contoh. Buka tab SQL dan salin kode. Ganti kedua nilai NULL dengan ID yang dipilih, lalu jalankan. Ulangi untuk tiap produk. ID pengguna harus sudah ada di database baru. Jika baris tidak ditemukan atau ID pengguna tidak valid, tidak ada produk yang tersalin. Jangan mengimpor template tanpa mengisi ID. Jika terjadi duplicate primary key, cek produk yang sudah tersalin, jangan menghapus data lama.

## 5. Verifikasi
Bandingkan tabel kedua database, periksa jumlah pengguna dan produk, serta pastikan produk baru terhubung dengan pengguna yang sesuai. Database lama tetap tersedia untuk rollback; akses kembali folder simaset lama jika diperlukan.
