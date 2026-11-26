<?php

declare(strict_types=1);

use App\Core\Auth;

$namaWeb = $profil->nama_web ?? config('app.name', 'Tekno Jago');
$telepon = (string) ($profil->telepon ?? '');
$alamat = (string) ($profil->alamat ?? '');
$waNomor = preg_replace('/\D/', '', $telepon);
if (str_starts_with($waNomor, '0')) {
    $waNomor = '62' . substr($waNomor, 1);
}
$isPelanggan = Auth::check(Auth::ROLE_PELANGGAN);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($title ?? $namaWeb) ?> | <?= e($namaWeb) ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Anonymous+Pro:wght@700&family=Inder&family=Inter:wght@400;500;600;700&display=swap">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/remixicon@4.5.0/fonts/remixicon.css">
  <link rel="stylesheet" href="<?= e(asset('tampilan/custom/user.css')) ?>">
</head>
<body>
  <div class="u-page-wrapper">
    <?php require BASE_PATH . '/views/partials/demo_banner.php'; ?>
    <header class="u-navbar">
      <div class="u-navbar-inner">
        <a href="<?= e(url('/')) ?>" class="u-brand-link" aria-label="<?= e($namaWeb) ?>">
          <img src="<?= e(asset('gambar/ui/logo_teknojago.png')) ?>" alt="<?= e($namaWeb) ?>" class="u-brand-logo">
        </a>

        <div class="u-nav-actions">
          <?php if ($isPelanggan): ?>
            <button type="button" class="u-profile-trigger" id="uProfileBtn" aria-expanded="false" aria-controls="uProfilePopover">
              <span class="u-profile-icon" aria-hidden="true">
                <svg viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg" width="28" height="28">
                  <circle cx="18" cy="11" r="6.5" stroke="#F8FAFC" stroke-width="3.2"/>
                  <path d="M5 31C5 25.5 9.5 22 18 22C26.5 22 31 25.5 31 31" stroke="#F8FAFC" stroke-width="3.2" stroke-linecap="round"/>
                </svg>
              </span>
              <span>Profil</span>
            </button>

            <div class="u-profile-popover" id="uProfilePopover" role="menu">
              <div class="u-popover-user">
                <strong><?= e(Auth::name(Auth::ROLE_PELANGGAN)) ?></strong>
                ID: <?= e((string) Auth::id(Auth::ROLE_PELANGGAN)) ?>
              </div>
              <a href="<?= e(url('/pelanggan/profil')) ?>" class="u-popover-tile" role="menuitem">
                <img src="<?= e(asset('gambar/ui/icon_edit_identity.svg')) ?>" alt="">
                <span>Ubah Identitas</span>
              </a>
              <a href="<?= e(url('/pelanggan/riwayat')) ?>" class="u-popover-tile" role="menuitem">
                <svg viewBox="0 0 24 24" fill="none" stroke="#0B0E14" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                  <circle cx="12" cy="12" r="9"></circle>
                  <polyline points="12 7 12 12 15.5 14"></polyline>
                </svg>
                <span>Riwayat Selesai</span>
              </a>
              <a href="<?= e(url('/auth/logout?role=pelanggan')) ?>" class="u-popover-tile" role="menuitem">
                <img src="<?= e(asset('gambar/ui/icon_logout.svg')) ?>" alt="">
                <span>Logout</span>
              </a>
            </div>
          <?php else: ?>
            <a href="<?= e(url('/auth/user')) ?>" class="u-btn u-btn-primary">Login</a>
          <?php endif; ?>
        </div>
      </div>
    </header>

    <main class="u-main">
      <?= $content ?? '' ?>
    </main>

    <footer class="u-footer">
      <div class="u-footer-inner">
        <div class="u-footer-address">
          <?= e($alamat) ?><?= $alamat !== '' ? ' | ' : '' ?><?= e($namaWeb) ?>
        </div>
        <?php if ($waNomor !== ''): ?>
          <a href="https://wa.me/<?= e($waNomor) ?>?text=Halo%20saya%20ingin%20bertanya%20tentang%20layanan%20servis" target="_blank" rel="noopener" class="u-btn-wa">
            <img src="<?= e(asset('gambar/ui/icon_whatsapp.svg')) ?>" alt="WhatsApp">
            <span>Hubungi Kami</span>
          </a>
        <?php endif; ?>
      </div>
    </footer>
  </div>

  <script>
  (function() {
    var btn = document.getElementById('uProfileBtn');
    var pop = document.getElementById('uProfilePopover');
    if (btn && pop) {
      btn.addEventListener('click', function(e) {
        e.stopPropagation();
        var open = pop.classList.toggle('is-open');
        btn.setAttribute('aria-expanded', open ? 'true' : 'false');
      });
      document.addEventListener('click', function(e) {
        if (!pop.contains(e.target) && e.target !== btn) {
          pop.classList.remove('is-open');
          btn.setAttribute('aria-expanded', 'false');
        }
      });
    }
  })();
  </script>
</body>
</html>
