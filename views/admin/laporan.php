<?php

declare(strict_types=1);

use App\Models\TransaksiModel;

$statusFilter = $statusFilter ?? '';
$totalBiaya = (int) ($totalBiaya ?? 0);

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
      <div class="u-breadcrumb"><a href="<?= e(url('/admin')) ?>">Dashboard</a> / Laporan Transaksi</div>
      <h1 class="u-page-title">Data Invoice &amp; Laporan</h1>
      <p class="u-page-subtitle">Pantau transaksi berdasarkan status baku, cetak laporan, atau export ke Excel.</p>
    </div>
    <div class="u-section-actions">
      <button type="button" class="u-btn u-btn-primary" data-modal-open="modalCetakAdmin">Cetak / Export Laporan</button>
    </div>
  </div>

  <div class="p-toolbar">
    <div class="p-filter-tabs">
      <a href="<?= e(url('/admin/laporan')) ?>" class="p-tab <?= $statusFilter === '' ? 'is-active' : '' ?>">Semua</a>
      <?php foreach (TransaksiModel::STATUSES as $st): ?>
        <a href="<?= e(url('/admin/laporan?status=' . urlencode($st))) ?>" class="p-tab <?= $statusFilter === $st ? 'is-active' : '' ?>">
          <?= e($st) ?>
        </a>
      <?php endforeach; ?>
    </div>
    <div class="p-search-box">
      <input type="search" class="p-search-input" placeholder="Cari invoice, pemilik, keluhan..." data-table-search="tblLaporan">
    </div>
  </div>

  <div class="p-summary-bar">
    <span>Total Nilai Transaksi (<?= $statusFilter !== '' ? e($statusFilter) : 'Semua Status' ?>) &bull; <?= count($laporanList) ?> transaksi</span>
    <strong>Rp<?= number_format($totalBiaya, 0, ',', '.') ?></strong>
  </div>

  <div class="u-panel" style="margin-bottom:44px;">
    <div class="p-table-wrap">
      <table id="tblLaporan" class="p-table">
        <thead>
          <tr>
            <th>No.</th>
            <th>No Invoice</th>
            <th>Pemilik</th>
            <th>Tanggal Masuk</th>
            <th>Tanggal Keluar</th>
            <th>Keluhan</th>
            <th>Status</th>
            <th>Biaya</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($laporanList as $i => $row): ?>
            <tr>
              <td><?= $i + 1 ?></td>
              <td><b><?= e($row->invoice) ?></b></td>
              <td><?= e($row->nama_pemilik) ?></td>
              <td><?= e(date('d-m-Y', strtotime((string) $row->tanggal_masuk))) ?></td>
              <td><?= ($row->tanggal_selesai && $row->tanggal_selesai !== '0000-00-00') ? e(date('d-m-Y', strtotime((string) $row->tanggal_selesai))) : '-' ?></td>
              <td><?= e($row->keluhan) ?></td>
              <td><span class="p-badge <?= $badgeClass((string) $row->status) ?>"><?= e($row->status) ?></span></td>
              <td style="white-space:nowrap;"><b>Rp<?= number_format((int) $row->biaya, 0, ',', '.') ?></b></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- Modal Cetak Laporan -->
<div id="modalCetakAdmin" class="p-modal-backdrop" role="dialog" aria-modal="true">
  <div class="p-modal">
    <div class="p-modal-head">
      <h3>Cetak &amp; Export Laporan</h3>
      <button type="button" class="p-modal-close" data-modal-close>&times;</button>
    </div>
    <form method="post" action="<?= e(url('/cetak/laporan')) ?>" target="_blank">
      <?= csrf_field() ?>
      <div class="p-modal-body">
        <div class="u-form-group">
          <label class="u-form-label">Filter Status (Opsional)</label>
          <select name="status" class="u-form-control">
            <option value="">-- Semua Status --</option>
            <?php foreach (TransaksiModel::STATUSES as $st): ?>
              <option value="<?= e($st) ?>" <?= $statusFilter === $st ? 'selected' : '' ?>><?= e($st) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="u-form-group"><label class="u-form-label">Dari Tanggal (Opsional)</label><input type="date" name="tanggal_awal" class="u-form-control"></div>
        <div class="u-form-group"><label class="u-form-label">Sampai Tanggal (Opsional)</label><input type="date" name="tanggal_akhir" class="u-form-control"></div>
      </div>
      <div class="p-modal-foot">
        <a href="<?= e(url('/cetak/excel-laporan' . ($statusFilter !== '' ? '?status=' . urlencode($statusFilter) : ''))) ?>" class="u-btn u-btn-outline">Export Excel</a>
        <button type="submit" class="u-btn u-btn-primary">Cetak Laporan</button>
      </div>
    </form>
  </div>
</div>
