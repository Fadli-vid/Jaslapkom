<div style="position: fixed; top: 20px; right: 20px; z-index: 1000;">
  <a href="<?= e(url('/auth/staff')) ?>" class="btn btn-warning" style="border-radius: 20px; font-weight: 600;">
    <i class="fa fa-user-secret"></i> Login Admin / Staff
  </a>
</div>

<div class="login-box">
  <div class="login-box-body" style="border-radius: 14px; box-shadow: 0 8px 32px rgba(31,38,135,0.18);">
    <p class="login-box-msg" style="font-size: 18px; font-weight: 600; color: #2575fc;">Login User (Pelanggan)</p>

    <?php require BASE_PATH . '/views/partials/flash.php'; ?>

    <form action="<?= e(url('/auth/user')) ?>" method="post">
      <?= csrf_field() ?>
      <div class="form-group has-feedback">
        <input name="username" type="text" class="form-control" placeholder="ID Pelanggan" required>
        <span class="glyphicon glyphicon-user form-control-feedback"></span>
      </div>
      <div class="form-group has-feedback">
        <input name="password" type="password" class="form-control" placeholder="Password" required>
        <span class="glyphicon glyphicon-lock form-control-feedback"></span>
      </div>
      <div class="row" style="margin-bottom: 12px;">
        <div class="col-xs-6">
          <button type="submit" class="btn btn-primary btn-block btn-flat">Login</button>
        </div>
        <div class="col-xs-6">
          <button type="button" class="btn btn-success btn-block btn-flat" data-toggle="modal" data-target="#registerModal">Register</button>
        </div>
      </div>
      <a href="<?= e(url('/?guest=1')) ?>" class="btn btn-default btn-block btn-flat">Masuk sebagai Guest</a>
    </form>
  </div>
</div>

<div id="registerModal" class="modal fade" role="dialog">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title"><b>Daftar Akun Pelanggan</b></h4>
      </div>
      <form action="<?= e(url('/auth/user/register')) ?>" method="post">
        <?= csrf_field() ?>
        <div class="modal-body">
          <div class="form-group">
            <label>ID Pelanggan / Username</label>
            <input type="text" name="id_pelanggan" class="form-control" required>
          </div>
          <div class="form-group">
            <label>Nama Lengkap</label>
            <input type="text" name="nama" class="form-control" required>
          </div>
          <div class="form-group">
            <label>Alamat</label>
            <input type="text" name="alamat" class="form-control" required>
          </div>
          <div class="form-group">
            <label>No. HP</label>
            <input type="text" name="no_hp" class="form-control" required>
          </div>
          <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" class="form-control" required>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-default" data-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-success">Daftar</button>
        </div>
      </form>
    </div>
  </div>
</div>
