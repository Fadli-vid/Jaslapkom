<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Invoice <?= e($data->invoice) ?></title>
  <style>
    body { font-family: Arial, sans-serif; color: #333; margin: 24px; }
    .header { display: flex; justify-content: space-between; align-items: center; border-bottom: 2px solid #333; padding-bottom: 12px; margin-bottom: 20px; }
    .details { display: flex; justify-content: space-between; margin-bottom: 20px; }
    table { width: 100%; border-collapse: collapse; margin-bottom: 24px; }
    th, td { border: 1px solid #333; padding: 8px; text-align: left; }
    .sign { display: flex; justify-content: space-around; margin-top: 48px; text-align: center; }
    .no-print { margin-bottom: 16px; }
    @media print { .no-print { display: none; } }
  </style>
</head>
<body>
  <div class="no-print">
    <button onclick="window.print()">Cetak Invoice</button>
  </div>

  <div class="header">
    <div>
      <?php if (!empty($qrPath)): ?>
        <img src="<?= e($qrPath) ?>" alt="QR Status" style="height:90px;"><br>
        <small>Scan kode untuk cek status servis</small>
      <?php endif; ?>
    </div>
    <div style="text-align:right;">
      <h2 style="margin:0;"><?= e($profil->nama_web ?? 'TeknoJago Service Center') ?></h2>
      <div><?= e($profil->telepon ?? '') ?></div>
      <div><?= e($profil->alamat ?? '') ?></div>
    </div>
  </div>

  <div class="details">
    <div>
      <div><b>Kode Invoice:</b> <?= e($data->invoice) ?></div>
      <div><b>Nama Pemilik:</b> <?= e($data->nama_pemilik) ?></div>
      <div><b>Alamat:</b> <?= e($data->alamat) ?></div>
      <div><b>No HP:</b> <?= e($data->no_hp) ?></div>
    </div>
    <div style="text-align:right;">
      <div><b>Tanggal Masuk:</b> <?= e(date('d/m/Y', strtotime((string) $data->tanggal_masuk))) ?></div>
      <div><b>Estimasi Selesai:</b> <?= e($data->estimasi ?: '-') ?></div>
      <div><b>Estimasi Biaya:</b> Rp. <?= number_format((int) $data->biaya, 0, ',', '.') ?>,00</div>
    </div>
  </div>

  <table>
    <tr><th style="width:180px;">Nama Barang</th><td><?= e($data->nama_barang) ?></td></tr>
    <tr><th>Keluhan</th><td><?= e($data->keluhan) ?></td></tr>
    <tr><th>Kelengkapan</th><td><?= e($data->kelengkapan) ?></td></tr>
    <tr><th>Keterangan</th><td><?= e($data->keterangan) ?></td></tr>
    <tr><th>Status</th><td><?= e($data->status) ?></td></tr>
  </table>

  <div class="sign">
    <div>Pelanggan<br><br><br><hr style="width:140px;"></div>
    <div>Petugas<br><br><br><hr style="width:140px;"></div>
  </div>
</body>
</html>
