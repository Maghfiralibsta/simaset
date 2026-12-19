<?php
declare(strict_types=1);
require_once __DIR__ . '/app.php';

// Controller reusable untuk empat halaman Create/Update.
if (!isset($entitas, $mode) || !in_array($entitas, ['pengguna','produk'], true)
    || !in_array($mode, ['create','update'], true)) {
    halamanError(404, 'Halaman tidak ditemukan', 'Buka formulir dari dashboard.');
}
$isEdit = $mode === 'update';
$isPengguna = $entitas === 'pengguna';
$id = $isEdit ? Validasi::id($_GET['id'] ?? null) : null;
$menyimpan = $_SERVER['REQUEST_METHOD'] === 'POST';
if ($menyimpan && !csrfSah($_POST['csrf'] ?? null)) {
    halamanError(403, 'Permintaan ditolak', 'Token keamanan tidak valid. Silakan buka ulang formulir.');
}
if ($isEdit && $id === null) {
    flash('error', 'ID tidak valid', 'Pilih data yang ingin diubah dari dashboard.');
    kembali($entitas);
}
try {
    $db = new Database();
    $model = modelUntuk($entitas, $db);
    $daftarPengguna = $isPengguna ? [] : (new Pengguna($db))->ambilSemua();
    $data = $isEdit ? $model->ambilSatu($id) : ($isPengguna ? ['nama'=>'', 'email'=>''] : ['nama_produk'=>'', 'harga'=>'', 'stok'=>'', 'id_pengguna'=>'']);
    if ($data === null) {
        flash('error', 'Data tidak ditemukan', 'Data mungkin telah dihapus.');
        kembali($entitas);
    }
} catch (Throwable $e) {
    error_log($e->getMessage());
    halamanError(500, 'Database tidak dapat diakses', 'Periksa koneksi MySQL dan konfigurasi.');
}
$error = null;
$notice = null;
if ($menyimpan) {
    // Bersihkan input menjadi string skalar tanpa spasi luar; jangan merangkai nilai ke SQL.
    $data = $isPengguna
        ? ['nama'=>Validasi::teks($_POST['nama'] ?? ''), 'email'=>Validasi::teks($_POST['email'] ?? '')]
        : ['nama_produk'=>Validasi::teks($_POST['nama_produk'] ?? ''), 'harga'=>Validasi::teks($_POST['harga'] ?? ''), 'stok'=>Validasi::teks($_POST['stok'] ?? ''), 'id_pengguna'=>Validasi::teks($_POST['id_pengguna'] ?? '')];
    $error = $model->validasi($data);
    try {
        if ($error === null && $model instanceof Pengguna && $model->emailTerpakai($data['email'], $id ?? 0)) {
            $error = 'Email sudah terdaftar. Gunakan email yang berbeda.';
        }
        if ($error === null) {
            if ($isEdit) $model->ubah($id, $data);
            else $model->tambah($data);
            flash('success', 'Berhasil', $isEdit ? 'Data berhasil diperbarui.' : 'Data berhasil ditambahkan.');
            kembali($entitas);
        }
    } catch (mysqli_sql_exception $e) {
        error_log($e->getMessage());
        $error = match (true) {
            $isPengguna && $e->getCode() === 1062 => 'Email sudah terdaftar.',
            !$isPengguna && $e->getCode() === 1452 => 'Pengguna yang dipilih tidak tersedia. Muat ulang formulir dan pilih pengguna lain.',
            default => 'Data gagal disimpan. Silakan coba kembali.',
        };
    } catch (InvalidArgumentException $e) {
        $error = $e->getMessage();
    } catch (Throwable $e) {
        error_log($e->getMessage());
        $error = 'Data gagal disimpan. Silakan coba kembali.';
    }
    if ($error !== null) {
        http_response_code(422);
        $notice = ['icon'=>'error', 'title'=>'Validasi gagal', 'text'=>$error];
    }
}
$pageTitle = ($isEdit ? 'Edit ' : 'Tambah ') . ($isPengguna ? 'Pengguna' : 'Produk');
require __DIR__ . '/../views/header.php';
?>
<main class="container py-4 py-lg-5">
  <div class="form-shell">
    <a href="index.php#<?= e($entitas) ?>" class="text-decoration-none small">← Kembali ke dashboard</a>
    <h1 class="h3 fw-bold mt-3 mb-3"><?= e($pageTitle) ?></h1>
    <div class="card data-card p-3 p-md-4">
      <?php if ($error !== null): ?><div class="alert alert-danger" role="alert"><?= e($error) ?></div><?php endif; ?>
      <form method="post">
        <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
        <?php if ($isPengguna): ?>
          <div class="mb-3"><label for="nama" class="form-label">Nama lengkap</label>
            <input id="nama" name="nama" class="form-control" maxlength="100" value="<?= e($data['nama']) ?>" required></div>
          <div class="mb-3"><label for="email" class="form-label">Email</label>
            <input id="email" name="email" type="email" class="form-control" maxlength="100" value="<?= e($data['email']) ?>" required></div>
        <?php else: ?>
          <?php if (!$daftarPengguna): ?>
            <div class="alert alert-warning">Belum ada pengguna. <a href="create_pengguna.php" class="alert-link">Tambahkan pengguna dahulu</a> sebelum mendaftarkan produk.</div>
          <?php endif; ?>
          <div class="mb-3">
            <label for="id_pengguna" class="form-label">Pengguna yang mendaftarkan produk</label>
            <select id="id_pengguna" name="id_pengguna" class="form-select" required>
              <option value="">-- Pilih pengguna --</option>
              <?php foreach ($daftarPengguna as $u): ?>
                <option value="<?= e($u['id_pengguna']) ?>" <?= (string) $data['id_pengguna'] === (string) $u['id_pengguna'] ? 'selected' : '' ?>><?= e($u['nama']) ?> (<?= e($u['email']) ?>)</option>
              <?php endforeach; ?>
            </select>
            <div class="form-text">Satu pengguna dapat mendaftarkan banyak produk. Setiap produk wajib terhubung dengan satu pengguna.</div>
          </div>
          <div class="mb-3"><label for="nama_produk" class="form-label">Nama produk</label>
            <input id="nama_produk" name="nama_produk" class="form-control" maxlength="100" value="<?= e($data['nama_produk']) ?>" required></div>
          <div class="mb-3"><label for="harga" class="form-label">Harga (Rp)</label>
            <input id="harga" name="harga" type="number" min="0" max="2147483647" step="1" class="form-control" value="<?= e($data['harga']) ?>" required></div>
          <div class="mb-3"><label for="stok" class="form-label">Stok</label>
            <input id="stok" name="stok" type="number" min="0" max="2147483647" step="1" class="form-control" value="<?= e($data['stok']) ?>" required></div>
        <?php endif; ?>
        <div class="d-flex gap-2 pt-2">
          <button class="btn btn-primary" type="submit" <?= !$isPengguna && !$daftarPengguna ? 'disabled' : '' ?>><?= $isEdit ? 'Simpan perubahan' : 'Simpan data' ?></button>
          <a class="btn btn-outline-secondary" href="index.php#<?= e($entitas) ?>">Batal</a>
        </div>
      </form>
    </div>
  </div>
</main>
<?php require __DIR__ . '/../views/footer.php'; ?>
