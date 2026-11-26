<?php

declare(strict_types=1);

use App\Models\TransaksiModel;

$statusClass = static function (string $status): string {
    return match ($status) {
        TransaksiModel::STATUS_MENUNGGU => 'u-status-menunggu',
        TransaksiModel::STATUS_DIKERJAKAN => 'u-status-dikerjakan',
        TransaksiModel::STATUS_SIAP_DIAMBIL => 'u-status-siap',
        default => 'u-status-diterima',
    };
};
?>
<div class="u-container">
  <?php if (!empty($gambarList)): ?>
    <section class="u-banner-section">
      <div class="u-carousel" id="uBannerCarousel">
        <div class="u-carousel-track" id="uCarouselTrack">
          <?php foreach ($gambarList as $idx => $g): ?>
            <div class="u-carousel-slide">
              <img src="<?= e(media_url((string) $g->nama_gambar, 'gambar/halaman_utama')) ?>" alt="Banner <?= $idx + 1 ?>" loading="<?= $idx === 0 ? 'eager' : 'lazy' ?>">
            </div>
          <?php endforeach; ?>
        </div>
        <?php if (count($gambarList) > 1): ?>
          <button type="button" class="u-carousel-btn u-carousel-prev" id="uBannerPrev" aria-label="Banner Sebelumnya">&#8249;</button>
          <button type="button" class="u-carousel-btn u-carousel-next" id="uBannerNext" aria-label="Banner Berikutnya">&#8250;</button>
          <div class="u-carousel-dots" id="uBannerDots">
            <?php foreach ($gambarList as $idx => $g): ?>
              <button type="button" class="u-carousel-dot <?= $idx === 0 ? 'is-active' : '' ?>" data-slide="<?= $idx ?>" aria-label="Slide <?= $idx + 1 ?>"></button>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      </div>
    </section>
  <?php endif; ?>

  <?php require BASE_PATH . '/views/partials/user_flash.php'; ?>

  <!-- Section Pesanan Saya (Aktif, maks 5 terlihat + scroll internal) -->
  <section class="u-section">
    <div class="u-section-head">
      <h2 class="u-section-title">Pesanan Saya</h2>
      <div class="u-section-actions">
        <?php if (empty($isGuest)): ?>
          <a href="<?= e(url('/pelanggan/riwayat')) ?>" class="u-btn u-btn-outline">Riwayat Selesai</a>
          <a href="<?= e(url('/pelanggan/pesan')) ?>" class="u-btn u-btn-primary">+ Reservasi Service</a>
        <?php else: ?>
          <a href="<?= e(url('/auth/user')) ?>" class="u-btn u-btn-primary">Login untuk Reservasi</a>
        <?php endif; ?>
      </div>
    </div>

    <?php if (!empty($isGuest)): ?>
      <div class="u-empty-orders">
        <p>Masuk dengan akun pelanggan Anda untuk melihat pesanan aktif dan mengajukan reservasi servis secara online.</p>
        <a href="<?= e(url('/auth/user')) ?>" class="u-btn u-btn-dark">Login Sekarang</a>
      </div>
    <?php elseif (empty($activeOrders)): ?>
      <div class="u-empty-orders">
        <p>Belum ada pesanan servis yang sedang aktif saat ini.</p>
        <a href="<?= e(url('/pelanggan/pesan')) ?>" class="u-btn u-btn-primary">Buat Reservasi Service</a>
      </div>
    <?php else: ?>
      <div class="u-orders-scroll">
        <?php foreach ($activeOrders as $order): ?>
          <a href="<?= e(url('/status?invoice=' . urlencode((string) $order->invoice))) ?>" class="u-order-row">
            <div class="u-order-cell"><?= e($order->invoice) ?></div>
            <div class="u-order-cell u-order-cell--divider" title="<?= e($order->keluhan) ?>">
              <?= e($order->keluhan ?: $order->nama_barang) ?>
            </div>
            <div class="u-order-cell u-order-cell--status">
              <span class="u-status-pill <?= $statusClass((string) $order->status) ?>">
                <?= e($order->status) ?>
              </span>
            </div>
          </a>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </section>

  <!-- Section Cek Invoice -->
  <section class="u-section">
    <div class="u-section-head">
      <h2 class="u-section-title">Cek Invoice</h2>
    </div>
    <form method="post" action="<?= e(url('/status')) ?>" class="u-invoice-form">
      <?= csrf_field() ?>
      <input type="text" name="invoice" class="u-invoice-input" placeholder="Masukkan nomor invoice (contoh: INV-20250623-1)..." required>
      <button type="submit" class="u-invoice-submit">Cek Invoice</button>
    </form>
  </section>

  <!-- Katalog 2 Kolom: Estimasi Biaya Service & Estimasi Biaya Sparepart -->
  <section class="u-catalog-grid">
    <div class="u-catalog-panel">
      <div class="u-catalog-head">
        <h2>Estimasi Biaya Service</h2>
        <span class="u-catalog-count"><?= count($serviceList) ?> layanan</span>
      </div>
      <div class="u-catalog-list">
        <?php foreach ($serviceList as $svc): ?>
          <a href="<?= e(url('/jasa/detail?id=' . (int) $svc->id)) ?>" class="u-service-card">
            <div class="u-service-icon" aria-hidden="true">
              <i class="<?= e(service_icon_class($svc->icon ?? null)) ?>"></i>
            </div>
            <div class="u-service-body">
              <h3 class="u-card-title"><?= e($svc->keterangan) ?></h3>
              <div class="u-service-foot">
                <span class="u-card-price">Rp<?= number_format((int) $svc->harga_jasa, 0, ',', '.') ?></span>
                <?php if (!empty($svc->estimasi_pengerjaan)): ?>
                  <span class="u-card-meta"><i class="ri-time-line" aria-hidden="true"></i> <?= e($svc->estimasi_pengerjaan) ?></span>
                <?php endif; ?>
              </div>
            </div>
            <span class="u-card-chevron" aria-hidden="true"><i class="ri-arrow-right-s-line"></i></span>
          </a>
        <?php endforeach; ?>
      </div>
    </div>

    <div class="u-catalog-panel">
      <div class="u-catalog-head">
        <h2>Estimasi Biaya Sparepart</h2>
        <span class="u-catalog-count"><?= count($sparepartList) ?> produk</span>
      </div>
      <div class="u-catalog-list">
        <?php $fallbackPartUrl = asset('gambar/ui/sparepart_default.png'); ?>
        <?php foreach ($sparepartList as $sp): ?>
          <?php $spImgUrl = media_url((string) ($sp->gambar ?? ''), 'gambar/ui', 'gambar/ui/sparepart_default.png'); ?>
          <a href="<?= e(url('/sparepart/detail?id=' . (int) $sp->id)) ?>" class="u-part-card">
            <div class="u-part-thumb">
              <img src="<?= e($spImgUrl) ?>" alt="<?= e($sp->nama) ?>" loading="lazy" onerror="this.onerror=null;this.src='<?= e($fallbackPartUrl) ?>';">
            </div>
            <div class="u-part-body">
              <div>
                <h3 class="u-card-title"><?= e($sp->nama) ?></h3>
                <p class="u-part-desc"><?= e($sp->deskripsi ?: 'Komponen berkualitas bergaransi dengan pemasangan profesional.') ?></p>
              </div>
              <div class="u-part-foot">
                <span class="u-card-price">Rp<?= number_format((int) $sp->harga, 0, ',', '.') ?></span>
                <?php if (!empty($sp->estimasi_pengerjaan)): ?>
                  <span class="u-card-meta"><i class="ri-time-line" aria-hidden="true"></i> <?= e($sp->estimasi_pengerjaan) ?></span>
                <?php endif; ?>
              </div>
            </div>
          </a>
        <?php endforeach; ?>
      </div>
    </div>
  </section>
</div>

<script>
(function() {
  var track = document.getElementById('uCarouselTrack');
  if (!track) return;
  var slides = track.children;
  if (slides.length <= 1) return;
  var dots = document.querySelectorAll('#uBannerDots .u-carousel-dot');
  var idx = 0;

  function goTo(i) {
    idx = (i + slides.length) % slides.length;
    track.style.transform = 'translateX(-' + (idx * 100) + '%)';
    dots.forEach(function(d, di) {
      d.classList.toggle('is-active', di === idx);
    });
  }

  var prev = document.getElementById('uBannerPrev');
  var next = document.getElementById('uBannerNext');
  if (prev) prev.addEventListener('click', function() { goTo(idx - 1); });
  if (next) next.addEventListener('click', function() { goTo(idx + 1); });
  dots.forEach(function(d) {
    d.addEventListener('click', function() {
      goTo(parseInt(d.getAttribute('data-slide'), 10) || 0);
    });
  });

  setInterval(function() { goTo(idx + 1); }, 6000);
})();
</script>
