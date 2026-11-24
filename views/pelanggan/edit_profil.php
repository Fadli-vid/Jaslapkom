<section class="content">
  <div class="container" style="max-width: 520px;">
    <?php require BASE_PATH . '/views/partials/flash.php'; ?>

    <div class="box box-primary">
      <div class="box-header with-border">
        <h3 class="box-title">Edit Profil Saya</h3>
      </div>
      <form method="post" action="<?= e(url('/pelanggan/profil')) ?>" autocomplete="off">
        <?= csrf_field() ?>
        <div class="box-body">
          <div class="form-group">
            <label>ID Pelanggan</label>
            <input type="text" class="form-control" value="<?= e($pelanggan->id_pelanggan ?? '') ?>" disabled>
          </div>
          <div class="form-group">
            <label>Nama</label>
            <input type="text" name="nama" class="form-control" value="<?= e($pelanggan->nama ?? '') ?>" required>
          </div>
          <div class="form-group">
            <label>Alamat</label>
            <input type="text" name="alamat" class="form-control" value="<?= e($pelanggan->alamat ?? '') ?>" required>
          </div>
          <div class="form-group">
            <label>No HP</label>
            <input type="text" name="no_hp" class="form-control" value="<?= e($pelanggan->no_hp ?? '') ?>" required>
          </div>
          <div class="form-group">
            <label>Password Baru (kosongkan jika tidak ingin mengubah)</label>
            <input type="password" name="password" class="form-control" placeholder="Masukkan password baru">
          </div>
        </div>
        <div class="box-footer">
          <button type="submit" class="btn btn-success"><i class="fa fa-save"></i> Simpan</button>
          <a href="<?= e(url('/')) ?>" class="btn btn-default">Batal</a>
        </div>
      </form>
    </div>
  </div>
</section>
