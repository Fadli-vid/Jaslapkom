<div class="u-container">
  <div class="u-page-head">
    <div>
      <div class="u-breadcrumb"><a href="<?= e(url('/')) ?>">Beranda</a> / Tidak Ditemukan</div>
      <h1 class="u-page-title">Data Tidak Ditemukan</h1>
      <p class="u-page-subtitle">Nomor invoice atau informasi yang Anda cari tidak tersedia.</p>
    </div>
  </div>

  <div class="u-panel" style="margin-bottom: 44px;">
    <div class="u-info-tile" style="padding: 28px;">
      <div class="u-info-value" style="margin-bottom: 10px;">
        Invoice <?= isset($invoice) ? '"' . e($invoice) . '" ' : '' ?>tidak ditemukan.
      </div>
      <p class="u-info-label" style="margin-bottom: 20px;">
        Pastikan nomor invoice yang Anda masukkan sesuai dengan yang tertera pada nota transaksi Anda.
      </p>
      <a href="<?= e(url('/')) ?>" class="u-btn u-btn-primary">&larr; Kembali ke Beranda</a>
    </div>
  </div>
</div>
