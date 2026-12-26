<?php
$roleNames = ["admin" => "Quản trị viên", "staff" => "Nhân viên", "customer" => "Khách hàng"];
?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Quản lý người dùng</h2>

    <a href="index.php?page=user&action=create" class="btn btn-primary">
        Thêm người dùng
    </a>
</div>

<?php if (!empty($error)): ?>
    <div class="alert alert-danger">
        <?= e($error) ?>
    </div>
<?php endif; ?>

<?php
$label = "người dùng";
require __DIR__ . "/../layouts/flash.php";
?>

<p>Số lượng người dùng: <?= count($users) ?></p>

<div class="table-responsive">
    <table class="table table-bordered table-hover">
        <thead class="table-light">
            <tr>
                <th>ID</th>
                <th>Họ và tên</th>
                <th>Tên đăng nhập</th>
                <th>Email</th>
                <th>Điện thoại</th>
                <th>Vai trò</th>
                <th>Trạng thái</th>
                <th>Thao tác</th>
            </tr>
        </thead>

        <tbody>
            <?php foreach ($users as $user): ?>
                <tr>
                    <td><?= $user->id ?></td>
                    <td><?= e($user->fullname) ?></td>
                    <td><?= e($user->username) ?></td>
                    <td><?= e($user->email) ?></td>
                    <td><?= e($user->phone) ?></td>
                    <td><?= e($roleNames[$user->role] ?? $user->role) ?></td>
                    <td><?= $user->status == 1 ? "Hoạt động" : "Bị khóa" ?></td>
                    <td>
                        <a href="index.php?page=user&action=edit&id=<?= $user->id ?>"
                           class="btn btn-warning btn-sm">
                            Sửa
                        </a>

                        <form method="POST"
                              action="index.php?page=user&action=delete"
                              class="d-inline"
                              onsubmit="return confirm('Bạn có muốn xóa người dùng này?')">
                            <input type="hidden" name="id" value="<?= $user->id ?>">
                            <button type="submit" class="btn btn-danger btn-sm">Xóa</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
