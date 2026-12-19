<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($pageTitle ?? 'Dashboard') ?> | SIMASET</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark app-navbar">
  <div class="container">
    <a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="index.php"><span class="brand-mark">S</span> SIMASET</a>
    <div class="d-flex gap-3 ms-auto">
      <a class="nav-link text-white" href="index.php#pengguna">Pengguna</a>
      <a class="nav-link text-white" href="index.php#produk">Produk</a>
    </div>
  </div>
</nav>
