<?php

declare(strict_types=1);

$flashSuccess = $success ?? flash('success');
$flashError = $error ?? flash('error');
?>
<?php if (is_string($flashSuccess) && $flashSuccess !== ''): ?>
  <div class="u-alert u-alert-success">
    <span><?= e($flashSuccess) ?></span>
  </div>
<?php endif; ?>
<?php if (is_string($flashError) && $flashError !== ''): ?>
  <div class="u-alert u-alert-error">
    <span><?= e($flashError) ?></span>
  </div>
<?php endif; ?>
