<?php

declare(strict_types=1);

if (!is_demo_mode()) {
    return;
}
?>
<div class="u-demo-banner" role="status">
  <div class="u-demo-banner-inner">
    <span class="u-demo-banner-text">
      <i class="ri-information-line" aria-hidden="true"></i>
      <strong>Mode Demo Portofolio</strong> &mdash; Anda bebas menjelajahi seluruh fitur, namun perubahan data tidak disimpan ke server.
    </span>
    <div class="u-demo-banner-links">
      <a href="<?= e(url('/')) ?>">Beranda User</a>
      <a href="<?= e(url('/auth/staff')) ?>">Portal Admin / Staff</a>
    </div>
  </div>
</div>
