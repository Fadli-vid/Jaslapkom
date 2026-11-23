<?php
session_start();
require_once('../koneksi/+koneksi.php');
require_once('../model/database.php');
$connection = new Database($host, $user, $pass, $database);
include "../model/m_login.php";
include "../model/m_pelanggan.php";
$pelanggan = new Pelanggan($connection);
include '../halaman/transaksi/.modal_tambah_pelanggan.php';
$login = new Login($connection);

$login_error = '';
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title>Login User | Pelayanan</title>
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
  <link rel="stylesheet" href="../tampilan/bower_components/bootstrap/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="../tampilan/bower_components/font-awesome/css/font-awesome.min.css">
  <link rel="stylesheet" href="../tampilan/bower_components/Ionicons/css/ionicons.min.css">
  <link rel="stylesheet" href="../tampilan/dist/css/AdminLTE.min.css">
  <link rel="stylesheet" href="../tampilan/plugins/iCheck/square/blue.css">
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,600,700,300italic,400italic,600italic">
  <style>
    body.login-page {
      background: url('/pelayanan/gambar/teknojago.png') no-repeat center center fixed;
      background-size: cover;
      font-family: 'Source Sans Pro', sans-serif;
      overflow: hidden; /* mencegah scroll */
    }
    .login-box {
      margin: 7% auto;
      width: 370px;
    }
    .login-box-body {
      background: #fff;
      border-radius: 18px;
      box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.18);
      padding: 38px 32px 28px 32px;
      border: 1px solid #e3e3e3;
    }
    .login-box-msg {
      font-size: 1.4em;
      font-weight: 600;
      color: #2575fc;
      margin-bottom: 28px;
      letter-spacing: 1px;
    }
    .form-control {
      border-radius: 10px;
      border: 1px solid #d1d1d1;
      font-size: 1.08em;
      padding: 12px 16px;
      margin-bottom: 18px;
      background: #f7faff;
      transition: border-color 0.2s;
    }
    .form-control:focus {
      border-color: #2575fc;
      box-shadow: 0 0 0 2px rgba(37,117,252,0.08);
      background: #fff;
    }
    .btn-primary, .btn-success, .btn-default {
      border-radius: 18px;
      font-size: 1.08em;
      font-weight: 600;
      transition: background 0.2s, color 0.2s;
      min-width: 120px;
      min-height: 42px;
    }
    .btn-primary {
      background: linear-gradient(90deg, #2575fc 0%, #6a11cb 100%);
      border: none;
    }
    .btn-primary:hover {
      background: linear-gradient(90deg, #6a11cb 0%, #2575fc 100%);
    }
    .btn-success {
      background: linear-gradient(90deg, #43e97b 0%, #38f9d7 100%);
      border: none;
      color: #fff;
    }
    .btn-success:hover {
      background: linear-gradient(90deg, #38f9d7 0%, #43e97b 100%);
      color: #fff;
    }
    .btn-default {
      background: #f7faff;
      color: #2575fc;
      border: 1px solid #2575fc;
    }
    .btn-default:hover {
      background: #2575fc;
      color: #fff;
    }
    .alert-danger {
      border-radius: 8px;
      font-size: 1.05em;
      margin-bottom: 18px;
    }
    .glyphicon {
      color: #2575fc;
    }
    .login-btn-row {
      display: flex;
      gap: 12px;
      margin-bottom: 0;
    }
    @media (max-width: 480px) {
      .login-box {
        width: 95%;
        margin: 12% auto;
      }
      .login-box-body {
        padding: 22px 10px 18px 10px;
      }
      .login-btn-row {
        flex-direction: column;
        gap: 10px;
      }
    }
  </style>
</head>
<body class="hold-transition login-page">
  <div class="login-box">
    <!-- Tombol Login Admin/Staff di pojok kanan atas -->
    <div style="position: fixed; top: 20px; right: 20px; z-index: 1000;">
      <a href="index.php" class="btn btn-warning" style="border-radius: 20px; box-shadow: 0 4px 15px rgba(0,0,0,0.2); font-weight: 600;">
        <i class="fa fa-user-secret"></i> Login Admin / Staff
      </a>
    </div>

    <div class="login-box-body">
      <p class="login-box-msg">Login User (Pelanggan)</p>
      <?php if (!empty($login_error)): ?>
        <div class="alert alert-danger">
          <strong>Login Gagal!</strong> <?php echo $login_error; ?>
        </div>
      <?php endif; ?>
      <form action="" method="post">
        <div class="form-group has-feedback">
          <input name="username" type="text" class="form-control" placeholder="Username" required>
          <span class="glyphicon glyphicon-user form-control-feedback"></span>
        </div>
        <div class="form-group has-feedback">
          <input name="password" type="password" class="form-control" placeholder="Password" required>
          <span class="glyphicon glyphicon-lock form-control-feedback"></span>
        </div>
        <div class="login-btn-row" style="margin-bottom:18px;">
          <button type="submit" name="login" value="login" class="btn btn-primary btn-block-custom">Login</button>
          <button type="button" name="register" value="register" class="btn btn-success btn-block-custom" data-toggle="modal" data-target="#tambah" >Register</button>
        </div>
        <div class="row" style="margin-top:18px;">
          <div class="col-xs-12">
            <a href="../index.php?guest=1" class="btn btn-default btn-block btn-flat" style="border-radius:8px;">Masuk sebagai Guest</a>
          </div>
        </div>
      </form>
      <?php
      if (@$_POST['login']) {
        $username = $connection->conn->real_escape_string($_POST['username']);
        $password = $connection->conn->real_escape_string($_POST['password']);
        $tampil = $login->pelanggan($username, $password);
        $data = $tampil->fetch_array();
        $id = $data[0];
        $cek = mysqli_num_rows($tampil);
        if ($cek > 0) {
          $_SESSION['pelanggan'] = $id;
          $_SESSION['pelanggan_nama'] = $data['nama'];
          echo "<script>window.location='../index.php';</script>";
        } else {
          $login_error = 'Password atau Username Salah.';
          echo "<script>window.location='login_user.php?error=1';</script>";
        }
      }
      if (isset($_GET['error'])) {
        echo "<div class='alert alert-danger'><strong>Login Gagal!</strong> Password atau Username Salah.</div>";
      }
      ?>
    </div>
  </div>
  <script src="../tampilan/bower_components/jquery/dist/jquery.min.js"></script>
  <script src="../tampilan/bower_components/bootstrap/dist/js/bootstrap.min.js"></script>
  <script src="../tampilan/plugins/iCheck/icheck.min.js"></script>
  <script>
    $(function() {
      $('input').iCheck({
        checkboxClass: 'icheckbox_square-blue',
        radioClass: 'iradio_square-blue',
        increaseArea: '20%'
      });
    });
  </script>
</body>
</html>
