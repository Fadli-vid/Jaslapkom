<div class="u-container">
  <div class="u-page-head">
    <div>
      <div class="u-breadcrumb">
        <a href="<?= e(url(!empty($isFinished) ? '/transaksi/selesai' : '/transaksi')) ?>">
          <?= !empty($isFinished) ? 'Transaksi Selesai' : 'Transaksi Aktif' ?>
        </a> / Detail Transaksi
      </div>
      <h1 class="u-page-title">Detail Transaksi — <?= e($data->invoice) ?></h1>
      <p class="u-page-subtitle">Informasi status, layanan pilihan pelanggan, rincian biaya, dan identitas perangkat.</p>
    </div>
    <div class="u-section-actions">
      <a href="<?= e(url(!empty($isFinished) ? '/transaksi/selesai' : '/transaksi')) ?>" class="u-btn u-btn-outline">&larr; Kembali</a>
      <a href="<?= e(url('/cetak/invoice?invoice=' . urlencode((string) $data->invoice))) ?>" target="_blank" class="u-btn u-btn-primary">Cetak Nota</a>
    </div>
  </div>

  <div class="u-detail-grid-order">
    <!-- Panel Kiri: Informasi Status & Biaya -->
    <div class="u-panel">
      <div class="u-panel-header">
        <h2 class="u-panel-title">Informasi Status &amp; Biaya</h2>
      </div>
      <div class="u-panel-stack">
        <div class="u-info-tile">
          <div class="u-info-label">No. Invoice</div>
          <div class="u-info-value"><?= e($data->invoice) ?></div>
        </div>
        <div class="u-info-tile u-info-tile--row">
          <div class="u-info-value" style="font-weight:500;">Status</div>
          <span class="u-status-badge-dark"><?= e($data->status) ?></span>
        </div>
        <div class="u-info-tile">
          <div class="u-info-label">Tanggal Masuk</div>
          <div class="u-info-value"><?= e(date('d/m/Y', strtotime((string) $data->tanggal_masuk))) ?></div>
        </div>
        <?php if (!empty($isFinished)): ?>
          <div class="u-info-tile">
            <div class="u-info-label">Tanggal Keluar &amp; Pengambil</div>
            <div class="u-info-value">
              <?= ($data->tanggal_selesai && $data->tanggal_selesai !== '0000-00-00') ? e(date('d/m/Y', strtotime((string) $data->tanggal_selesai))) : '-' ?>
              &bull; <?= e($data->nama_pengambil ?: '-') ?>
            </div>
          </div>
        <?php endif; ?>
        <div class="u-info-tile">
          <div class="u-info-label">Jenis Layanan</div>
          <div class="u-info-value" style="font-size:18px;">
            <?= !empty($data->nama_layanan) ? e($data->nama_layanan) . ' (Rp' . number_format((int) $data->harga_layanan, 0, ',', '.') . ')' : '-' ?>
          </div>
        </div>
        <div class="u-info-tile">
          <div class="u-info-label">Sparepart</div>
          <div class="u-info-value" style="font-size:18px;">
            <?= (!empty($data->nama_sparepart) && trim((string) $data->nama_sparepart) !== '-') ? e($data->nama_sparepart) . ' (Rp' . number_format((int) $data->harga_sparepart, 0, ',', '.') . ')' : '-' ?>
          </div>
        </div>
        <div class="u-info-tile">
          <div class="u-info-label">Biaya Tambahan</div>
          <div class="u-info-value">Rp<?= number_format((int) ($data->biaya_tambah ?? 0), 0, ',', '.') ?></div>
        </div>
        <div class="u-price-box">
          <div>
            <span class="u-price-box-label">Total Biaya</span>
            <span class="u-price-box-value">Rp<?= number_format((int) $data->biaya, 0, ',', '.') ?></span>
          </div>
        </div>
      </div>
    </div>

    <!-- Panel Kanan: Pemilik & Identitas Barang -->
    <div class="u-panel">
      <div class="u-panel-header">
        <h2 class="u-panel-title">Identitas Pelanggan &amp; Barang</h2>
      </div>
      <div class="u-panel-stack">
        <div class="u-info-tile">
          <div class="u-info-label">Nama Pemilik &amp; No HP</div>
          <div class="u-info-value"><?= e($data->nama_pemilik) ?> &bull; <?= e($data->no_hp) ?></div>
        </div>
        <div class="u-info-tile">
          <div class="u-info-label">Alamat</div>
          <div class="u-info-value" style="font-size:18px;"><?= e($data->alamat) ?></div>
        </div>
        <div class="u-info-tile">
          <div class="u-info-label">Nama Barang &amp; Estimasi</div>
          <div class="u-info-value"><?= e($data->nama_barang) ?> (<?= e($data->estimasi ?: 'Belum ditentukan') ?>)</div>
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
          <div class="u-info-label">Keterangan / Catatan Teknisi</div>
          <div class="u-info-value u-info-value--prose"><?= e($data->keterangan ?: '-') ?></div>
        </div>
      </div>
    </div>
  </div>
</div>
