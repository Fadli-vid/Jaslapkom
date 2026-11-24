<div class="container">
  <section class="content-header">
    <h1><b>Pengaturan Tampilan & Layanan</b></h1>
  </section>

  <section class="content">
    <?php require BASE_PATH . '/views/partials/flash.php'; ?>
    <div class="box box-solid">
      <div class="box-body table-responsive">
        <table class="table table-bordered table-hover table-striped">
          <?php if ($profil !== null): ?>
            <?php
              $fields = [
                  'nama_web' => ['label' => 'Nama Web', 'value' => $profil->nama_web],
                  'url' => ['label' => 'URL Nota', 'value' => $profil->url],
                  'telepon' => ['label' => 'Telepon', 'value' => $profil->telepon],
                  'alamat' => ['label' => 'Alamat', 'value' => $profil->alamat],
              ];
            ?>
            <?php foreach ($fields as $key => $info): ?>
              <tr>
                <td style="width:220px;"><b><?= e($info['label']) ?></b></td>
                <td><?= e($info['value']) ?></td>
                <td style="width:120px;">
                  <button type="button" class="btn btn-info btn-xs btn-edit-tampilan" data-toggle="modal" data-target="#modalEditTampilan"
                    data-id="<?= (int) $profil->id ?>"
                    data-field="<?= e($key) ?>"
                    data-label="<?= e($info['label']) ?>"
                    data-value="<?= e($info['value']) ?>">
                    Edit
                  </button>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
          <tr>
            <td><b>Daftar Sparepart / Hardware</b></td>
            <td>Kelola estimasi biaya sparepart</td>
            <td><a class="btn btn-info btn-xs" href="<?= e(url('/admin/daftar')) ?>">Ke Menu</a></td>
          </tr>
          <tr>
            <td><b>Daftar Jasa Service</b></td>
            <td>Kelola estimasi biaya jasa service</td>
            <td><a class="btn btn-info btn-xs" href="<?= e(url('/admin/daftar-service')) ?>">Ke Menu</a></td>
          </tr>
          <tr>
            <td><b>Pengaturan Gambar</b></td>
            <td>Kelola gambar carousel halaman utama</td>
            <td><a class="btn btn-info btn-xs" href="<?= e(url('/admin/gambar')) ?>">Atur</a></td>
          </tr>
        </table>
      </div>
    </div>
  </section>
</div>

<div id="modalEditTampilan" class="modal fade" role="dialog">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header"><button type="button" class="close" data-dismiss="modal">&times;</button><h4 class="modal-title" id="tpl_title"><b>Edit Pengaturan</b></h4></div>
      <form method="post" action="<?= e(url('/admin/tampilan/update')) ?>">
        <?= csrf_field() ?>
        <input type="hidden" name="id" id="tpl_id">
        <input type="hidden" name="field" id="tpl_field">
        <div class="modal-body">
          <div class="form-group">
            <label id="tpl_label">Nilai</label>
            <input type="text" name="value" id="tpl_value" class="form-control" required>
          </div>
        </div>
        <div class="modal-footer"><button type="submit" class="btn btn-success">Simpan</button></div>
      </form>
    </div>
  </div>
</div>

<script>
$(document).on('click', '.btn-edit-tampilan', function() {
  $('#tpl_id').val($(this).data('id'));
  $('#tpl_field').val($(this).data('field'));
  $('#tpl_label').text($(this).data('label'));
  $('#tpl_title').html('<b>Edit ' + $(this).data('label') + '</b>');
  $('#tpl_value').val($(this).data('value'));
});
</script>
