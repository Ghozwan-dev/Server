<?php
$pageTitle = $pageTitle ?? 'SimpleWeb';
$activePage = $activePage ?? 'home';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($pageTitle) ?> - SimpleWeb</title>
  <link rel="stylesheet" href="assets/style.css">
</head>
<body>
  <header class="site-header">
    <div class="container nav-wrap">
      <a href="index.php" class="brand">Simple<span>Web</span></a>
      <nav aria-label="Navigasi utama">
        <ul class="nav-links">
          <li><a href="index.php" class="<?= $activePage === 'home' ? 'active' : '' ?>">Beranda</a></li>
          <li><a href="layanan.php" class="<?= $activePage === 'layanan' ? 'active' : '' ?>">Layanan</a></li>
          <li><a href="kontak.php" class="<?= $activePage === 'kontak' ? 'active' : '' ?>">Kontak</a></li>
        </ul>
      </nav>
    </div>
  </header>
  <main>
