<div class="container">
  <section class="content-header">
    <h1><b>Data Staff</b></h1>
  </section>

  <section class="content">
    <?php require BASE_PATH . '/views/partials/flash.php'; ?>
    <div style="margin-bottom: 15px;">
      <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#modalTambahStaff">Tambah Staff</button>
    </div>

    <div class="box box-solid">
      <div class="box-body table-responsive">
        <table class="table table-bordered table-hover table-striped">
          <thead>
            <tr>
              <th>Nama</th>
              <th>Username</th>
              <th>Password</th>
              <th>Pilihan</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($staffList as $row): ?>
              <tr>
                <td><?= e($row->nama) ?></td>
                <td><?= e($row->username) ?></td>
                <td><span class="text-muted">••••••••</span></td>
                <td>
                  <button type="button" class="btn btn-info btn-xs btn-edit-staff" data-toggle="modal" data-target="#modalEditStaff"
                    data-id="<?= (int) $row->id ?>"
                    data-nama="<?= e($row->nama) ?>"
                    data-username="<?= e($row->username) ?>">
                    Edit
                  </button>
                  <form method="post" action="<?= e(url('/admin/staff/hapus')) ?>" style="display:inline;" onsubmit="return confirm('Yakin hapus staff ini?')">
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

<div id="modalTambahStaff" class="modal fade" role="dialog">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title"><b>Tambah Staff</b></h4>
      </div>
      <form method="post" action="<?= e(url('/admin/staff/tambah')) ?>">
        <?= csrf_field() ?>
        <div class="modal-body">
          <div class="form-group"><label>Nama</label><input type="text" name="nama" class="form-control" required></div>
          <div class="form-group"><label>Username</label><input type="text" name="username" class="form-control" required></div>
          <div class="form-group"><label>Password</label><input type="password" name="password" class="form-control" required></div>
        </div>
        <div class="modal-footer"><button type="submit" class="btn btn-success">Simpan</button></div>
      </form>
    </div>
  </div>
</div>

<div id="modalEditStaff" class="modal fade" role="dialog">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title"><b>Edit Staff</b></h4>
      </div>
      <form method="post" action="<?= e(url('/admin/staff/edit')) ?>">
        <?= csrf_field() ?>
        <input type="hidden" name="id" id="edit_stf_id">
        <div class="modal-body">
          <div class="form-group"><label>Nama</label><input type="text" name="nama" id="edit_stf_nama" class="form-control" required></div>
          <div class="form-group"><label>Username</label><input type="text" name="username" id="edit_stf_user" class="form-control" required></div>
          <div class="form-group"><label>Password Baru (kosongkan jika tidak diubah)</label><input type="password" name="password" class="form-control"></div>
        </div>
        <div class="modal-footer"><button type="submit" class="btn btn-success">Simpan</button></div>
      </form>
    </div>
  </div>
</div>

<script>
$(document).on('click', '.btn-edit-staff', function() {
  $('#edit_stf_id').val($(this).data('id'));
  $('#edit_stf_nama').val($(this).data('nama'));
  $('#edit_stf_user').val($(this).data('username'));
});
</script>
