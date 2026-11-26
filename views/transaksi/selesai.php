<div class="u-container">
  <div class="u-page-head">
    <div>
      <div class="u-breadcrumb"><a href="<?= e(url('/transaksi')) ?>">Transaksi Aktif</a> / Transaksi Selesai</div>
      <h1 class="u-page-title">Transaksi Selesai (Diterima)</h1>
      <p class="u-page-subtitle">Daftar seluruh transaksi yang telah selesai dan diserahkan ke pelanggan.</p>
    </div>
    <div class="u-section-actions">
      <a class="u-btn u-btn-outline" href="<?= e(url('/transaksi')) ?>">&larr; Transaksi Aktif</a>
    </div>
  </div>

  <div class="u-panel" style="margin-bottom:44px;">
    <div class="p-toolbar">
      <h2 class="u-panel-title" style="font-size:22px;">Arsip Selesai (<?= count($transaksiList) ?> transaksi)</h2>
      <div class="p-search-box">
        <input type="search" class="p-search-input" placeholder="Cari invoice atau nama pengambil..." data-table-search="tblTrxSelesai">
      </div>
    </div>

    <div class="p-table-wrap">
      <table id="tblTrxSelesai" class="p-table">
        <thead>
          <tr>
            <th>No.</th>
            <th>No Invoice</th>
            <th>Tanggal Masuk</th>
            <th>Tanggal Keluar</th>
            <th>Nama Pengambil</th>
            <th>Total Biaya</th>
            <th style="width:185px;">Pilihan</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($transaksiList as $i => $row): ?>
            <tr>
              <td><?= $i + 1 ?></td>
              <td><b><?= e($row->invoice) ?></b></td>
              <td><?= e(date('d-m-Y', strtotime((string) $row->tanggal_masuk))) ?></td>
              <td><?= ($row->tanggal_selesai && $row->tanggal_selesai !== '0000-00-00') ? e(date('d-m-Y', strtotime((string) $row->tanggal_selesai))) : '-' ?></td>
              <td><?= e($row->nama_pengambil ?: '-') ?></td>
              <td><b>Rp<?= number_format((int) $row->biaya, 0, ',', '.') ?></b></td>
              <td>
                <div class="p-actions">
                  <a class="p-btn-sm p-btn-info" href="<?= e(url('/transaksi/detail-selesai?invoice=' . urlencode((string) $row->invoice))) ?>"><i class="ri-eye-line"></i> Detail</a>
                  <a class="p-btn-sm p-btn-teal" target="_blank" href="<?= e(url('/cetak/invoice?invoice=' . urlencode((string) $row->invoice))) ?>"><i class="ri-printer-line"></i> Nota</a>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
          <?php if (empty($transaksiList)): ?>
            <tr><td colspan="7" style="text-align:center; color:var(--u-muted); padding:28px;">Belum ada transaksi yang selesai diterima.</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
