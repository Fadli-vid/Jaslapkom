<?php

declare(strict_types=1);

use App\Core\Auth;

$currentPath = parse_url($_SERVER['REQUEST_URI'] ?? '/transaksi', PHP_URL_PATH) ?: '/transaksi';
$isActive = static fn(string $prefix): string => str_starts_with($currentPath, $prefix) ? 'is-active' : '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($title ?? 'Staff') ?> | Portal Staff Tekno Jago</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Anonymous+Pro:wght@700&family=Inder&family=Inter:wght@400;500;600;700&display=swap">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/remixicon@4.5.0/fonts/remixicon.css">
  <link rel="stylesheet" href="<?= e(asset('tampilan/custom/user.css')) ?>">
  <link rel="stylesheet" href="<?= e(asset('tampilan/custom/portal.css')) ?>">
</head>
<body>
  <div class="u-page-wrapper">
    <?php require BASE_PATH . '/views/partials/demo_banner.php'; ?>
    <header class="u-navbar">
      <div class="u-navbar-inner">
        <a href="<?= e(url('/transaksi')) ?>" class="u-brand-link" aria-label="Portal Staff">
          <img src="<?= e(asset('gambar/ui/logo_teknojago.png')) ?>" alt="Tekno Jago" class="u-brand-logo">
          <span class="p-role-badge">Staff</span>
        </a>

        <nav class="p-nav-links" aria-label="Navigasi Staff">
          <a href="<?= e(url('/transaksi')) ?>" class="p-nav-link <?= ($currentPath === '/transaksi' || $isActive('/transaksi/detail')) ? 'is-active' : '' ?>">Transaksi Aktif</a>
          <a href="<?= e(url('/transaksi/selesai')) ?>" class="p-nav-link <?= $isActive('/transaksi/selesai') ?>">Transaksi Selesai</a>
          <a href="<?= e(url('/transaksi/pelanggan')) ?>" class="p-nav-link <?= ($isActive('/transaksi/pelanggan') || $isActive('/transaksi/riwayat')) ? 'is-active' : '' ?>">Pelanggan</a>
        </nav>

        <div class="u-nav-actions">
          <button type="button" class="u-profile-trigger" id="uProfileBtn" aria-expanded="false" aria-controls="uProfilePopover">
            <span class="u-profile-icon" aria-hidden="true">
              <svg viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg" width="26" height="26">
                <circle cx="18" cy="11" r="6.5" stroke="#F8FAFC" stroke-width="3.2"/>
                <path d="M5 31C5 25.5 9.5 22 18 22C26.5 22 31 25.5 31 31" stroke="#F8FAFC" stroke-width="3.2" stroke-linecap="round"/>
              </svg>
            </span>
            <span><?= e(Auth::name(Auth::ROLE_STAFF, 'Staff')) ?></span>
          </button>

          <div class="u-profile-popover" id="uProfilePopover" role="menu">
            <div class="u-popover-user">
              <strong><?= e(Auth::name(Auth::ROLE_STAFF, 'Staff')) ?></strong>
              Role: Staff Teknisi
            </div>
            <a href="<?= e(url('/auth/logout?role=staff')) ?>" class="u-popover-tile" role="menuitem">
              <img src="<?= e(asset('gambar/ui/icon_logout.svg')) ?>" alt="">
              <span>Keluar</span>
            </a>
          </div>
        </div>
      </div>
    </header>

    <main class="u-main">
      <?= $content ?? '' ?>
    </main>

    <footer class="u-footer">
      <div class="u-footer-inner">
        <div class="u-footer-address">Sistem Pelayanan Service Laptop &amp; Komputer &bull; Portal Staff</div>
        <div style="font-size:15px; color:var(--u-muted); font-weight:600;">Tekno Jago</div>
      </div>
    </footer>
  </div>

  <script src="<?= e(asset('tampilan/custom/portal.js')) ?>"></script>
</body>
</html>
