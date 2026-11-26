<div class="u-container">
  <div class="u-page-head">
    <div>
      <div class="u-breadcrumb"><a href="<?= e(url('/transaksi/pelanggan')) ?>">Data Pelanggan</a> / Riwayat Servis</div>
      <h1 class="u-page-title">Riwayat Servis Pelanggan</h1>
      <p class="u-page-subtitle">
        Pelanggan: <b><?= e($pelanggan->nama ?? '-') ?></b> (ID: <?= e($pelanggan->id_pelanggan ?? '-') ?>)
      </p>
    </div>
    <div class="u-section-actions">
      <a href="<?= e(url('/transaksi/pelanggan')) ?>" class="u-btn u-btn-outline">&larr; Kembali</a>
    </div>
  </div>

  <div class="u-panel" style="margin-bottom:44px;">
    <div class="p-table-wrap">
      <table class="p-table">
        <thead>
          <tr>
            <th>No.</th>
            <th>No. Invoice</th>
            <th>Tanggal Servis</th>
            <th>Nama Barang</th>
            <th>Keluhan</th>
            <th>Status</th>
            <th>Biaya</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($riwayatList as $i => $row): ?>
            <tr>
              <td><?= $i + 1 ?></td>
              <td><b><?= e($row->invoice) ?></b></td>
              <td><?= e(date('d-m-Y', strtotime((string) $row->tanggal_masuk))) ?></td>
              <td><?= e($row->nama_barang) ?></td>
              <td><?= e($row->keluhan) ?></td>
              <td><span class="p-badge p-badge-dikerjakan"><?= e($row->status) ?></span></td>
              <td><b>Rp<?= number_format((int) $row->biaya, 0, ',', '.') ?></b></td>
            </tr>
          <?php endforeach; ?>
          <?php if (empty($riwayatList)): ?>
            <tr><td colspan="7" style="text-align:center; color:var(--u-muted); padding:28px;">Pelanggan ini belum memiliki riwayat servis.</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
