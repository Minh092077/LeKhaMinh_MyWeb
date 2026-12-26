<h2>Cập nhật người dùng</h2>

<?php if (!empty($error)): ?>
    <div class="alert alert-danger">
        <?= e($error) ?>
    </div>
<?php endif; ?>

<?php
$formAction = "index.php?page=user&action=update";
$isEdit = true;
require __DIR__ . "/_form.php";
