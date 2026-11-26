<?php

declare(strict_types=1);

$flashSuccess = $success ?? flash('success');
$flashError = $error ?? flash('error');
?>
<?php if (is_string($flashSuccess) && $flashSuccess !== ''): ?>
  <div class="alert alert-success alert-dismissible">
    <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
    <i class="icon fa fa-check"></i> <?= e($flashSuccess) ?>
  </div>
<?php endif; ?>
<?php if (is_string($flashError) && $flashError !== ''): ?>
  <div class="alert alert-danger alert-dismissible">
    <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
    <i class="icon fa fa-ban"></i> <?= e($flashError) ?>
  </div>
<?php endif; ?>
