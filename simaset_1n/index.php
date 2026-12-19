<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/app.php';

$pageTitle = 'Dashboard';
$notice = ambilFlash();
$dbError = null;
$pengguna = $produk = [];
try {
    $db = new Database();
    $pengguna = (new Pengguna($db))->ambilSemua();
    $produk = (new Produk($db))->ambilSemua();
} catch (Throwable $e) {
    error_log($e->getMessage());
    $dbError = 'Database belum dapat diakses. Pastikan MySQL aktif, database.sql sudah diimpor, dan konfigurasi koneksi benar.';
    $notice = ['icon'=>'error', 'title'=>'Koneksi gagal', 'text'=>$dbError];
}
require __DIR__ . '/views/header.php';
?>
<main class="container py-4 py-lg-5">
  <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
    <div>
      <h1 class="h3 fw-bold mb-1">Dashboard inventori</h1>
      <p class="text-secondary mb-0">Kelola pengguna dan produk yang didaftarkan. Setiap produk terhubung dengan satu pengguna.</p>
    </div>
  </div>
  <?php if ($dbError): ?>
    <div class="alert alert-danger" role="alert"><?= e($dbError) ?></div>
  <?php else: ?>
  <div class="row g-3 mb-4">
    <div class="col-sm-6"><div class="card summary-card p-3"><span class="text-secondary">Total pengguna</span><strong class="fs-2"><?= count($pengguna) ?></strong></div></div>
    <div class="col-sm-6"><div class="card summary-card p-3"><span class="text-secondary">Total produk</span><strong class="fs-2"><?= count($produk) ?></strong></div></div>
  </div>

  <section id="pengguna" class="card data-card mb-4">
    <div class="card-header bg-white py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
      <h2 class="h5 fw-bold mb-0">Manajemen Pengguna</h2>
      <a class="btn btn-primary" href="create_pengguna.php">+ Tambah pengguna</a>
    </div>
    <p class="small text-secondary px-3 mb-1 mt-2 d-md-none">Geser tabel ke kanan untuk melihat semua kolom dan tombol aksi.</p>
    <div class="table-responsive">
      <table class="table table-hover align-middle mb-0">
        <thead><tr><th>ID</th><th>Nama</th><th>Email</th><th>Jumlah produk</th><th class="text-end">Aksi</th></tr></thead>
        <tbody>
        <?php if (!$pengguna): ?><tr><td colspan="5" class="text-center text-secondary py-4">Tidak ada data pengguna.</td></tr><?php endif; ?>
        <?php foreach ($pengguna as $baris): ?>
          <tr>
            <td><?= e($baris['id_pengguna']) ?></td><td class="fw-semibold"><?= e($baris['nama']) ?></td><td><?= e($baris['email']) ?></td><td><span class="badge rounded-pill text-bg-light border"><?= e($baris['jumlah_produk']) ?> produk</span></td>
            <td class="text-end"><div class="d-inline-flex gap-2">
              <a class="btn btn-sm btn-outline-primary" href="update_pengguna.php?id=<?= e($baris['id_pengguna']) ?>">Edit</a>
              <form method="post" action="delete.php" class="delete-form" data-nama="<?= e($baris['nama']) ?>">
                <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
                <input type="hidden" name="table" value="pengguna">
                <input type="hidden" name="id" value="<?= e($baris['id_pengguna']) ?>">
                <button class="btn btn-sm btn-outline-danger" type="submit">Hapus</button>
              </form>
            </div></td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </section>

  <section id="produk" class="card data-card">
    <div class="card-header bg-white py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
      <h2 class="h5 fw-bold mb-0">Manajemen Produk</h2>
      <a class="btn btn-primary" href="create_produk.php">+ Tambah produk</a>
    </div>
    <p class="small text-secondary px-3 mb-1 mt-2 d-md-none">Geser tabel ke kanan untuk melihat semua kolom dan tombol aksi.</p>
    <div class="table-responsive">
      <table class="table table-hover align-middle mb-0">
        <thead><tr><th>ID</th><th>Nama produk</th><th>Harga</th><th>Stok</th><th>Didaftarkan oleh</th><th class="text-end">Aksi</th></tr></thead>
        <tbody>
        <?php if (!$produk): ?><tr><td colspan="6" class="text-center text-secondary py-4">Tidak ada data produk.</td></tr><?php endif; ?>
        <?php foreach ($produk as $baris): ?>
          <tr>
            <td><?= e($baris['id_produk']) ?></td><td class="fw-semibold"><?= e($baris['nama_produk']) ?></td>
            <td>Rp <?= e(number_format((int) $baris['harga'], 0, ',', '.')) ?></td>
            <td><?= e($baris['stok']) ?></td><td><?= e($baris['nama_pengguna']) ?> <span class="text-secondary small">(ID <?= e($baris['id_pengguna']) ?>)</span></td>
            <td class="text-end"><div class="d-inline-flex gap-2">
              <a class="btn btn-sm btn-outline-primary" href="update_produk.php?id=<?= e($baris['id_produk']) ?>">Edit</a>
              <form method="post" action="delete.php" class="delete-form" data-nama="<?= e($baris['nama_produk']) ?>">
                <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
                <input type="hidden" name="table" value="produk">
                <input type="hidden" name="id" value="<?= e($baris['id_produk']) ?>">
                <button class="btn btn-sm btn-outline-danger" type="submit">Hapus</button>
              </form>
            </div></td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </section>
  <?php endif; ?>
</main>
<?php require __DIR__ . '/views/footer.php'; ?>
