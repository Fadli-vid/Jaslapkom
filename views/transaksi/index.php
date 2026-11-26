<?php

declare(strict_types=1);

use App\Models\TransaksiModel;

$statusFilter = $statusFilter ?? '';
$stats = $stats ?? ['total_aktif' => count($transaksiList), 'menunggu' => 0, 'dikerjakan' => 0, 'siap_diambil' => 0];

$badgeClass = static function (string $status): string {
    return match ($status) {
        TransaksiModel::STATUS_MENUNGGU => 'p-badge-menunggu',
        TransaksiModel::STATUS_DIKERJAKAN => 'p-badge-dikerjakan',
        TransaksiModel::STATUS_SIAP_DIAMBIL => 'p-badge-siap',
        default => 'p-badge-diterima',
    };
};
?>
<div class="u-container">
  <div class="u-page-head">
    <div>
      <div class="u-breadcrumb">Portal Staff / Transaksi Aktif</div>
      <h1 class="u-page-title">Transaksi Servis Aktif</h1>
      <p class="u-page-subtitle">Kelola reservasi masuk, perbarui progres pengerjaan, dan proses serah terima barang.</p>
    </div>
    <div class="u-section-actions">
      <button type="button" class="u-btn u-btn-outline" data-modal-open="modalCetakLaporan">Cetak / Export</button>
      <button type="button" class="u-btn u-btn-primary" data-modal-open="modalTambahTransaksi">+ Tambah Transaksi</button>
    </div>
  </div>

  <?php require BASE_PATH . '/views/partials/user_flash.php'; ?>

  <!-- Cek Resi Cepat -->
  <section class="u-section" style="margin-bottom:22px;">
    <form method="get" action="<?= e(url('/transaksi/detail')) ?>" class="u-invoice-form">
      <input type="text" name="invoice" class="u-invoice-input" placeholder="Cari cepat berdasarkan No Invoice / Resi..." required>
      <button type="submit" class="u-invoice-submit">Cek Resi</button>
    </form>
  </section>

  <!-- Filter Tab 3 Status Aktif + Search -->
  <div class="p-toolbar">
    <div class="p-filter-tabs">
      <a href="<?= e(url('/transaksi')) ?>" class="p-tab <?= $statusFilter === '' ? 'is-active' : '' ?>">
        Semua Aktif <span class="p-tab-count"><?= (int) $stats['total_aktif'] ?></span>
      </a>
      <a href="<?= e(url('/transaksi?status=' . urlencode(TransaksiModel::STATUS_MENUNGGU))) ?>" class="p-tab <?= $statusFilter === TransaksiModel::STATUS_MENUNGGU ? 'is-active' : '' ?>">
        Menunggu <span class="p-tab-count"><?= (int) $stats['menunggu'] ?></span>
      </a>
      <a href="<?= e(url('/transaksi?status=' . urlencode(TransaksiModel::STATUS_DIKERJAKAN))) ?>" class="p-tab <?= $statusFilter === TransaksiModel::STATUS_DIKERJAKAN ? 'is-active' : '' ?>">
        Dikerjakan <span class="p-tab-count"><?= (int) $stats['dikerjakan'] ?></span>
      </a>
      <a href="<?= e(url('/transaksi?status=' . urlencode(TransaksiModel::STATUS_SIAP_DIAMBIL))) ?>" class="p-tab <?= $statusFilter === TransaksiModel::STATUS_SIAP_DIAMBIL ? 'is-active' : '' ?>">
        Selesai (Menunggu Diambil) <span class="p-tab-count"><?= (int) $stats['siap_diambil'] ?></span>
      </a>
    </div>

    <div class="p-search-box">
      <input type="search" class="p-search-input" placeholder="Filter tabel (invoice, pemilik, keluhan)..." data-table-search="tblTrxAktif">
    </div>
  </div>

  <div class="u-panel" style="margin-bottom:44px;">
    <div class="p-table-wrap">
      <table id="tblTrxAktif" class="p-table">
        <thead>
          <tr>
            <th>No.</th>
            <th>No Invoice</th>
            <th>Pemilik &amp; Barang</th>
            <th>Tanggal Masuk</th>
            <th>Status</th>
            <th>Biaya Total</th>
            <th style="width:310px;">Pilihan</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($transaksiList as $i => $row): ?>
            <?php
              $biayaTambah = (int) ($row->biaya_tambah ?? 0);
              $biayaDasar = max(0, (int) $row->biaya - $biayaTambah);
            ?>
            <tr>
              <td><?= $i + 1 ?></td>
              <td style="white-space:nowrap;"><b><?= e($row->invoice) ?></b></td>
              <td>
                <b><?= e($row->nama_pemilik) ?></b>
                <div style="font-size:13px; color:var(--u-muted);"><?= e($row->nama_barang) ?> &bull; <?= e($row->keluhan) ?></div>
              </td>
              <td style="white-space:nowrap;"><?= e(date('d-m-Y', strtotime((string) $row->tanggal_masuk))) ?></td>
              <td><span class="p-badge <?= $badgeClass((string) $row->status) ?>"><?= e($row->status) ?></span></td>
              <td style="white-space:nowrap;"><b>Rp<?= number_format((int) $row->biaya, 0, ',', '.') ?></b></td>
              <td>
                <div class="p-actions">
                  <a class="p-btn-sm p-btn-info" href="<?= e(url('/transaksi/detail?invoice=' . urlencode((string) $row->invoice))) ?>"><i class="ri-eye-line"></i> Detail</a>
                  <a class="p-btn-sm p-btn-teal" target="_blank" href="<?= e(url('/cetak/invoice?invoice=' . urlencode((string) $row->invoice))) ?>"><i class="ri-printer-line"></i> Nota</a>
                  <button type="button" class="p-btn-sm p-btn-primary btn-update-trx"
                    data-modal-open="modalUpdateTransaksi"
                    data-invoice="<?= e($row->invoice) ?>"
                    data-status="<?= e($row->status) ?>"
                    data-biaya_dasar="<?= $biayaDasar ?>"
                    data-biaya_tambah="<?= $biayaTambah ?>"
                    data-keterangan="<?= e($row->keterangan) ?>"
                    data-estimasi="<?= e($row->estimasi) ?>">Update</button>
                  <button type="button" class="p-btn-sm p-btn-warn btn-ambil-trx"
                    data-modal-open="modalAmbilBarang"
                    data-invoice="<?= e($row->invoice) ?>">Serahkan / Ambil</button>
                  <form method="post" action="<?= e(url('/transaksi/hapus')) ?>" style="display:inline;" onsubmit="return confirm('Yakin hapus transaksi ini?')">
                    <?= csrf_field() ?>
                    <input type="hidden" name="invoice" value="<?= e($row->invoice) ?>">
                    <button type="submit" class="p-btn-sm p-btn-danger">Hapus</button>
                  </form>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
          <?php if (empty($transaksiList)): ?>
            <tr><td colspan="7" style="text-align:center; color:var(--u-muted); padding:28px;">Tidak ada transaksi aktif untuk filter ini.</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- Modal Tambah Transaksi -->
