<div class="u-auth-shell">
  <div class="u-auth-hero">
    <img src="<?= e(asset('gambar/ui/auth_hero.png')) ?>" alt="Portal Admin & Staff Tekno Jago">
  </div>

  <div class="u-auth-panel">
    <h1 class="u-auth-title">Portal Login Admin</h1>

    <?php if (!empty($error)): ?>
      <div class="u-alert u-alert-error"><?= e($error) ?></div>
    <?php endif; ?>

    <form action="<?= e(url('/auth/staff')) ?>" method="post" autocomplete="off">
      <?= csrf_field() ?>

      <div class="u-auth-field">
        <label for="username" class="u-auth-label">Username</label>
        <input id="username" name="username" type="text" class="u-auth-input" placeholder="Masukkan Username" required>
      </div>

      <div class="u-auth-field">
        <label for="password" class="u-auth-label">Password</label>
        <input id="password" name="password" type="password" class="u-auth-input" placeholder="Masukkan Password" required>
      </div>

      <button type="submit" class="u-auth-btn-primary">Login Portal</button>
    </form>

    <?php if (is_demo_mode()): ?>
      <div class="u-demo-card">
        <div class="u-demo-card-head">
          <span>Akun Demo Portal (Read-Only)</span>
          <a href="<?= e(url('/auth/user')) ?>" class="u-demo-link">Login Pelanggan &rarr;</a>
        </div>
        <div class="u-demo-cred-row">
          <div><strong>Admin:</strong> <code>agung123</code> / <code>12345</code></div>
          <button type="button" class="u-demo-fill-btn" onclick="document.getElementById('username').value='agung123';document.getElementById('password').value='12345';">Isi Admin</button>
        </div>
        <div class="u-demo-cred-row">
          <div><strong>Staff:</strong> <code>staff</code> / <code>staff</code></div>
          <button type="button" class="u-demo-fill-btn" onclick="document.getElementById('username').value='staff';document.getElementById('password').value='staff';">Isi Staff</button>
        </div>
      </div>
    <?php endif; ?>
  </div>
</div>
