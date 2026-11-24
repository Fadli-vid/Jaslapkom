<?php

declare(strict_types=1);

use App\Core\Auth;

$namaWeb = $profil->nama_web ?? config('app.name', 'TeknoJago Service Center');
$telepon = $profil->telepon ?? '';
$alamat = $profil->alamat ?? '';
$waNomor = preg_replace('/\D/', '', (string) $telepon);
if (str_starts_with($waNomor, '0')) {
    $waNomor = '62' . substr($waNomor, 1);
}
$isPelanggan = Auth::check(Auth::ROLE_PELANGGAN);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title><?= e($title ?? $namaWeb) ?></title>
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
  <link rel="stylesheet" href="<?= e(asset('tampilan/bower_components/bootstrap/dist/css/bootstrap.min.css')) ?>">
  <link rel="stylesheet" href="<?= e(asset('tampilan/bower_components/font-awesome/css/font-awesome.min.css')) ?>">
  <link rel="stylesheet" href="<?= e(asset('tampilan/bower_components/Ionicons/css/ionicons.min.css')) ?>">
  <link rel="stylesheet" href="<?= e(asset('tampilan/bower_components/select2/dist/css/select2.min.css')) ?>">
  <link rel="stylesheet" href="<?= e(asset('tampilan/dist/css/AdminLTE.min.css')) ?>">
  <link rel="stylesheet" href="<?= e(asset('tampilan/dist/css/skins/_all-skins.min.css')) ?>">
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,600,700">
  <style>
    .carousel-image { width: 100%; max-height: 420px; object-fit: cover; }
  </style>
</head>
<body class="hold-transition skin-blue layout-top-nav">
  <div class="wrapper">
    <header class="main-header">
      <nav class="navbar navbar-static-top">
        <div class="container">
          <div class="navbar-header">
            <a href="<?= e(url('/')) ?>" class="navbar-brand"><b><?= e($namaWeb) ?></b></a>
            <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#navbar-collapse">
              <i class="fa fa-bars"></i>
            </button>
          </div>
          <div class="collapse navbar-collapse pull-right" id="navbar-collapse">
            <ul class="nav navbar-nav">
              <?php if ($waNomor !== ''): ?>
              <li>
                <a href="https://wa.me/<?= e($waNomor) ?>" target="_blank">
                  <b>Hubungi Kami</b> (<i class="fa fa-phone"></i> <?= e($telepon) ?>)
                </a>
              </li>
              <?php endif; ?>
              <li><a href="<?= e(url('/bantuan')) ?>"><i class="fa fa-question-circle"></i> <b>Bantuan</b></a></li>
              <?php if ($isPelanggan): ?>
                <li><a href="<?= e(url('/pelanggan/pesanan')) ?>"><i class="fa fa-list"></i> <b>Pesanan Saya</b></a></li>
                <li><a href="<?= e(url('/pelanggan/profil')) ?>"><i class="fa fa-user"></i> <b><?= e(Auth::name(Auth::ROLE_PELANGGAN)) ?></b></a></li>
                <li><a href="<?= e(url('/auth/logout?role=pelanggan')) ?>"><i class="fa fa-sign-out"></i> <b>Logout</b></a></li>
              <?php else: ?>
                <li><a href="<?= e(url('/auth/user')) ?>"><i class="fa fa-sign-in"></i> <b>Login</b></a></li>
              <?php endif; ?>
            </ul>
          </div>
        </div>
      </nav>
    </header>

    <div class="content-wrapper">
      <?= $content ?? '' ?>
    </div>

    <footer class="main-footer">
      <div class="container">
        <strong><?= e($alamat) ?> | <?= e($namaWeb) ?></strong>
      </div>
    </footer>
  </div>

  <script src="<?= e(asset('tampilan/bower_components/jquery/dist/jquery.min.js')) ?>"></script>
  <script src="<?= e(asset('tampilan/bower_components/bootstrap/dist/js/bootstrap.min.js')) ?>"></script>
  <script src="<?= e(asset('tampilan/bower_components/select2/dist/js/select2.full.min.js')) ?>"></script>
  <script src="<?= e(asset('tampilan/bower_components/jquery-slimscroll/jquery.slimscroll.min.js')) ?>"></script>
  <script src="<?= e(asset('tampilan/bower_components/fastclick/lib/fastclick.js')) ?>"></script>
  <script src="<?= e(asset('tampilan/dist/js/adminlte.min.js')) ?>"></script>
  <script>$(function(){ $('.select2').select2(); });</script>
</body>
</html>