<div id="modalTambahTransaksi" class="p-modal-backdrop" role="dialog" aria-modal="true">
  <div class="p-modal p-modal--lg">
    <div class="p-modal-head">
      <h3>Tambah Transaksi Baru</h3>
      <button type="button" class="p-modal-close" data-modal-close>&times;</button>
    </div>
    <form action="<?= e(url('/transaksi/tambah')) ?>" method="post">
      <?= csrf_field() ?>
      <div class="p-modal-body">
        <div class="u-form-grid">
          <div class="u-form-group">
            <label class="u-form-label">Nama Barang</label>
            <select name="nama_barang" class="u-form-control" required>
              <option value="Laptop">Laptop</option>
              <option value="PC">PC</option>
            </select>
          </div>
          <div class="u-form-group">
            <label class="u-form-label">Pilih Pelanggan</label>
            <select class="u-form-control" name="pilih_pelanggan" required>
              <?php foreach ($pelangganList as $p): ?>
                <option value="<?= e($p->id_pelanggan) ?>"><?= e($p->id_pelanggan) ?> | <?= e($p->nama) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="u-form-group">
            <label class="u-form-label">Keluhan</label>
            <input type="text" name="keluhan" class="u-form-control" required>
          </div>
          <div class="u-form-group">
            <label class="u-form-label">Kelengkapan</label>
            <input type="text" name="kelengkapan" class="u-form-control" required>
          </div>
          <div class="u-form-group">
            <label class="u-form-label">Estimasi Pengerjaan</label>
            <select name="estimasi" class="u-form-control" required>
              <option value="">-- Pilih Estimasi --</option>
              <?php for ($d = 1; $d <= 7; $d++): ?>
                <option value="<?= $d ?> Hari"><?= $d ?> Hari</option>
              <?php endfor; ?>
            </select>
          </div>
          <div class="u-form-group">
            <label class="u-form-label">Biaya Tambahan (Rp)</label>
            <input type="number" name="biaya_tambahan" class="u-form-control" value="0" min="0" required>
          </div>
          <div class="u-form-group">
            <label class="u-form-label">Jenis Layanan</label>
            <select class="u-form-control" name="jenis_layanan" required>
              <option value="">-- Pilih Jenis Layanan --</option>
              <?php foreach ($serviceList as $svc): ?>
                <option value="<?= (int) $svc->id ?>"><?= e($svc->keterangan) ?> (Rp<?= number_format((int) $svc->harga_jasa, 0, ',', '.') ?>)</option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="u-form-group">
            <label class="u-form-label">Pilih Sparepart (Opsional)</label>
            <select class="u-form-control" name="pilih_sparepart">
              <option value="">-- Tanpa Sparepart --</option>
              <?php foreach ($sparepartList as $sp): ?>
                <option value="<?= (int) $sp->id ?>"><?= e($sp->nama) ?> (Rp<?= number_format((int) $sp->harga, 0, ',', '.') ?>)</option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="u-form-group u-form-group--full">
            <label class="u-form-label">Keterangan</label>
            <input type="text" name="keterangan" class="u-form-control" required>
          </div>
        </div>
      </div>
      <div class="p-modal-foot">
        <button type="button" class="u-btn u-btn-outline" data-modal-close>Batal</button>
        <button type="submit" class="u-btn u-btn-primary">Simpan Transaksi</button>
      </div>
    </form>
  </div>
