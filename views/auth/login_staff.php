<div style="position: fixed; top: 20px; right: 20px; z-index: 1000;">
  <a href="<?= e(url('/auth/user')) ?>" class="btn btn-info" style="border-radius: 20px; font-weight: 600;">
    <i class="fa fa-user"></i> Login Pelanggan
  </a>
</div>

<div class="login-box">
  <div class="login-box-body" style="border-radius: 14px; box-shadow: 0 8px 32px rgba(31,38,135,0.18);">
    <p class="login-box-msg" style="font-size: 18px; font-weight: 600;">Silahkan Login (Admin / Staff)</p>

    <?php require BASE_PATH . '/views/partials/flash.php'; ?>

    <form action="<?= e(url('/auth/staff')) ?>" method="post">
      <?= csrf_field() ?>
      <div class="form-group has-feedback">
        <input name="username" type="text" class="form-control" placeholder="Username" required>
        <span class="glyphicon glyphicon-user form-control-feedback"></span>
      </div>
      <div class="form-group has-feedback">
        <input name="password" type="password" class="form-control" placeholder="Password" required>
        <span class="glyphicon glyphicon-lock form-control-feedback"></span>
      </div>
      <div class="form-group">
        <select name="level" class="form-control" required>
          <option value="admin">Admin</option>
          <option value="staff">Staff</option>
        </select>
      </div>
      <button type="submit" class="btn btn-primary btn-block btn-flat">Login</button>
    </form>
  </div>
</div>
