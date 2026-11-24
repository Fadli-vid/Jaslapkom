<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title><?= e($title ?? 'Login') ?> | Pelayanan Servis</title>
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
  <link rel="stylesheet" href="<?= e(asset('tampilan/bower_components/bootstrap/dist/css/bootstrap.min.css')) ?>">
  <link rel="stylesheet" href="<?= e(asset('tampilan/bower_components/font-awesome/css/font-awesome.min.css')) ?>">
  <link rel="stylesheet" href="<?= e(asset('tampilan/bower_components/Ionicons/css/ionicons.min.css')) ?>">
  <link rel="stylesheet" href="<?= e(asset('tampilan/dist/css/AdminLTE.min.css')) ?>">
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,600,700">
</head>
<body class="hold-transition login-page" style="background: #ecf0f5 url('<?= e(asset('gambar/teknojago.png')) ?>') no-repeat center center fixed; background-size: cover;">
  <?= $content ?? '' ?>
  <script src="<?= e(asset('tampilan/bower_components/jquery/dist/jquery.min.js')) ?>"></script>
  <script src="<?= e(asset('tampilan/bower_components/bootstrap/dist/js/bootstrap.min.js')) ?>"></script>
</body>
</html>
