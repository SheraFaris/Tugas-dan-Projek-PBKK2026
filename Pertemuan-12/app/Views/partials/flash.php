<?php
$success = session()->getFlashdata('success');
$error = session()->getFlashdata('error');
$errors = session()->getFlashdata('errors');
?>
<?php if ($success): ?>
    <div class="shop-alert shop-alert-success" role="status"><?= esc($success) ?></div>
<?php endif; ?>
<?php if ($error): ?>
    <div class="shop-alert shop-alert-error" role="alert"><?= esc($error) ?></div>
<?php endif; ?>
<?php if (is_array($errors) && $errors): ?>
    <div class="shop-alert shop-alert-error" role="alert">
        <ul><?php foreach ($errors as $message): ?><li><?= esc($message) ?></li><?php endforeach; ?></ul>
    </div>
<?php endif; ?>
