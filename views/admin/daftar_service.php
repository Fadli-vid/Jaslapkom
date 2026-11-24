<div class="container">
  <section class="content-header">
    <h1><b>Data Daftar Jasa Service</b></h1>
  </section>

  <section class="content">
    <?php require BASE_PATH . '/views/partials/flash.php'; ?>
    <div style="margin-bottom: 15px;">
      <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#modalTambahService">Tambah Jasa Service</button>
      <a class="btn btn-danger" href="<?= e(url('/admin/tampilan')) ?>">Kembali</a>
    </div>

    <div class="box box-solid">
      <div class="box-body table-responsive">
        <table class="table table-bordered table-hover table-striped">
          <thead>
            <tr>
              <th>Keterangan</th>
              <th>Harga Jasa</th>
              <th>Pilihan</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($items as $row): ?>
              <tr>
                <td><?= e($row->keterangan) ?></td>
                <td>Rp. <?= number_format((int) $row->harga_jasa, 0, ',', '.') ?>,00</td>
                <td>
                  <button type="button" class="btn btn-info btn-xs btn-edit-service" data-toggle="modal" data-target="#modalEditService"
                    data-id="<?= (int) $row->id ?>"
                    data-keterangan="<?= e($row->keterangan) ?>"
                    data-harga="<?= (int) $row->harga_jasa ?>">
                    Edit
                  </button>
                  <form method="post" action="<?= e(url('/admin/daftar-service/hapus')) ?>" style="display:inline;" onsubmit="return confirm('Yakin hapus jasa service ini?')">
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

<div id="modalTambahService" class="modal fade" role="dialog">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header"><button type="button" class="close" data-dismiss="modal">&times;</button><h4 class="modal-title"><b>Tambah Jasa Service</b></h4></div>
      <form method="post" action="<?= e(url('/admin/daftar-service/tambah')) ?>">
        <?= csrf_field() ?>
        <div class="modal-body">
          <div class="form-group"><label>Keterangan Layanan</label><input type="text" name="keterangan" class="form-control" required></div>
          <div class="form-group"><label>Harga Jasa (Rp)</label><input type="number" name="harga_jasa" class="form-control" min="0" required></div>
        </div>
        <div class="modal-footer"><button type="submit" class="btn btn-success">Simpan</button></div>
      </form>
    </div>
  </div>
</div>

<div id="modalEditService" class="modal fade" role="dialog">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header"><button type="button" class="close" data-dismiss="modal">&times;</button><h4 class="modal-title"><b>Edit Jasa Service</b></h4></div>
      <form method="post" action="<?= e(url('/admin/daftar-service/edit')) ?>">
        <?= csrf_field() ?>
        <input type="hidden" name="id" id="edit_svc_id">
        <div class="modal-body">
          <div class="form-group"><label>Keterangan Layanan</label><input type="text" name="keterangan" id="edit_svc_ket" class="form-control" required></div>
          <div class="form-group"><label>Harga Jasa (Rp)</label><input type="number" name="harga_jasa" id="edit_svc_harga" class="form-control" min="0" required></div>
        </div>
        <div class="modal-footer"><button type="submit" class="btn btn-success">Simpan</button></div>
      </form>
    </div>
  </div>
</div>

<script>
$(document).on('click', '.btn-edit-service', function() {
  $('#edit_svc_id').val($(this).data('id'));
  $('#edit_svc_ket').val($(this).data('keterangan'));
  $('#edit_svc_harga').val($(this).data('harga'));
});
</script>
