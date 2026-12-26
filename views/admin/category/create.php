<h2>Thêm danh mục</h2>

<?php if (!empty($error)): ?>
    <div class="alert alert-danger">
        <?= e($error) ?>
    </div>
<?php endif; ?>

<?php
$formAction = "index.php?page=category&action=store";
require __DIR__ . "/_form.php";
