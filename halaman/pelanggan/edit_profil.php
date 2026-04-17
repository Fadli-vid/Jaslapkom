<?php
session_start();
require_once('../../koneksi/+koneksi.php');
require_once('../../model/database.php');
require_once('../../model/m_pelanggan.php');
$connection = new Database($host, $user, $pass, $database);
$pelanggan = new Pelanggan($connection);

// Ambil id_pelanggan dari session login
$id_pelanggan = isset($_SESSION['pelanggan']) ? $_SESSION['pelanggan'] : '';
$not_logged_in = false;
if (!$id_pelanggan) {
    $not_logged_in = true;
    // Jangan echo langsung, tampilkan modal notifikasi di bawah
} else {
    $data = $pelanggan->tampil($id_pelanggan)->fetch_object();
}

$success = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit'])) {
    $nama = $connection->conn->real_escape_string($_POST['nama']);
    $alamat = $connection->conn->real_escape_string($_POST['alamat']);
    $no_hp = $connection->conn->real_escape_string($_POST['no_hp']);
    $password = $connection->conn->real_escape_string($_POST['password']);

    $pelanggan->edit("UPDATE pelanggan SET nama = '$nama', alamat = '$alamat', no_hp = '$no_hp', password = '$password' WHERE id_pelanggan = '$id_pelanggan'");
    $success = true;
    // Jangan redirect, biar bisa tampilkan popup
    // echo "<script>alert('Profil berhasil diupdate!');window.location='../../index.php';</script>";
    // exit;
}
?>

<!-- Tambahkan Bootstrap CSS & JS CDN jika belum ada -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>

<style>
body {
  background: #f4f6f9;
}
.edit-profil-container {
  min-height: 100vh;
  display: flex;
  align-items: center;
  justify-content: center;
  background: #f4f6f9;
}
.edit-profil-card {
  background: #fff;
  border-radius: 18px;
  box-shadow: 0 8px 32px rgba(60,140,220,0.12), 0 1.5px 6px rgba(60,140,220,0.08);
  padding: 40px 36px 30px 36px;
  max-width: 420px;
  width: 100%;
  border: none;
  margin: 40px 0;
  transition: box-shadow 0.2s;
}
.edit-profil-card:hover {
  box-shadow: 0 12px 40px rgba(60,140,220,0.18), 0 2px 8px rgba(60,140,220,0.10);
}
.edit-profil-card h2 {
  text-align: center;
  font-weight: 700;
  margin-bottom: 32px;
  color: #2563eb;
  letter-spacing: 1px;
}
.edit-profil-card .form-group {
  margin-bottom: 22px;
  display: flex;
  flex-direction: column;
  align-items: stretch;
}
.edit-profil-card .form-group label {
  font-weight: 600;
  color: #222;
  margin-bottom: 6px;
  letter-spacing: 0.5px;
}
.edit-profil-card .form-control {
  border-radius: 8px;
  border: 1px solid #e5e7eb;
  font-size: 16px;
  padding: 10px 14px;
  background: #f9fafb;
  transition: border 0.2s;
  width: 100%;
  box-sizing: border-box;
  margin-bottom: 0;
}
.edit-profil-card .form-control:focus {
  border: 1.5px solid #2563eb;
  background: #fff;
  box-shadow: 0 0 0 2px #dbeafe;
}
.edit-profil-card .btn-success {
  width: 120px;
  font-weight: bold;
  border-radius: 8px;
  font-size: 16px;
  background: linear-gradient(90deg, #2563eb 0%, #3C8DBC 100%);
  border: none;
  transition: background 0.2s;
}
.edit-profil-card .btn-success:hover {
  background: linear-gradient(90deg, #1d4ed8 0%, #2563eb 100%);
}
.edit-profil-card .btn-default {
  width: 120px;
  border-radius: 8px;
  font-size: 16px;
  margin-left: 10px;
  background: #f3f4f6;
  border: 1px solid #e5e7eb;
  color: #333;
  transition: background 0.2s;
}
.edit-profil-card .btn-default:hover {
  background: #e5e7eb;
}
@media (max-width: 600px) {
  .edit-profil-card {
    padding: 18px 6px 12px 6px;
    max-width: 98vw;
  }
}
</style>

<?php if ($success): ?>
<!-- Modal Notifikasi Berhasil -->
<div class="modal fade" id="successModal" tabindex="-1" role="dialog" aria-labelledby="successModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-header bg-success text-white">
        <h5 class="modal-title" id="successModalLabel">Berhasil!</h5>
        <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body text-center">
        Profil berhasil diupdate!
      </div>
      <div class="modal-footer">
        <a href="../../index.php" class="btn btn-success">OK</a>
      </div>
    </div>
  </div>
</div>
<script>
  $(document).ready(function(){
    $('#successModal').modal('show');
  });
</script>
<?php endif; ?>

<?php if ($not_logged_in): ?>
<!-- Modal Notifikasi Belum Login -->
<div class="modal fade" id="loginModal" tabindex="-1" role="dialog" aria-labelledby="loginModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-header bg-danger text-white">
        <h5 class="modal-title" id="loginModalLabel">Akses Ditolak</h5>
      </div>
      <div class="modal-body text-center">
        Anda belum login.<br>Silakan login terlebih dahulu.
      </div>
      <div class="modal-footer">
        <a href="../../login/login_user.php" class="btn btn-danger">Login</a>
      </div>
    </div>
  </div>
</div>
<script>
  $(document).ready(function(){
    $('#loginModal').modal({backdrop: 'static', keyboard: false}).modal('show');
  });
</script>
<?php endif; ?>

<?php if (!$not_logged_in): ?>
<div class="edit-profil-container">
  <div class="edit-profil-card">
    <h2>Edit Profil Saya</h2>
    <form method="post" autocomplete="off">
      <input type="hidden" name="id_pelanggan" value="<?=htmlspecialchars($data->id_pelanggan)?>">
      <div class="form-group">
        <label for="nama">Nama</label>
        <input type="text" name="nama" class="form-control" id="nama" value="<?=htmlspecialchars($data->nama)?>" required>
      </div>
      <div class="form-group">
        <label for="alamat">Alamat</label>
        <input type="text" name="alamat" class="form-control" id="alamat" value="<?=htmlspecialchars($data->alamat)?>" required>
      </div>
      <div class="form-group">
        <label for="no_hp">No HP</label>
        <input type="text" name="no_hp" class="form-control" id="no_hp" value="<?=htmlspecialchars($data->no_hp)?>" required>
      </div>
      <div class="form-group">
        <label for="password">Password</label>
        <input type="text" name="password" class="form-control" id="password" value="<?=htmlspecialchars($data->password)?>" required>
      </div>
      <div class="form-group" style="text-align:center; margin-top:30px; flex-direction: row; justify-content: center;">
        <button type="submit" class="btn btn-success" name="edit" value="edit">Simpan</button>
        <a href="../../index.php" class="btn btn-default">Batal</a>
      </div>
    </form>
  </div>
</div>
<?php endif; ?>
