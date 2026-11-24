<section class="content">
  <div class="container">
    <div style="margin-bottom: 15px;">
      <a href="<?= e(url('/')) ?>" class="btn btn-default"><i class="fa fa-arrow-left"></i> Kembali</a>
      <a href="<?= e(url('/pelanggan/pesan')) ?>" class="btn btn-success"><i class="fa fa-plus"></i> Pesan Service Baru</a>
    </div>

    <?php require BASE_PATH . '/views/partials/flash.php'; ?>

    <div class="box box-solid box-primary">
      <div class="box-header with-border">
        <h3 class="box-title">Daftar Pesanan Saya</h3>
      </div>
      <div class="box-body">
        <div class="table-responsive">
          <table class="table table-bordered table-hover table-striped">
            <thead>
              <tr>
                <th>No</th>
                <th>No Invoice</th>
                <th>Tanggal Masuk</th>
                <th>Nama Barang</th>
                <th>Estimasi</th>
                <th>Status</th>
                <th>Biaya</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($orders as $i => $row): ?>
                <tr>
                  <td><?= $i + 1 ?></td>
                  <td><span class="label label-default"><?= e($row->invoice) ?></span></td>
                  <td><?= e(date('d-m-Y', strtotime((string) $row->tanggal_masuk))) ?></td>
                  <td><?= e($row->nama_barang) ?></td>
                  <td><?= e($row->estimasi ?: '-') ?></td>
                  <td><span class="label label-info"><?= e($row->status) ?></span></td>
                  <td>Rp. <?= number_format((int) $row->biaya, 0, ',', '.') ?></td>
                  <td>
                    <a href="<?= e(url('/status?invoice=' . urlencode((string) $row->invoice))) ?>" class="btn btn-info btn-xs">
                      <i class="fa fa-info-circle"></i> Detail
                    </a>
                    <a href="<?= e(url('/cetak/invoice?invoice=' . urlencode((string) $row->invoice))) ?>" target="_blank" class="btn btn-default btn-xs">
                      <i class="fa fa-print"></i> Nota
                    </a>
                  </td>
                </tr>
              <?php endforeach; ?>
              <?php if (empty($orders)): ?>
                <tr><td colspan="8" class="text-center text-muted">Belum ada riwayat pesanan.</td></tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</section>
