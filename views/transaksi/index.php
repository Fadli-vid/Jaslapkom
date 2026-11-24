<section class="content">
  <div class="container">
    <h2 class="text-center"><b>Halaman Transaksi Aktif</b></h2>
    <?php require BASE_PATH . '/views/partials/flash.php'; ?>

    <div class="row" style="margin-bottom: 15px;">
      <div class="col-md-6 col-md-offset-3">
        <form method="get" action="<?= e(url('/transaksi/detail')) ?>">
          <div class="input-group">
            <input type="text" name="invoice" class="form-control" placeholder="Masukkan No Invoice/Resi" required>
            <span class="input-group-btn">
              <button class="btn btn-info" type="submit">Cek Resi</button>
            </span>
          </div>
        </form>
      </div>
    </div>

    <div style="margin-bottom: 15px;">
      <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#modalTambahTransaksi"><i class="fa fa-plus"></i> Tambah Transaksi</button>
      <a class="btn btn-danger" href="<?= e(url('/transaksi/selesai')) ?>">Data Transaksi Selesai</a>
      <a class="btn btn-info" href="<?= e(url('/transaksi/pelanggan')) ?>">Data Pelanggan</a>
      <button type="button" class="btn btn-default" data-toggle="modal" data-target="#modalCetakLaporan"><i class="fa fa-print"></i> Cetak / Export</button>
    </div>

    <div class="box box-solid">
      <div class="box-body table-responsive">
        <table id="example1" class="table table-bordered table-hover table-striped">
          <thead>
            <tr>
              <th>No.</th>
              <th>No Invoice</th>
              <th>Pemilik</th>
              <th>Tanggal Masuk</th>
              <th>Status</th>
              <th>Biaya</th>
              <th>Pilihan</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($transaksiList as $i => $row): ?>
              <tr>
                <td><?= $i + 1 ?></td>
                <td>
                  <?= e($row->invoice) ?>
                  <a class="btn btn-success btn-xs" href="<?= e(url('/transaksi/detail?invoice=' . urlencode((string) $row->invoice))) ?>">Detail</a>
                  <a class="btn btn-default btn-xs" target="_blank" href="<?= e(url('/cetak/invoice?invoice=' . urlencode((string) $row->invoice))) ?>">Nota</a>
                </td>
                <td><?= e($row->nama_pemilik) ?></td>
                <td><?= e(date('d-m-Y', strtotime((string) $row->tanggal_masuk))) ?></td>
                <td><span class="label label-info"><?= e($row->status) ?></span></td>
                <td>Rp. <?= number_format((int) $row->biaya, 0, ',', '.') ?></td>
                <td>
                  <button type="button" class="btn btn-info btn-xs btn-update-trx" data-toggle="modal" data-target="#modalUpdateTransaksi"
                    data-invoice="<?= e($row->invoice) ?>"
                    data-status="<?= e($row->status) ?>"
                    data-biaya="<?= (int) $row->biaya ?>"
                    data-biaya_tambah="<?= (int) ($row->biaya_tambah ?? 0) ?>"
                    data-keterangan="<?= e($row->keterangan) ?>"
                    data-estimasi="<?= e($row->estimasi) ?>">
                    Update
                  </button>
                  <button type="button" class="btn btn-warning btn-xs btn-ambil-trx" data-toggle="modal" data-target="#modalAmbilBarang"
                    data-invoice="<?= e($row->invoice) ?>">
                    Ambil
                  </button>
                  <form method="post" action="<?= e(url('/transaksi/hapus')) ?>" style="display:inline;" onsubmit="return confirm('Yakin hapus transaksi ini?')">
                    <?= csrf_field() ?>
                    <input type="hidden" name="invoice" value="<?= e($row->invoice) ?>">
                    <button type="submit" class="btn btn-danger btn-xs">Hapus</button>
                  </form>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</section>

