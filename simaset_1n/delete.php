<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/app.php';

// Penghapusan hanya melalui POST; akses URL langsung tidak pernah menghapus data.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    flash('error', 'Permintaan tidak valid', 'Penghapusan harus dilakukan melalui tombol Hapus.');
    kembali();
}
if (!csrfSah($_POST['csrf'] ?? null)) {
    halamanError(403, 'Permintaan ditolak', 'Token keamanan tidak valid.');
}
$entitas = is_string($_POST['table'] ?? null) ? $_POST['table'] : '';
$id = Validasi::id($_POST['id'] ?? null);
if (!in_array($entitas, ['pengguna','produk'], true) || $id === null) {
    flash('error', 'Data tidak valid', 'Jenis data atau ID tidak valid.');
    kembali();
}
try {
    $model = modelUntuk($entitas, new Database());
    if ($model->hapus($id)) flash('success', 'Berhasil', 'Data berhasil dihapus.');
    else flash('error', 'Data tidak ditemukan', 'Data mungkin telah dihapus sebelumnya.');
} catch (mysqli_sql_exception $e) {
    error_log($e->getMessage());
    if ($entitas === 'pengguna' && $e->getCode() === 1451) {
        flash('error', 'Pengguna tidak dapat dihapus', 'Pengguna masih memiliki produk terkait. Alihkan produk ke pengguna lain atau hapus produk tersebut terlebih dahulu.');
    } else {
        flash('error', 'Gagal menghapus', 'Data tidak dapat dihapus. Silakan coba kembali.');
    }
} catch (Throwable $e) {
    error_log($e->getMessage());
    flash('error', 'Gagal menghapus', 'Data tidak dapat dihapus. Silakan coba kembali.');
}
kembali($entitas);
