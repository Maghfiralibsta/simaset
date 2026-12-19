<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/Validasi.php';
require_once __DIR__ . '/../models/Model.php';
require_once __DIR__ . '/../models/Pengguna.php';
require_once __DIR__ . '/../models/Produk.php';

// Session hanya menyimpan token CSRF dan notifikasi sekali tampil, bukan login.
if (PHP_SAPI !== 'cli' && session_status() !== PHP_SESSION_ACTIVE) {
    ini_set('session.use_strict_mode', '1');
    session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax', 'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off']);
    session_start();
}

/** Mencegah XSS saat menampilkan teks dari pengguna. */
function e(mixed $nilai): string
{
    return htmlspecialchars((string) $nilai, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** Membuat token sesi untuk formulir yang mengubah data. */
function csrfToken(): string
{
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf'];
}

/** Memeriksa token CSRF dengan perbandingan waktu konstan. */
function csrfSah(mixed $token): bool
{
    return is_string($token) && !empty($_SESSION['csrf']) && hash_equals($_SESSION['csrf'], $token);
}

/** Menyimpan pemberitahuan yang tampil setelah redirect. */
function flash(string $icon, string $judul, string $pesan): void
{
    $_SESSION['flash'] = ['icon'=>$icon, 'title'=>$judul, 'text'=>$pesan];
}

function ambilFlash(): ?array
{
    $flash = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return is_array($flash) ? $flash : null;
}

/** Post/Redirect/Get mencegah pengiriman ulang formulir saat browser di-refresh. */
function kembali(string $entitas = ''): never
{
    $hash = in_array($entitas, ['pengguna', 'produk'], true) ? '#' . $entitas : '';
    header('Location: index.php' . $hash, true, 303);
    exit;
}

/** Daftar tabel yang diperbolehkan; input URL tidak ditempelkan ke query SQL. */
function modelUntuk(string $entitas, Database $db): Model
{
    return match ($entitas) {
        'pengguna' => new Pengguna($db),
        'produk' => new Produk($db),
        default => throw new InvalidArgumentException('Jenis data tidak valid.'),
    };
}

/** Menyajikan kesalahan aplikasi sebagai halaman ringkas, tanpa detail database. */
function halamanError(int $status, string $judul, string $pesan): never
{
    http_response_code($status);
    $pageTitle = $judul;
    $notice = ['icon'=>'error', 'title'=>$judul, 'text'=>$pesan];
    require __DIR__ . '/../views/header.php';
    echo '<main class="container py-5"><div class="card p-4 shadow-sm"><h1 class="h4">' . e($judul) .
         '</h1><p>' . e($pesan) . '</p><a class="btn btn-primary align-self-start" href="index.php">Kembali ke dashboard</a></div></main>';
    require __DIR__ . '/../views/footer.php';
    exit;
}
