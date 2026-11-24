<section class="content">
  <div class="container">
    <div style="margin-bottom: 15px;">
      <a href="<?= e(url('/transaksi/pelanggan')) ?>" class="btn btn-default"><i class="fa fa-arrow-left"></i> Kembali</a>
    </div>

    <div class="box box-solid box-primary">
      <div class="box-header with-border">
        <h3 class="box-title">Riwayat Servis — <?= e($pelanggan->nama ?? '-') ?> (<?= e($pelanggan->id_pelanggan ?? '-') ?>)</h3>
      </div>
      <div class="box-body table-responsive">
        <table id="example1" class="table table-bordered table-hover table-striped">
          <thead>
            <tr>
              <th>No.</th>
              <th>No. Invoice</th>
              <th>Tanggal Servis</th>
              <th>Nama Barang</th>
              <th>Keluhan</th>
              <th>Status</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($riwayatList as $i => $row): ?>
              <tr>
                <td><?= $i + 1 ?></td>
                <td><?= e($row->invoice) ?></td>
                <td><?= e(date('d-m-Y', strtotime((string) $row->tanggal_masuk))) ?></td>
                <td><?= e($row->nama_barang) ?></td>
                <td><?= e($row->keluhan) ?></td>
                <td><?= e($row->status) ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</section>
