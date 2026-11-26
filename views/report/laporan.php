<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title><?= e($title ?? 'Laporan Transaksi') ?></title>
  <style>
    body { font-family: Arial, sans-serif; margin: 20px; font-size: 13px; }
    h2 { text-align: center; margin-bottom: 4px; }
    table { width: 100%; border-collapse: collapse; margin-top: 12px; }
    th, td { border: 1px solid #000; padding: 6px; text-align: left; }
    th { background: #32b6d1; color: #000; text-align: center; }
    tfoot td { font-weight: bold; background: #f1f5f9; }
    .no-print { margin-bottom: 12px; }
    @media print { .no-print { display: none; } }
  </style>
</head>
<body>
  <div class="no-print">
    <button onclick="window.print()">Cetak Laporan</button>
  </div>
  <h2><?= e($profil->nama_web ?? 'Laporan Transaksi Servis') ?></h2>
  <p>Dicetak pada: <?= e(date('d-m-Y H:i')) ?> oleh <?= e($printer ?? 'Staff') ?>
    <?php if (!empty($statusFilter)): ?>
      | Status: <b><?= e($statusFilter) ?></b>
    <?php endif; ?>
    <?php if (!empty($tglAwal) && !empty($tglAkhir)): ?>
      | Periode: <?= e($tglAwal) ?> s/d <?= e($tglAkhir) ?>
    <?php endif; ?>
  </p>
  <table>
    <thead>
      <tr>
        <th>No</th>
        <th>No Invoice</th>
        <th>Tanggal Masuk</th>
        <th>Tanggal Keluar</th>
        <th>Pemilik</th>
        <th>Keluhan</th>
        <th>Status</th>
        <th>Biaya</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($items as $i => $row): ?>
        <tr>
          <td style="text-align:center;"><?= $i + 1 ?></td>
          <td><?= e($row->invoice) ?></td>
          <td><?= e(date('d-m-Y', strtotime((string) $row->tanggal_masuk))) ?></td>
          <td><?= ($row->tanggal_selesai && $row->tanggal_selesai !== '0000-00-00') ? e(date('d-m-Y', strtotime((string) $row->tanggal_selesai))) : '-' ?></td>
          <td><?= e($row->nama_pemilik) ?></td>
          <td><?= e($row->keluhan) ?></td>
          <td><?= e($row->status) ?></td>
          <td>Rp. <?= number_format((int) $row->biaya, 0, ',', '.') ?>,00</td>
        </tr>
      <?php endforeach; ?>
    </tbody>
    <tfoot>
      <tr>
        <td colspan="7" style="text-align:right;">Total Biaya (<?= count($items) ?> transaksi)</td>
        <td>Rp. <?= number_format((int) ($totalBiaya ?? 0), 0, ',', '.') ?>,00</td>
      </tr>
    </tfoot>
  </table>
</body>
</html>
