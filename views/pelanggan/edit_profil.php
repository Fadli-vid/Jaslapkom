<div class="u-container">
  <div class="u-page-head">
    <div>
      <div class="u-breadcrumb"><a href="<?= e(url('/')) ?>">Beranda</a> / Edit Profil</div>
      <h1 class="u-page-title">Edit Kredensial User</h1>
      <p class="u-page-subtitle">Perbarui identitas dan keamanan akun Anda.</p>
    </div>
  </div>

  <div class="u-form-panel">
    <div class="u-panel-header">
      <h2 class="u-panel-title">Informasi Akun</h2>
    </div>

    <?php require BASE_PATH . '/views/partials/user_flash.php'; ?>

    <form method="post" action="<?= e(url('/pelanggan/profil')) ?>" autocomplete="off">
      <?= csrf_field() ?>

      <div class="u-form-grid">
        <div class="u-form-group">
          <label for="id_pelanggan" class="u-form-label">ID Pelanggan</label>
          <input id="id_pelanggan" type="text" class="u-form-control" value="<?= e($pelanggan->id_pelanggan ?? '') ?>" disabled>
        </div>

        <div class="u-form-group">
          <label for="nama" class="u-form-label">Nama</label>
          <input id="nama" type="text" name="nama" class="u-form-control" value="<?= e($pelanggan->nama ?? '') ?>" required>
        </div>

        <div class="u-form-group u-form-group--full">
          <label for="alamat" class="u-form-label">Alamat</label>
          <textarea id="alamat" name="alamat" class="u-form-control" required><?= e($pelanggan->alamat ?? '') ?></textarea>
        </div>

        <div class="u-form-group">
          <label for="no_hp" class="u-form-label">No HP</label>
          <input id="no_hp" type="text" name="no_hp" class="u-form-control" value="<?= e($pelanggan->no_hp ?? '') ?>" required>
        </div>

        <div class="u-form-group">
          <label for="password" class="u-form-label">Password</label>
          <input id="password" type="password" name="password" class="u-form-control" placeholder="Masukkan password baru">
          <span class="u-form-hint">Kosongkan jika tidak ingin mengubah password.</span>
        </div>
      </div>

      <div class="u-form-actions">
        <a href="<?= e(url('/')) ?>" class="u-btn u-btn-outline">Batal</a>
        <button type="submit" class="u-btn u-btn-primary">Simpan Perubahan</button>
      </div>
    </form>
  </div>
</div>
