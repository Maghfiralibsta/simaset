<?php
declare(strict_types=1);
if (PHP_SAPI !== 'cli') { http_response_code(403); exit('Jalankan pengujian melalui terminal.'); }
require_once __DIR__ . '/../includes/app.php';

if (getenv('DB_NAME') !== 'db_simaset_1n_test') {
    fwrite(STDERR, "STOP: set DB_NAME=db_simaset_1n_test dan impor tests/database_test.sql dahulu.\n");
    exit(1);
}
function cek(bool $benar, string $label): void {
    if (!$benar) throw new RuntimeException("FAIL - $label");
    echo "PASS - $label\n";
}
function cepat(Model $model, string $operasi): void {
    printf("Waktu query %s: %.3f ms\n", $operasi, $model->durasiTerakhirMs());
    cek($model->durasiTerakhirMs() < 1000, "$operasi < 1 detik");
}
$p = $b = null;
$uid = $uid2 = $pid = $pid2 = null;
$exit = 0;
try {
    $db = new Database();
    $p = new Pengguna($db);
    $b = new Produk($db);
    $acak = bin2hex(random_bytes(5));
    $email = "uji-$acak@example.test";
    $payload = "' OR '1'='1 --";
    $p->tambah(['nama'=>$payload, 'email'=>$email]);
    cepat($p, 'INSERT pengguna');
    $uid = (int) $db->getKoneksi()->insert_id;
    cek($p->ambilSatu($uid)['nama'] === $payload, 'SQL injection tersimpan sebagai teks literal');
    cepat($p, 'SELECT pengguna');
    cek($p->emailTerpakai($email), 'Email terdeteksi duplikat');
    cek(!$p->emailTerpakai($email, $uid), 'Email sendiri boleh dipakai saat edit');
    $p->ubah($uid, ['nama'=>'Budi Santoso','email'=>$email]);
    cepat($p, 'UPDATE pengguna');
    cek($p->ambilSatu($uid)['nama'] === 'Budi Santoso', 'Update pengguna');
    $p->tambah(['nama'=>'Pengguna Kedua', 'email'=>"uji-2-$acak@example.test"]);
    $uid2 = (int) $db->getKoneksi()->insert_id;
    $produk = ['nama_produk'=>"Uji-$acak", 'harga'=>'10000000', 'stok'=>'5', 'id_pengguna'=>$uid];
    $b->tambah($produk);
    cepat($b, 'INSERT produk');
    $pid = (int) $db->getKoneksi()->insert_id;
    $b->tambah(array_replace($produk, ['nama_produk'=>"Uji-2-$acak"]));
    $pid2 = (int) $db->getKoneksi()->insert_id;
    cek((int) $b->ambilSatu($pid)['id_pengguna'] === $uid && (int) $b->ambilSatu($pid2)['id_pengguna'] === $uid, 'Satu pengguna mendaftarkan dua produk');
    cepat($b, 'SELECT produk');
    $u = array_values(array_filter($p->ambilSemua(), fn($r) => (int) $r['id_pengguna'] === $uid));
    cek(count($u) === 1 && (int) $u[0]['jumlah_produk'] === 2, 'Jumlah produk per pengguna benar');
    $baris = array_values(array_filter($b->ambilSemua(), fn($r) => (int) $r['id_produk'] === $pid));
    cek(count($baris) === 1 && $baris[0]['nama_pengguna'] === 'Budi Santoso', 'JOIN menampilkan nama pengguna');
    cek($b->validasi(array_replace($produk, ['stok'=>'-1'])) !== null, 'Validasi stok negatif');
    cek($b->validasi(array_replace($produk, ['id_pengguna'=>''])) !== null, 'Pengguna wajib dipilih');
    cek($b->validasi(array_replace($produk, ['id_pengguna'=>'0'])) !== null, 'ID pengguna harus positif');
    try {
        $p->hapus($uid);
        cek(false, 'FK menolak penghapusan pengguna yang masih memiliki produk');
    } catch (mysqli_sql_exception $e) {
        cek($e->getCode() === 1451, 'FK menolak penghapusan pengguna yang masih memiliki produk');
    }
    // Pengguna kedua belum memiliki produk; hapus dan gunakan ID yang sudah tidak ada.
    cek($p->hapus($uid2), 'Pengguna tanpa produk boleh dihapus');
    $idTidakAda = $uid2;
    $uid2 = null;
    try {
        $b->tambah(array_replace($produk, ['id_pengguna'=>$idTidakAda]));
        cek(false, 'Validasi menolak pengguna yang tidak terdaftar');
    } catch (InvalidArgumentException $e) {
        cek(true, 'Validasi menolak pengguna yang tidak terdaftar');
    }
    // Uji langsung DB: constraint mencegah baris yatim meski validasi PHP dilewati.
    try {
        $stmt = $db->getKoneksi()->prepare('INSERT INTO produk (nama_produk, harga, stok, id_pengguna) VALUES (?, ?, ?, ?)');
        $nama = 'Produk yatim'; $harga = 1; $stok = 1;
        try { $stmt->bind_param('siii', $nama, $harga, $stok, $idTidakAda); $stmt->execute(); }
        finally { $stmt->close(); }
        cek(false, 'Database menolak foreign key yang tidak sah');
    } catch (mysqli_sql_exception $e) {
        cek($e->getCode() === 1452, 'Database menolak foreign key yang tidak sah');
    }
    $p->tambah(['nama'=>'Pengguna Ketiga', 'email'=>"uji-3-$acak@example.test"]);
    $uid2 = (int) $db->getKoneksi()->insert_id;
    $b->ubah($pid, array_replace($produk, ['id_pengguna'=>$uid2, 'stok'=>'6']));
    cepat($b, 'UPDATE produk');
    $r = $b->ambilSatu($pid);
    cek((int) $r['id_pengguna'] === $uid2 && (int) $r['stok'] === 6, 'Edit produk dan alihkan pengguna');
    cek($b->hapus($pid2), 'Delete produk kedua');
    cepat($b, 'DELETE produk');
    $pid2 = null;
    cek($p->hapus($uid), 'Pengguna boleh dihapus setelah produk dialihkan/dihapus');
    cepat($p, 'DELETE pengguna');
    $uid = null;
    cek($b->hapus($pid), 'Delete produk pertama');
    $pid = null;
    cek($p->hapus($uid2), 'Delete pengguna terakhir');
    $uid2 = null;
} catch (Throwable $e) {
    fwrite(STDERR, $e->getMessage() . PHP_EOL);
    $exit = 1;
} finally {
    foreach ([$pid, $pid2] as $id) {
        if ($id && $b) { try { $b->hapus($id); } catch (Throwable $e) { fwrite(STDERR, "Cleanup produk gagal.\n"); $exit = 1; } }
    }
    foreach ([$uid, $uid2] as $id) {
        if ($id && $p) { try { $p->hapus($id); } catch (Throwable $e) { fwrite(STDERR, "Cleanup pengguna gagal.\n"); $exit = 1; } }
    }
}
exit($exit);
