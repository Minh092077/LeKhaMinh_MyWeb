<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Quản lý thương hiệu</h2>

    <a href="index.php?page=brand&action=create" class="btn btn-primary">
        Thêm thương hiệu
    </a>
</div>

<?php if (!empty($error)): ?>
    <div class="alert alert-danger">
        <?= e($error) ?>
    </div>
<?php endif; ?>

<?php
$label = "thương hiệu";
require __DIR__ . "/../layouts/flash.php";
?>

<p>Số lượng thương hiệu: <?= count($brands) ?></p>

<table class="table table-bordered table-hover">
    <thead class="table-light">
        <tr>
            <th>ID</th>
            <th>Tên thương hiệu</th>
            <th>Slug</th>
            <th>Trạng thái</th>
            <th>Thao tác</th>
        </tr>
    </thead>

    <tbody>
        <?php foreach ($brands as $brand): ?>
            <tr>
                <td><?= $brand->id ?></td>
                <td><?= e($brand->name) ?></td>
                <td><?= e($brand->slug) ?></td>
                <td>
                    <?= $brand->status == 1
                        ? "Hoạt động"
                        : "Ngừng hoạt động" ?>
                </td>
                <td>
                    <a href="index.php?page=brand&action=edit&id=<?= $brand->id ?>"
                       class="btn btn-warning btn-sm">
                        Sửa
                    </a>

                    <form method="POST"
                          action="index.php?page=brand&action=delete"
                          class="d-inline"
                          onsubmit="return confirm('Bạn có muốn xóa thương hiệu này?')">
                        <input type="hidden" name="id" value="<?= $brand->id ?>">
                        <button type="submit" class="btn btn-danger btn-sm">Xóa</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>
