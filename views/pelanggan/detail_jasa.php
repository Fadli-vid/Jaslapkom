<div class="u-container">
  <div class="u-page-head">
    <div>
      <div class="u-breadcrumb"><a href="<?= e(url('/')) ?>">Beranda</a> / Detail Informasi Jasa</div>
      <h1 class="u-page-title">Detail Informasi Jasa</h1>
      <p class="u-page-subtitle">Ketersediaan dan harga dapat berubah sesuai kondisi.</p>
    </div>
    <div class="u-section-actions">
      <a href="<?= e(url('/')) ?>" class="u-btn u-btn-outline">&larr; Kembali</a>
      <?php if (empty($isGuest)): ?>
        <a href="<?= e(url('/pelanggan/pesan?service_id=' . (int) $item->id)) ?>" class="u-btn u-btn-primary">Reservasi Layanan Ini</a>
      <?php else: ?>
        <a href="<?= e(url('/auth/user')) ?>" class="u-btn u-btn-primary">Login untuk Reservasi</a>
      <?php endif; ?>
    </div>
  </div>

  <div class="u-panel" style="margin-bottom: 44px;">
    <div class="u-panel-stack">
      <div class="u-info-tile">
        <div class="u-info-label">Nama Jasa</div>
        <div class="u-info-value" style="display:flex; align-items:center; gap:14px;">
          <span class="u-service-icon" style="width:46px; height:46px; font-size:22px; border-radius:12px;" aria-hidden="true">
            <i class="<?= e(service_icon_class($item->icon ?? null)) ?>"></i>
          </span>
          <span><?= e($item->keterangan) ?></span>
        </div>
      </div>
      <div class="u-info-tile">
        <div class="u-info-label">Deskripsi</div>
        <div class="u-info-value u-info-value--prose"><?= e($item->deskripsi ?: 'Layanan servis profesional oleh teknisi berpengalaman dengan pemeriksaan menyeluruh.') ?></div>
      </div>
      <div class="u-info-tile">
        <div class="u-info-label">Estimasi Pengerjaan</div>
        <div class="u-info-value"><?= e($item->estimasi_pengerjaan ?: '1–3 hari kerja') ?></div>
      </div>
      <div class="u-price-box">
        <div>
          <span class="u-price-box-label">Harga</span>
          <span class="u-price-box-value">Rp<?= number_format((int) $item->harga_jasa, 0, ',', '.') ?></span>
        </div>
        <?php if (empty($isGuest)): ?>
          <a href="<?= e(url('/pelanggan/pesan?service_id=' . (int) $item->id)) ?>" class="u-btn u-btn-primary">Reservasi Sekarang</a>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>
