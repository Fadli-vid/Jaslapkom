<?php

declare(strict_types=1);

$fallbackPartUrl = asset('gambar/ui/sparepart_default.png');
$spImgUrl = media_url((string) ($item->gambar ?? ''), 'gambar/ui', 'gambar/ui/sparepart_default.png');
?>
<div class="u-container">
  <div class="u-page-head">
    <div>
      <div class="u-breadcrumb"><a href="<?= e(url('/')) ?>">Beranda</a> / Detail Informasi Sparepart</div>
      <h1 class="u-page-title">Detail Informasi Sparepart</h1>
      <p class="u-page-subtitle">Ketersediaan dan harga dapat berubah sesuai kondisi.</p>
    </div>
    <div class="u-section-actions">
      <a href="<?= e(url('/')) ?>" class="u-btn u-btn-outline">&larr; Kembali</a>
      <?php if (empty($isGuest)): ?>
        <a href="<?= e(url('/pelanggan/pesan?sparepart_id=' . (int) $item->id)) ?>" class="u-btn u-btn-primary">Reservasi dengan Sparepart Ini</a>
      <?php else: ?>
        <a href="<?= e(url('/auth/user')) ?>" class="u-btn u-btn-primary">Login untuk Reservasi</a>
      <?php endif; ?>
    </div>
  </div>

  <div class="u-detail-grid-part">
    <div class="u-part-hero">
      <img src="<?= e($spImgUrl) ?>" alt="<?= e($item->nama) ?>" onerror="this.onerror=null;this.src='<?= e($fallbackPartUrl) ?>';">
    </div>

    <div class="u-panel">
      <div class="u-panel-stack">
        <div class="u-info-tile">
          <div class="u-info-label">Nama Sparepart</div>
          <div class="u-info-value"><?= e($item->nama) ?></div>
        </div>
        <div class="u-info-tile">
          <div class="u-info-label">Deskripsi</div>
          <div class="u-info-value u-info-value--prose"><?= e($item->deskripsi ?: 'Komponen berkualitas bergaransi resmi termasuk pemasangan dan pengujian stabilitas.') ?></div>
        </div>
        <div class="u-info-tile">
          <div class="u-info-label">Estimasi Pengerjaan</div>
          <div class="u-info-value"><?= e($item->estimasi_pengerjaan ?: '1–2 hari kerja') ?></div>
        </div>
        <div class="u-price-box">
          <div>
            <span class="u-price-box-label">Harga</span>
            <span class="u-price-box-value">Rp<?= number_format((int) $item->harga, 0, ',', '.') ?></span>
          </div>
          <?php if (empty($isGuest)): ?>
            <a href="<?= e(url('/pelanggan/pesan?sparepart_id=' . (int) $item->id)) ?>" class="u-btn u-btn-primary">Reservasi Sekarang</a>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </div>
</div>