</div>

<!-- Modal Update Progres Transaksi (3 Status Aktif + Tanpa Double-Counting Biaya) -->
<div id="modalUpdateTransaksi" class="p-modal-backdrop" role="dialog" aria-modal="true">
  <div class="p-modal">
    <div class="p-modal-head">
      <h3>Update Progres Transaksi</h3>
      <button type="button" class="p-modal-close" data-modal-close>&times;</button>
    </div>
    <form action="<?= e(url('/transaksi/update')) ?>" method="post">
      <?= csrf_field() ?>
      <input type="hidden" name="invoice" id="upd_invoice">
      <div class="p-modal-body">
        <div class="u-form-group">
          <label class="u-form-label">Status Progres</label>
          <select name="status" id="upd_status" class="u-form-control" required>
            <?php foreach (TransaksiModel::ACTIVE_STATUSES as $st): ?>
              <option value="<?= e($st) ?>"><?= e($st) ?></option>
            <?php endforeach; ?>
          </select>
          <span class="u-form-hint">Untuk menandai <b>Selesai (Diterima)</b>, gunakan tombol <b>Serahkan / Ambil</b> agar tanggal selesai &amp; nama pengambil tercatat.</span>
        </div>
        <div class="u-form-grid">
          <div class="u-form-group">
            <label class="u-form-label">Biaya Utama (Rp)</label>
            <input type="number" name="biaya" id="upd_biaya" class="u-form-control" min="0" required>
          </div>
          <div class="u-form-group">
            <label class="u-form-label">Biaya Tambahan (Rp)</label>
            <input type="number" name="biaya_tambah" id="upd_biaya_tambah" class="u-form-control" min="0" value="0" required>
          </div>
        </div>
        <div class="u-price-box" style="margin-bottom:14px;">
          <span class="u-price-box-label">Total Biaya Akhir</span>
          <span class="u-price-box-value" id="upd_total_preview" style="font-size:22px;">Rp0</span>
        </div>
        <div class="u-form-group">
          <label class="u-form-label">Estimasi Pengerjaan</label>
          <input type="text" name="estimasi" id="upd_estimasi" class="u-form-control" placeholder="Contoh: 2 Hari">
        </div>
        <div class="u-form-group">
          <label class="u-form-label">Keterangan / Catatan Teknisi</label>
          <input type="text" name="keterangan" id="upd_keterangan" class="u-form-control">
        </div>
      </div>
      <div class="p-modal-foot">
        <button type="button" class="u-btn u-btn-outline" data-modal-close>Batal</button>
        <button type="submit" class="u-btn u-btn-primary">Simpan Perubahan</button>
      </div>
    </form>
  </div>
