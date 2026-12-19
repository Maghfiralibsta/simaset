<?php
declare(strict_types=1);
if (PHP_SAPI !== 'cli') { http_response_code(403); exit('Jalankan pengujian melalui terminal.'); }
require_once __DIR__ . '/../includes/Validasi.php';
require_once __DIR__ . '/../models/Model.php';
require_once __DIR__ . '/../models/Produk.php';
// Produk::validasi hanya memeriksa input; tidak membutuhkan koneksi database.
$model = (new ReflectionClass(Produk::class))->newInstanceWithoutConstructor();
$data = ['nama_produk'=>'Mouse', 'harga'=>'150000', 'stok'=>'10', 'id_pengguna'=>'1'];

$tests = [
    'Nama valid' => Validasi::nama('Wawan', 'Nama') === null,
    'Nama kosong' => Validasi::nama('   ', 'Nama') !== null,
    'Nama terlalu panjang' => Validasi::nama(str_repeat('a', 101), 'Nama') !== null,
    'Nama berisi tag HTML' => Validasi::nama('<script>', 'Nama') !== null,
    'Nama dengan apostrof sebagai literal' => Validasi::nama("O'Connor", 'Nama') === null,
    'Email valid' => Validasi::email('Wawan@Ipwija.ac.id') === null,
    'Email salah' => Validasi::email('Wawan@ipwija') !== null,
    'Harga nol valid' => Validasi::angka('0', 'Harga') === null,
    'Harga teks ditolak' => Validasi::angka('Sepuluh Ribu', 'Harga') !== null,
    'Stok negatif ditolak' => Validasi::angka('-1', 'Stok') !== null,
    'Angka pecahan ditolak' => Validasi::angka('1.5', 'Stok') !== null,
    'INT di batas maksimum' => Validasi::angka('2147483647', 'Harga') === null,
    'INT melebihi batas' => Validasi::angka('2147483648', 'Harga') !== null,
    'ID positif' => Validasi::id('1') === 1,
    'ID nol tidak valid' => Validasi::id('0') === null,
    'Input array ditolak' => Validasi::id(['1']) === null,
    'Produk dengan ID pengguna valid' => $model->validasi($data) === null,
    'Produk tanpa pengguna ditolak' => $model->validasi(array_replace($data, ['id_pengguna'=>''])) !== null,
    'Produk dengan ID pengguna negatif ditolak' => $model->validasi(array_replace($data, ['id_pengguna'=>'-1'])) !== null,
    'Produk dengan ID pengguna array ditolak' => $model->validasi(array_replace($data, ['id_pengguna'=>['1']])) !== null,
];
$failed = 0;
foreach ($tests as $name => $passed) {
    echo ($passed ? 'PASS' : 'FAIL') . ' - ' . $name . PHP_EOL;
    if (!$passed) $failed++;
}
echo PHP_EOL . (count($tests) - $failed) . '/' . count($tests) . " lulus." . PHP_EOL;
exit($failed === 0 ? 0 : 1);
