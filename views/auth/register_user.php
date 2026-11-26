<div class="u-auth-shell">
  <div class="u-auth-hero">
    <img src="<?= e(asset('gambar/ui/auth_hero.png')) ?>" alt="Tekno Jago Service Center">
  </div>

  <div class="u-auth-panel">
    <h1 class="u-auth-title" style="margin-bottom: 18px;">Sign Up</h1>

    <?php if (!empty($error)): ?>
      <div class="u-alert u-alert-error"><?= e($error) ?></div>
    <?php endif; ?>

    <form action="<?= e(url('/auth/user/register')) ?>" method="post" autocomplete="off">
      <?= csrf_field() ?>

      <div class="u-auth-field u-auth-field--compact">
        <label for="id_pelanggan" class="u-auth-label">Username atau ID Pelanggan</label>
        <input id="id_pelanggan" name="id_pelanggan" type="text" class="u-auth-input u-auth-input--compact" required>
      </div>

      <div class="u-auth-field u-auth-field--compact">
        <label for="nama" class="u-auth-label">Nama Lengkap</label>
        <input id="nama" name="nama" type="text" class="u-auth-input u-auth-input--compact" required>
      </div>

      <div class="u-auth-field u-auth-field--compact">
        <label for="alamat" class="u-auth-label">Alamat</label>
        <input id="alamat" name="alamat" type="text" class="u-auth-input u-auth-input--compact" required>
      </div>

      <div class="u-auth-field u-auth-field--compact">
        <label for="no_hp" class="u-auth-label">No. HP</label>
        <input id="no_hp" name="no_hp" type="text" class="u-auth-input u-auth-input--compact" required>
      </div>

      <div class="u-auth-field u-auth-field--compact">
        <label for="password" class="u-auth-label">Password</label>
        <input id="password" name="password" type="password" class="u-auth-input u-auth-input--compact" required>
      </div>

      <div class="u-auth-field u-auth-field--compact">
        <label for="password_confirmation" class="u-auth-label">Konfirmasi Password</label>
        <input id="password_confirmation" name="password_confirmation" type="password" class="u-auth-input u-auth-input--compact" required>
      </div>

      <button type="submit" class="u-auth-btn-primary">Register</button>
    </form>

    <div class="u-auth-divider-text">Sudah punya akun?</div>
    <a href="<?= e(url('/auth/user')) ?>" class="u-auth-btn-outline">Login</a>
  </div>
</div>