<!-- Modal Tambah Transaksi -->
<div id="modalTambahTransaksi" class="modal fade" role="dialog">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title"><b>Tambah Transaksi</b></h4>
      </div>
      <form action="<?= e(url('/transaksi/tambah')) ?>" method="post">
        <?= csrf_field() ?>
        <div class="modal-body">
          <div class="form-group">
            <label>Nama Barang</label>
            <select name="nama_barang" class="form-control" required>
              <option value="Laptop">Laptop</option>
              <option value="PC">PC</option>
            </select>
          </div>
          <div class="form-group">
            <label>Pilih Pelanggan</label>
            <select class="form-control select2" name="pilih_pelanggan" style="width: 100%;" required>
              <?php foreach ($pelangganList as $p): ?>
                <option value="<?= e($p->id_pelanggan) ?>"><?= e($p->id_pelanggan) ?> | <?= e($p->nama) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="form-group">
            <label>Keluhan</label>
            <input type="text" name="keluhan" class="form-control" required>
          </div>
          <div class="form-group">
            <label>Kelengkapan</label>
            <input type="text" name="kelengkapan" class="form-control" required>
          </div>
          <div class="form-group">
            <label>Keterangan</label>
            <input type="text" name="keterangan" class="form-control" required>
          </div>
          <div class="form-group">
            <label>Estimasi Pengerjaan</label>
            <select name="estimasi" class="form-control" required>
              <option value="">-- Pilih Estimasi --</option>
              <?php for ($d = 1; $d <= 7; $d++): ?>
                <option value="<?= $d ?> Hari"><?= $d ?> Hari</option>
              <?php endfor; ?>
            </select>
          </div>
          <div class="form-group">
            <label>Jenis Layanan</label>
            <select class="form-control" name="jenis_layanan" required>
              <option value="">-- Pilih Jenis Layanan --</option>
              <?php foreach ($serviceList as $svc): ?>
                <option value="<?= (int) $svc->id ?>"><?= e($svc->keterangan) ?> (Rp. <?= number_format((int) $svc->harga_jasa, 0, ',', '.') ?>)</option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="form-group">
            <label>Pilih Sparepart</label>
            <select class="form-control" name="pilih_sparepart">
              <option value="">-- Tanpa Sparepart --</option>
              <?php foreach ($sparepartList as $sp): ?>
                <option value="<?= (int) $sp->id ?>"><?= e($sp->nama) ?> (Rp. <?= number_format((int) $sp->harga, 0, ',', '.') ?>)</option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="form-group">
            <label>Biaya Tambahan</label>
            <input type="number" name="biaya_tambahan" class="form-control" value="0" min="0" required>
          </div>
        </div>
        <div class="modal-footer">
          <button type="reset" class="btn btn-danger">Reset</button>
          <button type="submit" class="btn btn-success">Simpan</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Modal Update Transaksi -->
<div id="modalUpdateTransaksi" class="modal fade" role="dialog">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title"><b>Update Transaksi</b></h4>
      </div>
      <form action="<?= e(url('/transaksi/update')) ?>" method="post">
        <?= csrf_field() ?>
        <input type="hidden" name="invoice" id="upd_invoice">
        <div class="modal-body">
          <div class="form-group">
            <label>Status</label>
            <input type="text" name="status" id="upd_status" class="form-control" required>
          </div>
          <div class="form-group">
            <label>Biaya Dasar (Rp)</label>
            <input type="number" name="biaya" id="upd_biaya" class="form-control" min="0" required>
          </div>
          <div class="form-group">
            <label>Biaya Tambahan (Rp)</label>
            <input type="number" name="biaya_tambah" id="upd_biaya_tambah" class="form-control" min="0" value="0" required>
          </div>
          <div class="form-group">
            <label>Estimasi</label>
            <input type="text" name="estimasi" id="upd_estimasi" class="form-control">
          </div>
          <div class="form-group">
            <label>Keterangan</label>
            <input type="text" name="keterangan" id="upd_keterangan" class="form-control">
          </div>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-success">Update</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Modal Ambil Barang -->
<div id="modalAmbilBarang" class="modal fade" role="dialog">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title"><b>Pengambilan Barang</b></h4>
      </div>
      <form action="<?= e(url('/transaksi/ambil')) ?>" method="post">
        <?= csrf_field() ?>
        <input type="hidden" name="invoice" id="ambil_invoice">
        <div class="modal-body">
          <div class="form-group">
            <label>Nama Pengambil</label>
            <input type="text" name="nama_pengambil" class="form-control" required>
          </div>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-warning">Tandai Diambil</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Modal Cetak -->
<div id="modalCetakLaporan" class="modal fade" role="dialog">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title"><b>Cetak & Export Transaksi</b></h4>
      </div>
      <form action="<?= e(url('/cetak/transaksi')) ?>" method="post" target="_blank">
        <?= csrf_field() ?>
        <div class="modal-body">
          <div class="form-group">
            <label>Dari Tanggal</label>
            <input type="date" name="tanggal_awal" class="form-control" required>
          </div>
          <div class="form-group">
            <label>Sampai Tanggal</label>
            <input type="date" name="tanggal_akhir" class="form-control" required>
          </div>
        </div>
        <div class="modal-footer">
          <a href="<?= e(url('/cetak/transaksi')) ?>" target="_blank" class="btn btn-default">Cetak Semua</a>
          <a href="<?= e(url('/cetak/excel-transaksi')) ?>" class="btn btn-success">Export Excel</a>
          <button type="submit" class="btn btn-primary">Cetak Rentang Tanggal</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
$(document).on('click', '.btn-update-trx', function() {
  $('#upd_invoice').val($(this).data('invoice'));
  $('#upd_status').val($(this).data('status'));
  $('#upd_biaya').val($(this).data('biaya'));
  $('#upd_biaya_tambah').val($(this).data('biaya_tambah'));
  $('#upd_keterangan').val($(this).data('keterangan'));
  $('#upd_estimasi').val($(this).data('estimasi'));
});
$(document).on('click', '.btn-ambil-trx', function() {
  $('#ambil_invoice').val($(this).data('invoice'));
});
</script>
