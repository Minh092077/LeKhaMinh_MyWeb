<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Quản lý danh mục</h2>

    <a href="index.php?page=category&action=create" class="btn btn-primary">
        Thêm danh mục
    </a>
</div>

<?php if (!empty($error)): ?>
    <div class="alert alert-danger">
        <?= e($error) ?>
    </div>
<?php endif; ?>

<?php
$label = "danh mục";
require __DIR__ . "/../layouts/flash.php";
?>

<p>Số lượng danh mục: <?= count($categories) ?></p>

<table class="table table-bordered table-hover">
    <thead class="table-light">
        <tr>
            <th>ID</th>
            <th>Tên danh mục</th>
            <th>Slug</th>
            <th>Trạng thái</th>
            <th>Thao tác</th>
        </tr>
    </thead>

    <tbody>
        <?php foreach ($categories as $category): ?>
            <tr>
                <td><?= $category->id ?></td>
                <td><?= e($category->name) ?></td>
                <td><?= e($category->slug) ?></td>
                <td>
                    <?= $category->status == 1
                        ? "Hoạt động"
                        : "Ngừng hoạt động" ?>
                </td>
                <td>
                    <a href="index.php?page=category&action=edit&id=<?= $category->id ?>"
                       class="btn btn-warning btn-sm">
                        Sửa
                    </a>

                    <form method="POST"
                          action="index.php?page=category&action=delete"
                          class="d-inline"
                          onsubmit="return confirm('Bạn có muốn xóa danh mục này?')">
                        <input type="hidden" name="id" value="<?= $category->id ?>">
                        <button type="submit" class="btn btn-danger btn-sm">Xóa</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>
