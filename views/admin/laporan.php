<div class="container">
  <section class="content-header">
    <h1><b>Data Invoice & Laporan</b></h1>
  </section>

  <section class="content">
    <div style="margin-bottom: 15px;">
      <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#modalCetakAdmin"><i class="fa fa-print"></i> Cetak / Export Laporan</button>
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
              <th>Keluhan</th>
              <th>Biaya</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($laporanList as $i => $row): ?>
              <tr>
                <td><?= $i + 1 ?></td>
                <td><?= e($row->invoice) ?></td>
                <td><?= e(date('d-m-Y', strtotime((string) $row->tanggal_masuk))) ?></td>
                <td><?= ($row->tanggal_selesai && $row->tanggal_selesai !== '0000-00-00') ? e(date('d-m-Y', strtotime((string) $row->tanggal_selesai))) : '-' ?></td>
                <td><?= e($row->keluhan) ?></td>
                <td>Rp. <?= number_format((int) $row->biaya, 0, ',', '.') ?>,00</td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </section>
</div>

<div id="modalCetakAdmin" class="modal fade" role="dialog">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header"><button type="button" class="close" data-dismiss="modal">&times;</button><h4 class="modal-title"><b>Cetak Laporan</b></h4></div>
      <form method="post" action="<?= e(url('/cetak/laporan')) ?>" target="_blank">
        <?= csrf_field() ?>
        <div class="modal-body">
          <div class="form-group"><label>Dari Tanggal</label><input type="date" name="tanggal_awal" class="form-control" required></div>
          <div class="form-group"><label>Sampai Tanggal</label><input type="date" name="tanggal_akhir" class="form-control" required></div>
        </div>
        <div class="modal-footer">
          <a href="<?= e(url('/cetak/laporan')) ?>" target="_blank" class="btn btn-default">Cetak Semua</a>
          <a href="<?= e(url('/cetak/excel-laporan')) ?>" class="btn btn-success">Export Excel</a>
          <button type="submit" class="btn btn-primary">Cetak Rentang Tanggal</button>
        </div>
      </form>
    </div>
  </div>
</div>
