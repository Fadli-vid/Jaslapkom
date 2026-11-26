<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Nota Pesanan <?= e($data->invoice) ?></title>
  <style>
    * { box-sizing: border-box; }
    body { font-family: 'Segoe UI', Arial, sans-serif; color: #0B0E14; background: #F8FAFC; margin: 0; padding: 24px; }
    .nota-sheet { max-width: 780px; margin: 0 auto; background: #FFFFFF; border: 1px solid #D0D7E1; border-radius: 16px; padding: 32px; }
    .nota-actions { max-width: 780px; margin: 0 auto 16px; display: flex; justify-content: space-between; align-items: center; }
    .btn { display: inline-block; padding: 10px 18px; border-radius: 10px; font-weight: 600; text-decoration: none; cursor: pointer; border: none; font-size: 14px; }
    .btn-primary { background: #0057FF; color: #FFFFFF; }
    .btn-outline { background: transparent; color: #0B0E14; border: 1px solid #0B0E14; }
    .header { display: flex; justify-content: space-between; align-items: flex-start; border-bottom: 2px solid #0B0E14; padding-bottom: 16px; margin-bottom: 24px; gap: 16px; }
    .brand h1 { margin: 0 0 6px; font-size: 24px; color: #0B0E14; }
    .brand p { margin: 2px 0; font-size: 13px; color: #4A5463; }
    .invoice-meta { text-align: right; }
    .invoice-meta .inv-no { font-size: 18px; font-weight: 700; color: #0057FF; }
    .invoice-meta .status-badge { display: inline-block; margin-top: 6px; padding: 5px 12px; border-radius: 8px; background: #0B0E14; color: #F8FAFC; font-size: 12px; font-weight: 600; }
    .grid { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 24px; }
    .info-box { background: #F8FAFC; border: 1px solid #D0D7E1; border-radius: 12px; padding: 14px 16px; }
    .info-box h3 { margin: 0 0 10px; font-size: 14px; text-transform: uppercase; letter-spacing: 0.5px; color: #4A5463; }
    .info-box p { margin: 4px 0; font-size: 14px; }
    table { width: 100%; border-collapse: collapse; margin-bottom: 24px; }
    th, td { border: 1px solid #D0D7E1; padding: 10px 12px; text-align: left; font-size: 14px; }
    th { background: #F1F5F9; width: 210px; color: #4A5463; font-weight: 600; }
    .total-box { background: #0B0E14; color: #F8FAFC; border-radius: 12px; padding: 16px 20px; display: flex; justify-content: space-between; align-items: center; margin-bottom: 32px; }
    .total-box .label { font-size: 14px; opacity: 0.85; }
    .total-box .amount { font-size: 24px; font-weight: 700; }
    .sign { display: flex; justify-content: space-around; text-align: center; margin-top: 40px; font-size: 14px; }
    .sign-col hr { width: 160px; margin-top: 56px; border: 0; border-top: 1px solid #0B0E14; }
    @media print {
      body { background: #FFFFFF; padding: 0; }
      .nota-sheet { border: none; border-radius: 0; padding: 12px; max-width: 100%; }
      .nota-actions { display: none; }
      .total-box { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
    }
  </style>
</head>
<body>
  <div class="nota-actions">
    <a href="javascript:history.back()" class="btn btn-outline">&larr; Kembali</a>
    <button type="button" class="btn btn-primary" onclick="window.print()">Cetak Nota</button>
  </div>

  <div class="nota-sheet">
    <div class="header">
      <div class="brand">
        <h1><?= e($profil->nama_web ?? 'Tekno Jago') ?></h1>
        <p><?= e($profil->alamat ?? '') ?></p>
        <p>Telp/WA: <?= e($profil->telepon ?? '-') ?></p>
      </div>
      <div class="invoice-meta">
        <div class="inv-no"><?= e($data->invoice) ?></div>
        <div style="font-size:13px; color:#4A5463; margin-top:4px;">
          Tanggal Masuk: <?= e(date('d/m/Y', strtotime((string) $data->tanggal_masuk))) ?>
        </div>
        <span class="status-badge"><?= e($data->status) ?></span>
      </div>
    </div>

    <div class="grid">
      <div class="info-box">
        <h3>Data Pelanggan</h3>
        <p><b>Nama:</b> <?= e($data->nama_pemilik) ?></p>
        <p><b>No. HP:</b> <?= e($data->no_hp) ?></p>
        <p><b>Alamat:</b> <?= e($data->alamat) ?></p>
      </div>
      <div class="info-box">
        <h3>Informasi Pengerjaan</h3>
        <p><b>Estimasi:</b> <?= e($data->estimasi ?: '-') ?></p>
        <p><b>Tanggal Selesai:</b> <?= ($data->tanggal_selesai && $data->tanggal_selesai !== '0000-00-00') ? e(date('d/m/Y', strtotime((string) $data->tanggal_selesai))) : '-' ?></p>
        <p><b>Nama Pengambil:</b> <?= e($data->nama_pengambil ?: '-') ?></p>
      </div>
    </div>

    <table>
      <tr><th>Nama Barang</th><td><?= e($data->nama_barang) ?></td></tr>
      <tr><th>Keluhan</th><td><?= e($data->keluhan) ?></td></tr>
      <tr><th>Kelengkapan</th><td><?= e($data->kelengkapan) ?></td></tr>
      <tr><th>Keterangan</th><td><?= e($data->keterangan) ?></td></tr>
      <?php if (!empty($layanan)): ?>
        <tr><th>Jenis Layanan</th><td><?= e($layanan->keterangan) ?> (Rp<?= number_format((int) $layanan->harga_jasa, 0, ',', '.') ?>)</td></tr>
      <?php endif; ?>
      <?php if (!empty($sparepart) && trim((string) $sparepart->nama) !== '-'): ?>
        <tr><th>Sparepart</th><td><?= e($sparepart->nama) ?> (Rp<?= number_format((int) $sparepart->harga, 0, ',', '.') ?>)</td></tr>
      <?php endif; ?>
      <?php if (!empty($data->biaya_tambah) && (int) $data->biaya_tambah > 0): ?>
        <tr><th>Biaya Tambahan</th><td>Rp<?= number_format((int) $data->biaya_tambah, 0, ',', '.') ?></td></tr>
      <?php endif; ?>
    </table>

    <div class="total-box">
      <span class="label">Total Biaya</span>
      <span class="amount">Rp<?= number_format((int) $data->biaya, 0, ',', '.') ?></span>
    </div>

    <div class="sign">
      <div class="sign-col">Pelanggan<hr></div>
      <div class="sign-col">Petugas<hr></div>
    </div>
  </div>
</body>
</html>
