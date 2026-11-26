<div class="u-auth-shell">
  <div class="u-auth-hero">
    <img src="<?= e(asset('gambar/ui/auth_hero.png')) ?>" alt="Tekno Jago Service Center">
  </div>

  <div class="u-auth-panel">
    <h1 class="u-auth-title">Sign In</h1>

    <?php if (!empty($error)): ?>
      <div class="u-alert u-alert-error"><?= e($error) ?></div>
    <?php endif; ?>
    <?php if (!empty($success)): ?>
      <div class="u-alert u-alert-success"><?= e($success) ?></div>
    <?php endif; ?>

    <form action="<?= e(url('/auth/user')) ?>" method="post" autocomplete="off">
      <?= csrf_field() ?>

      <div class="u-auth-field">
        <label for="username" class="u-auth-label">Username atau ID Pelanggan</label>
        <input id="username" name="username" type="text" class="u-auth-input" placeholder="Masukkan ID Pelanggan" required>
      </div>

      <div class="u-auth-field">
        <label for="password" class="u-auth-label">Password</label>
        <input id="password" name="password" type="password" class="u-auth-input" placeholder="Masukkan Password" required>
      </div>

      <button type="submit" class="u-auth-btn-primary">Login</button>
    </form>

    <div class="u-auth-divider-text">Tidak punya akun?</div>
    <div class="u-auth-secondary-row">
      <a href="<?= e(url('/auth/register')) ?>" class="u-auth-btn-outline">Register</a>
      <a href="<?= e(url('/?guest=1')) ?>" class="u-auth-btn-outline">Guest</a>
    </div>

    <?php if (is_demo_mode()): ?>
      <div class="u-demo-card">
        <div class="u-demo-card-head">
          <span>Akun Demo Portofolio (Read-Only)</span>
          <a href="<?= e(url('/auth/staff')) ?>" class="u-demo-link">Portal Admin / Staff &rarr;</a>
        </div>
        <div class="u-demo-cred-row">
          <div>
            <strong>Pelanggan:</strong> <code>17122003</code> / <code>17122003</code>
          </div>
          <button type="button" class="u-demo-fill-btn" onclick="document.getElementById('username').value='17122003';document.getElementById('password').value='17122003';">Isi Otomatis</button>
        </div>
      </div>
    <?php endif; ?>
  </div>
</div>
