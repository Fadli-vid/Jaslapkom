<div class="u-container">
  <div class="u-page-head">
    <div>
      <div class="u-breadcrumb"><a href="<?= e(url('/')) ?>">Beranda</a> / Detail Pesanan</div>
      <h1 class="u-page-title">Detail Pesanan</h1>
      <p class="u-page-subtitle">Pantau proses servis dan informasi barang Anda.</p>
    </div>
    <div class="u-section-actions">
      <a href="<?= e(url('/')) ?>" class="u-btn u-btn-outline">&larr; Kembali</a>
      <a href="<?= e(url('/cetak/invoice?invoice=' . urlencode((string) $data->invoice))) ?>" target="_blank" class="u-btn u-btn-primary">
        Cetak Nota
      </a>
    </div>
  </div>

  <?php require BASE_PATH . '/views/partials/user_flash.php'; ?>

  <div class="u-detail-grid-order">
    <!-- Panel Kiri: Informasi Status Barang -->
    <div class="u-panel">
      <div class="u-panel-header">
        <h2 class="u-panel-title">Informasi Status Barang</h2>
      </div>
      <div class="u-panel-stack">
        <div class="u-info-tile">
          <div class="u-info-label">No. Invoice</div>
          <div class="u-info-value"><?= e($data->invoice) ?></div>
        </div>
        <div class="u-info-tile">
          <div class="u-info-label">Nama Pelanggan</div>
          <div class="u-info-value"><?= e($data->nama_pemilik) ?></div>
        </div>
        <div class="u-info-tile u-info-tile--row">
          <div class="u-info-value" style="font-weight:500;">Status</div>
          <span class="u-status-badge-dark"><?= e($data->status) ?></span>
        </div>
        <div class="u-info-tile">
          <div class="u-info-label">Estimasi Pengerjaan</div>
          <div class="u-info-value"><?= e($data->estimasi ?: 'Menunggu pemeriksaan teknisi') ?></div>
        </div>
        <div class="u-price-box">
          <div>
            <span class="u-price-box-label">Total Biaya</span>
            <span class="u-price-box-value">Rp<?= number_format((int) $data->biaya, 0, ',', '.') ?></span>
          </div>
        </div>
      </div>
    </div>

    <!-- Panel Kanan: Identitas Barang -->
    <div class="u-panel">
      <div class="u-panel-header">
        <h2 class="u-panel-title">Identitas Barang</h2>
      </div>
      <div class="u-panel-stack">
        <div class="u-info-tile">
          <div class="u-info-label">Nama Barang</div>
          <div class="u-info-value"><?= e($data->nama_barang) ?></div>
        </div>
        <div class="u-info-tile">
          <div class="u-info-label">Keluhan</div>
          <div class="u-info-value"><?= e($data->keluhan) ?></div>
        </div>
        <div class="u-info-tile">
          <div class="u-info-label">Kelengkapan</div>
          <div class="u-info-value"><?= e($data->kelengkapan) ?></div>
        </div>
        <div class="u-info-tile">
          <div class="u-info-label">Keterangan</div>
          <div class="u-info-value u-info-value--prose"><?= e($data->keterangan ?: '-') ?></div>
        </div>
      </div>
    </div>
  </div>
</div>
