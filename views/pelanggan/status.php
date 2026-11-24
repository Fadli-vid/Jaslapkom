<section class="content">
  <div class="container">
    <div style="margin-bottom: 15px;">
      <a href="<?= e(url('/')) ?>" class="btn btn-default"><i class="fa fa-arrow-left"></i> Kembali</a>
    </div>

    <div class="box box-solid box-primary">
      <div class="box-header with-border">
        <h3 class="box-title">Informasi Status Barang</h3>
      </div>
      <div class="box-body">
        <p><b>No. Invoice:</b> <?= e($data->invoice) ?></p>
        <p><b>Status:</b> <span class="label label-info"><?= e($data->status) ?></span></p>
        <p><b>Nama Pelanggan:</b> <?= e($data->nama_pemilik) ?></p>
        <p><b>Estimasi Pengerjaan:</b> <?= e($data->estimasi ?: '-') ?></p>
        <p><b>Total Biaya:</b> Rp. <?= number_format((int) $data->biaya, 0, ',', '.') ?>,00</p>
      </div>
    </div>

    <div class="box box-solid box-primary">
      <div class="box-header with-border">
        <h3 class="box-title">Identitas Barang</h3>
      </div>
      <div class="box-body">
        <table class="table table-bordered">
          <tr><th style="width:200px;">Nama Barang</th><td><?= e($data->nama_barang) ?></td></tr>
          <tr><th>Keluhan</th><td><?= e($data->keluhan) ?></td></tr>
          <tr><th>Kelengkapan</th><td><?= e($data->kelengkapan) ?></td></tr>
          <tr><th>Keterangan</th><td><?= e($data->keterangan) ?></td></tr>
        </table>
      </div>
    </div>
  </div>
</section>
