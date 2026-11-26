<div class="u-container">
  <div class="u-page-head">
    <div>
      <div class="u-breadcrumb"><a href="<?= e(url('/')) ?>">Beranda</a> / Riwayat Pesanan Selesai</div>
      <h1 class="u-page-title">Riwayat Pesanan Selesai</h1>
      <p class="u-page-subtitle">Daftar pesanan servis yang telah selesai dan diterima.</p>
    </div>
    <div class="u-section-actions">
      <a href="<?= e(url('/')) ?>" class="u-btn u-btn-outline">&larr; Kembali ke Beranda</a>
      <a href="<?= e(url('/pelanggan/pesan')) ?>" class="u-btn u-btn-primary">+ Reservasi Service</a>
    </div>
  </div>

  <?php require BASE_PATH . '/views/partials/user_flash.php'; ?>

  <div class="u-panel" style="margin-bottom: 44px;">
    <?php if (empty($orders)): ?>
      <div class="u-info-tile" style="text-align:center; padding:32px;">
        <div class="u-info-value" style="margin-bottom:6px;">Belum ada riwayat pesanan selesai.</div>
        <div class="u-info-label">
          <?php if (!empty($activeCount)): ?>
            Anda memiliki <b><?= (int) $activeCount ?></b> pesanan aktif yang dapat dipantau di halaman Beranda.
          <?php else: ?>
            Pesanan yang telah selesai dan diterima akan tercatat di sini.
          <?php endif; ?>
        </div>
      </div>
    <?php else: ?>
      <div class="u-history-list" style="margin-bottom:0;">
        <?php foreach ($orders as $row): ?>
          <div class="u-history-card">
            <div>
              <div class="u-info-value"><?= e($row->invoice) ?></div>
              <div class="u-history-meta">
                Masuk: <?= e(date('d-m-Y', strtotime((string) $row->tanggal_masuk))) ?>
                <?php if (!empty($row->tanggal_selesai) && $row->tanggal_selesai !== '0000-00-00'): ?>
                  &bull; Selesai: <?= e(date('d-m-Y', strtotime((string) $row->tanggal_selesai))) ?>
                <?php endif; ?>
              </div>
            </div>
            <div>
              <div class="u-info-value" style="font-size:18px;"><?= e($row->nama_barang) ?></div>
              <div class="u-history-meta"><?= e($row->keluhan) ?></div>
            </div>
            <div>
              <div class="u-info-value">Rp<?= number_format((int) $row->biaya, 0, ',', '.') ?></div>
              <div class="u-history-meta">Status: <b><?= e($row->status) ?></b></div>
            </div>
            <div class="u-section-actions">
              <a href="<?= e(url('/status?invoice=' . urlencode((string) $row->invoice))) ?>" class="u-btn u-btn-outline" style="padding:9px 14px; font-size:14px;">Detail</a>
              <a href="<?= e(url('/cetak/invoice?invoice=' . urlencode((string) $row->invoice))) ?>" target="_blank" class="u-btn u-btn-dark" style="padding:9px 14px; font-size:14px;">Cetak Nota</a>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</div>
