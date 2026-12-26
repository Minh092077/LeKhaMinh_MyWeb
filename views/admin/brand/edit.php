<h2>Cập nhật thương hiệu</h2>

<?php if (!empty($error)): ?>
    <div class="alert alert-danger">
        <?= e($error) ?>
    </div>
<?php endif; ?>

<?php
$formAction = "index.php?page=brand&action=update";
require __DIR__ . "/_form.php";
