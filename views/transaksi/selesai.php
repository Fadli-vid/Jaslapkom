<section class="content">
  <div class="container">
    <h2 class="text-center"><b>Halaman Transaksi Selesai</b></h2>

    <div style="margin-bottom: 15px;">
      <a class="btn btn-danger" href="<?= e(url('/transaksi')) ?>">Data Transaksi Aktif</a>
    </div>

    <div class="box box-solid">
      <div class="box-body table-responsive">
        <table id="example1" class="table table-bordered table-hover table-striped">
          <thead>
            <tr>
              <th>No.</th>
              <th>No Invoice</th>
              <th>Tanggal Masuk</th>
              <th>Tanggal Keluar</th>
              <th>Nama Pengambil</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($transaksiList as $i => $row): ?>
              <tr>
                <td><?= $i + 1 ?></td>
                <td>
                  <?= e($row->invoice) ?>
                  <a class="btn btn-success btn-xs" href="<?= e(url('/transaksi/detail-selesai?invoice=' . urlencode((string) $row->invoice))) ?>">Detail</a>
                </td>
                <td><?= e(date('d-m-Y', strtotime((string) $row->tanggal_masuk))) ?></td>
                <td><?= ($row->tanggal_selesai && $row->tanggal_selesai !== '0000-00-00') ? e(date('d-m-Y', strtotime((string) $row->tanggal_selesai))) : '-' ?></td>
                <td><?= e($row->nama_pengambil) ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</section>
