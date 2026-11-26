<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($title ?? 'Portal Login') ?> | Tekno Jago</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inder&family=Inter:wght@400;500;600;700&display=swap">
  <link rel="stylesheet" href="<?= e(asset('tampilan/custom/user.css')) ?>">
  <link rel="stylesheet" href="<?= e(asset('tampilan/custom/portal.css')) ?>">
</head>
<body class="u-body-auth">
  <?= $content ?? '' ?>
</body>
</html>
