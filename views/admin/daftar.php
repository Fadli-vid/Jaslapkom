<div class="container">
  <section class="content-header">
    <h1><b>Data Daftar Hardware / Sparepart</b></h1>
  </section>

  <section class="content">
    <?php require BASE_PATH . '/views/partials/flash.php'; ?>
    <div style="margin-bottom: 15px;">
      <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#modalTambahDaftar">Tambah Daftar</button>
      <a class="btn btn-danger" href="<?= e(url('/admin/tampilan')) ?>">Kembali</a>
    </div>

    <div class="box box-solid">
      <div class="box-body table-responsive">
        <table class="table table-bordered table-hover table-striped">
          <thead>
            <tr>
              <th>Nama Daftar</th>
              <th>Harga</th>
              <th>Pilihan</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($items as $row): ?>
              <tr>
                <td><?= e($row->nama) ?></td>
                <td>Rp. <?= number_format((int) $row->harga, 0, ',', '.') ?>,00</td>
                <td>
                  <button type="button" class="btn btn-info btn-xs btn-edit-daftar" data-toggle="modal" data-target="#modalEditDaftar"
                    data-id="<?= (int) $row->id ?>"
                    data-nama="<?= e($row->nama) ?>"
                    data-harga="<?= (int) $row->harga ?>">
                    Edit
                  </button>
                  <form method="post" action="<?= e(url('/admin/daftar/hapus')) ?>" style="display:inline;" onsubmit="return confirm('Yakin hapus item ini?')">
                    <?= csrf_field() ?>
                    <input type="hidden" name="id" value="<?= (int) $row->id ?>">
                    <button type="submit" class="btn btn-danger btn-xs">Hapus</button>
                  </form>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </section>
</div>

<div id="modalTambahDaftar" class="modal fade" role="dialog">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header"><button type="button" class="close" data-dismiss="modal">&times;</button><h4 class="modal-title"><b>Tambah Daftar</b></h4></div>
      <form method="post" action="<?= e(url('/admin/daftar/tambah')) ?>">
        <?= csrf_field() ?>
        <div class="modal-body">
          <div class="form-group"><label>Nama Sparepart</label><input type="text" name="nama" class="form-control" required></div>
          <div class="form-group"><label>Harga (Rp)</label><input type="number" name="harga" class="form-control" min="0" required></div>
        </div>
        <div class="modal-footer"><button type="submit" class="btn btn-success">Simpan</button></div>
      </form>
    </div>
  </div>
</div>

<div id="modalEditDaftar" class="modal fade" role="dialog">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header"><button type="button" class="close" data-dismiss="modal">&times;</button><h4 class="modal-title"><b>Edit Daftar</b></h4></div>
      <form method="post" action="<?= e(url('/admin/daftar/edit')) ?>">
        <?= csrf_field() ?>
        <input type="hidden" name="id" id="edit_daf_id">
        <div class="modal-body">
          <div class="form-group"><label>Nama Sparepart</label><input type="text" name="nama" id="edit_daf_nama" class="form-control" required></div>
          <div class="form-group"><label>Harga (Rp)</label><input type="number" name="harga" id="edit_daf_harga" class="form-control" min="0" required></div>
        </div>
        <div class="modal-footer"><button type="submit" class="btn btn-success">Simpan</button></div>
      </form>
    </div>
  </div>
</div>

<script>
$(document).on('click', '.btn-edit-daftar', function() {
  $('#edit_daf_id').val($(this).data('id'));
  $('#edit_daf_nama').val($(this).data('nama'));
  $('#edit_daf_harga').val($(this).data('harga'));
});
</script>
