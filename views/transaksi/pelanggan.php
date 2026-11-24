<section class="content">
  <div class="container">
    <h2 class="text-center"><b>Halaman Data Pelanggan</b></h2>
    <?php require BASE_PATH . '/views/partials/flash.php'; ?>

    <div style="margin-bottom: 15px;">
      <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#modalTambahPelanggan"><i class="fa fa-plus"></i> Tambah Pelanggan</button>
      <a class="btn btn-danger" href="<?= e(url('/transaksi')) ?>">Data Transaksi</a>
    </div>

    <div class="box box-solid">
      <div class="box-body table-responsive">
        <table id="example1" class="table table-bordered table-hover table-striped">
          <thead>
            <tr>
              <th>No.</th>
              <th>ID Pelanggan</th>
              <th>Nama</th>
              <th>Alamat</th>
              <th>No. HP</th>
              <th>Pilihan</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($pelangganList as $i => $row): ?>
              <tr>
                <td><?= $i + 1 ?></td>
                <td><?= e($row->id_pelanggan) ?></td>
                <td><?= e($row->nama) ?></td>
                <td><?= e($row->alamat) ?></td>
                <td><?= e($row->no_hp) ?></td>
                <td>
                  <a class="btn btn-success btn-xs" href="<?= e(url('/transaksi/riwayat?id_pelanggan=' . urlencode((string) $row->id_pelanggan))) ?>">Cek Riwayat</a>
                  <button type="button" class="btn btn-info btn-xs btn-edit-pelanggan" data-toggle="modal" data-target="#modalEditPelanggan"
                    data-id="<?= e($row->id_pelanggan) ?>"
                    data-nama="<?= e($row->nama) ?>"
                    data-alamat="<?= e($row->alamat) ?>"
                    data-no_hp="<?= e($row->no_hp) ?>">
                    Edit
                  </button>
                  <form method="post" action="<?= e(url('/transaksi/pelanggan/hapus')) ?>" style="display:inline;" onsubmit="return confirm('Yakin hapus pelanggan ini?')">
                    <?= csrf_field() ?>
                    <input type="hidden" name="id_pelanggan" value="<?= e($row->id_pelanggan) ?>">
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

<!-- Modal Tambah Pelanggan -->
<div id="modalTambahPelanggan" class="modal fade" role="dialog">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title"><b>Tambah Pelanggan</b></h4>
      </div>
      <form method="post" action="<?= e(url('/transaksi/pelanggan/tambah')) ?>">
        <?= csrf_field() ?>
        <div class="modal-body">
          <div class="form-group">
            <label>ID Pelanggan</label>
            <input type="text" name="id_pelanggan" class="form-control" required>
          </div>
          <div class="form-group">
            <label>Nama</label>
            <input type="text" name="nama" class="form-control" required>
          </div>
          <div class="form-group">
            <label>Alamat</label>
            <input type="text" name="alamat" class="form-control" required>
          </div>
          <div class="form-group">
            <label>No. HP</label>
            <input type="text" name="no_hp" class="form-control" required>
          </div>
          <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" class="form-control" required>
          </div>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-success">Simpan</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Modal Edit Pelanggan -->
<div id="modalEditPelanggan" class="modal fade" role="dialog">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title"><b>Edit Pelanggan</b></h4>
      </div>
      <form method="post" action="<?= e(url('/transaksi/pelanggan/edit')) ?>">
        <?= csrf_field() ?>
        <input type="hidden" name="id_pelanggan" id="edit_pel_id">
        <div class="modal-body">
          <div class="form-group">
            <label>Nama</label>
            <input type="text" name="nama" id="edit_pel_nama" class="form-control" required>
          </div>
          <div class="form-group">
            <label>Alamat</label>
            <input type="text" name="alamat" id="edit_pel_alamat" class="form-control" required>
          </div>
          <div class="form-group">
            <label>No. HP</label>
            <input type="text" name="no_hp" id="edit_pel_hp" class="form-control" required>
          </div>
          <div class="form-group">
            <label>Password Baru (kosongkan jika tidak diubah)</label>
            <input type="password" name="password" class="form-control">
          </div>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-success">Simpan</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
$(document).on('click', '.btn-edit-pelanggan', function() {
  $('#edit_pel_id').val($(this).data('id'));
  $('#edit_pel_nama').val($(this).data('nama'));
  $('#edit_pel_alamat').val($(this).data('alamat'));
  $('#edit_pel_hp').val($(this).data('no_hp'));
});
</script>
