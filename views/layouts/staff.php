<?php

declare(strict_types=1);

use App\Core\Auth;
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title><?= e($title ?? 'Staff') ?> | Pelayanan Servis</title>
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
  <link rel="stylesheet" href="<?= e(asset('tampilan/bower_components/bootstrap/dist/css/bootstrap.min.css')) ?>">
  <link rel="stylesheet" href="<?= e(asset('tampilan/bower_components/font-awesome/css/font-awesome.min.css')) ?>">
  <link rel="stylesheet" href="<?= e(asset('tampilan/bower_components/Ionicons/css/ionicons.min.css')) ?>">
  <link rel="stylesheet" href="<?= e(asset('tampilan/bower_components/datatables.net-bs/css/dataTables.bootstrap.min.css')) ?>">
  <link rel="stylesheet" href="<?= e(asset('tampilan/bower_components/select2/dist/css/select2.min.css')) ?>">
  <link rel="stylesheet" href="<?= e(asset('tampilan/dist/css/AdminLTE.min.css')) ?>">
  <link rel="stylesheet" href="<?= e(asset('tampilan/dist/css/skins/_all-skins.min.css')) ?>">
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,600,700">
</head>
<body class="hold-transition skin-blue layout-top-nav">
  <div class="wrapper">
    <header class="main-header bg-blue">
      <nav class="navbar navbar-static-top">
        <div class="container">
          <div class="navbar-header">
            <a href="<?= e(url('/transaksi')) ?>" class="navbar-brand"><b>Transaksi</b></a>
            <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#navbar-collapse">
              <i class="fa fa-bars"></i>
            </button>
          </div>
          <div class="collapse navbar-collapse pull-right" id="navbar-collapse">
            <ul class="nav navbar-nav">
              <li><a href="<?= e(url('/transaksi')) ?>"><i class="fa fa-wrench"></i> Aktif</a></li>
              <li><a href="<?= e(url('/transaksi/selesai')) ?>"><i class="fa fa-check"></i> Selesai</a></li>
              <li><a href="<?= e(url('/transaksi/pelanggan')) ?>"><i class="fa fa-users"></i> Pelanggan</a></li>
              <li><a href="#" style="cursor:default;"><i class="fa fa-user"></i> <b><?= e(Auth::name(Auth::ROLE_STAFF, 'Staff')) ?></b></a></li>
              <li><a href="<?= e(url('/auth/logout?role=staff')) ?>"><i class="fa fa-sign-out"></i> <b>Keluar</b></a></li>
            </ul>
          </div>
        </div>
      </nav>
    </header>

    <script src="<?= e(asset('tampilan/bower_components/jquery/dist/jquery.min.js')) ?>"></script>
    <div class="content-wrapper">
      <?= $content ?? '' ?>
    </div>

    <footer class="main-footer">
      <div class="container">
        <div class="pull-right hidden-xs"><b>Kelompok 7</b></div>
        <strong>Sistem Pelayanan Service Elektronik</strong>
      </div>
    </footer>
  </div>

  <script src="<?= e(asset('tampilan/bower_components/bootstrap/dist/js/bootstrap.min.js')) ?>"></script>
  <script src="<?= e(asset('tampilan/bower_components/select2/dist/js/select2.full.min.js')) ?>"></script>
  <script src="<?= e(asset('tampilan/bower_components/datatables.net/js/jquery.dataTables.min.js')) ?>"></script>
  <script src="<?= e(asset('tampilan/bower_components/datatables.net-bs/js/dataTables.bootstrap.min.js')) ?>"></script>
  <script src="<?= e(asset('tampilan/bower_components/jquery-slimscroll/jquery.slimscroll.min.js')) ?>"></script>
  <script src="<?= e(asset('tampilan/bower_components/fastclick/lib/fastclick.js')) ?>"></script>
  <script src="<?= e(asset('tampilan/dist/js/adminlte.min.js')) ?>"></script>
  <script>$(function(){ $('#example1').DataTable(); $('.select2').select2(); });</script>
</body>
</html>