</div>

<!-- Modal Serahkan / Ambil Barang -->
<div id="modalAmbilBarang" class="p-modal-backdrop" role="dialog" aria-modal="true">
  <div class="p-modal">
    <div class="p-modal-head">
      <h3>Serah Terima / Pengambilan Barang</h3>
      <button type="button" class="p-modal-close" data-modal-close>&times;</button>
    </div>
    <form action="<?= e(url('/transaksi/ambil')) ?>" method="post">
      <?= csrf_field() ?>
      <input type="hidden" name="invoice" id="ambil_invoice">
      <div class="p-modal-body">
        <p style="margin-top:0; color:var(--u-muted);">Aksi ini otomatis mengubah status menjadi <b>Selesai (Diterima)</b> dan mencatat tanggal selesai hari ini.</p>
        <div class="u-form-group">
          <label class="u-form-label">Nama Pengambil / Penerima</label>
          <input type="text" name="nama_pengambil" class="u-form-control" required>
        </div>
      </div>
      <div class="p-modal-foot">
        <button type="button" class="u-btn u-btn-outline" data-modal-close>Batal</button>
        <button type="submit" class="u-btn u-btn-primary">Konfirmasi Diterima</button>
      </div>
    </form>
  </div>
</div>

<!-- Modal Cetak -->
<div id="modalCetakLaporan" class="p-modal-backdrop" role="dialog" aria-modal="true">
  <div class="p-modal">
    <div class="p-modal-head">
      <h3>Cetak &amp; Export Transaksi</h3>
      <button type="button" class="p-modal-close" data-modal-close>&times;</button>
    </div>
    <form action="<?= e(url('/cetak/transaksi')) ?>" method="post" target="_blank">
      <?= csrf_field() ?>
      <div class="p-modal-body">
        <div class="u-form-group">
          <label class="u-form-label">Filter Status (Opsional)</label>
          <select name="status" class="u-form-control">
            <option value="">-- Semua Status --</option>
            <?php foreach (TransaksiModel::STATUSES as $st): ?>
              <option value="<?= e($st) ?>"><?= e($st) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="u-form-group"><label class="u-form-label">Dari Tanggal (Opsional)</label><input type="date" name="tanggal_awal" class="u-form-control"></div>
        <div class="u-form-group"><label class="u-form-label">Sampai Tanggal (Opsional)</label><input type="date" name="tanggal_akhir" class="u-form-control"></div>
      </div>
      <div class="p-modal-foot">
        <a href="<?= e(url('/cetak/excel-transaksi')) ?>" class="u-btn u-btn-outline">Export Excel</a>
        <button type="submit" class="u-btn u-btn-primary">Cetak Laporan</button>
      </div>
    </form>
  </div>
</div>

<script>
(function() {
  function recalc() {
    var dasar = parseInt(document.getElementById('upd_biaya').value || '0', 10);
    var tambah = parseInt(document.getElementById('upd_biaya_tambah').value || '0', 10);
    document.getElementById('upd_total_preview').textContent = 'Rp' + (Math.max(0, dasar) + Math.max(0, tambah)).toLocaleString('id-ID');
  }
  document.getElementById('upd_biaya').addEventListener('input', recalc);
  document.getElementById('upd_biaya_tambah').addEventListener('input', recalc);

  document.addEventListener('click', function(e) {
    var upd = e.target.closest('.btn-update-trx');
    if (upd) {
      document.getElementById('upd_invoice').value = upd.getAttribute('data-invoice') || '';
      document.getElementById('upd_status').value = upd.getAttribute('data-status') || '';
      document.getElementById('upd_biaya').value = upd.getAttribute('data-biaya_dasar') || '0';
      document.getElementById('upd_biaya_tambah').value = upd.getAttribute('data-biaya_tambah') || '0';
      document.getElementById('upd_keterangan').value = upd.getAttribute('data-keterangan') || '';
      document.getElementById('upd_estimasi').value = upd.getAttribute('data-estimasi') || '';
      recalc();
      return;
    }
    var ambil = e.target.closest('.btn-ambil-trx');
    if (ambil) {
      document.getElementById('ambil_invoice').value = ambil.getAttribute('data-invoice') || '';
    }
  });
})();
</script>
