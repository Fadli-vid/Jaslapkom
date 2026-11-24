<section class="content">
  <div class="container">
    <div style="margin-bottom: 15px;">
      <a href="<?= e(url(!empty($isFinished) ? '/transaksi/selesai' : '/transaksi')) ?>" class="btn btn-default">
        <i class="fa fa-arrow-left"></i> Kembali
      </a>
      <a href="<?= e(url('/cetak/invoice?invoice=' . urlencode((string) $data->invoice))) ?>" target="_blank" class="btn btn-primary">
        <i class="fa fa-print"></i> Cetak Invoice
      </a>
    </div>

    <div class="box box-solid box-primary">
      <div class="box-header with-border">
        <h3 class="box-title">Detail Barang — <?= e($data->invoice) ?></h3>
      </div>
      <div class="box-body table-responsive">
        <table class="table table-bordered">
          <tr><th style="width:200px;">No Invoice</th><td><?= e($data->invoice) ?></td></tr>
          <?php if (!empty($isFinished)): ?>
            <tr><th>Tanggal Keluar</th><td><?= ($data->tanggal_selesai && $data->tanggal_selesai !== '0000-00-00') ? e(date('d/m/Y', strtotime((string) $data->tanggal_selesai))) : '-' ?></td></tr>
            <tr><th>Nama Pengambil</th><td><?= e($data->nama_pengambil) ?></td></tr>
          <?php endif; ?>
          <tr><th>Tanggal Masuk</th><td><?= e(date('d/m/Y', strtotime((string) $data->tanggal_masuk))) ?></td></tr>
          <tr><th>Nama Barang</th><td><?= e($data->nama_barang) ?></td></tr>
          <tr><th>Lama Pengerjaan</th><td><?= e($data->estimasi ?: '-') ?></td></tr>
          <tr><th>Status</th><td><?= e($data->status) ?></td></tr>
          <tr><th>Nama Pemilik</th><td><?= e($data->nama_pemilik) ?></td></tr>
          <tr><th>No HP</th><td><?= e($data->no_hp) ?></td></tr>
          <tr><th>Alamat</th><td><?= e($data->alamat) ?></td></tr>
          <tr><th>Keluhan</th><td><?= e($data->keluhan) ?></td></tr>
          <tr><th>Kelengkapan</th><td><?= e($data->kelengkapan) ?></td></tr>
          <tr><th>Keterangan</th><td><?= e($data->keterangan) ?></td></tr>
          <tr><th>Biaya</th><td>Rp. <?= number_format((int) $data->biaya, 0, ',', '.') ?>,00</td></tr>
        </table>
      </div>
    </div>
  </div>
</section>
