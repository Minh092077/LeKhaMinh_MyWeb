<?php
$roles = ["admin" => "Quản trị viên", "staff" => "Nhân viên", "customer" => "Khách hàng"];
?>
<form method="POST" action="<?= e($formAction) ?>" autocomplete="off">
    <?php if (!empty($id)): ?>
        <input type="hidden" name="id" value="<?= (int)$id ?>">
    <?php endif; ?>

    <div class="row">
        <div class="col-md-6 mb-3">
            <label class="form-label">Họ và tên <span class="text-danger">*</span></label>
            <input type="text" name="fullname" class="form-control" maxlength="100"
                   value="<?= e($old["fullname"] ?? "") ?>" required>
        </div>
        <div class="col-md-6 mb-3">
            <label class="form-label">Tên đăng nhập <span class="text-danger">*</span></label>
            <input type="text" name="username" class="form-control" maxlength="50"
                   value="<?= e($old["username"] ?? "") ?>" required>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6 mb-3">
            <label class="form-label">Email <span class="text-danger">*</span></label>
            <input type="email" name="email" class="form-control" maxlength="150"
                   value="<?= e($old["email"] ?? "") ?>" required>
        </div>
        <div class="col-md-6 mb-3">
            <label class="form-label">
                Mật khẩu <?= $isEdit ? "" : '<span class="text-danger">*</span>' ?>
            </label>
            <input type="password" name="password" class="form-control" minlength="6"
                   autocomplete="new-password" <?= $isEdit ? "" : "required" ?>>
            <?php if ($isEdit): ?>
                <div class="form-text">Để trống nếu không muốn đổi mật khẩu.</div>
            <?php else: ?>
                <div class="form-text">Tối thiểu 6 ký tự.</div>
            <?php endif; ?>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6 mb-3">
            <label class="form-label">Số điện thoại</label>
            <input type="text" name="phone" class="form-control" maxlength="20"
                   value="<?= e($old["phone"] ?? "") ?>">
        </div>
        <div class="col-md-6 mb-3">
            <label class="form-label">Địa chỉ</label>
            <input type="text" name="address" class="form-control" maxlength="255"
                   value="<?= e($old["address"] ?? "") ?>">
        </div>
    </div>

    <div class="row">
        <div class="col-md-6 mb-3">
            <label class="form-label">Vai trò</label>
            <select name="role" class="form-select">
                <?php foreach ($roles as $value => $text): ?>
                    <option value="<?= $value ?>" <?= ($old["role"] ?? "customer") === $value ? "selected" : "" ?>>
                        <?= $text ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-6 mb-3">
            <label class="form-label">Trạng thái</label>
            <select name="status" class="form-select">
                <option value="1" <?= (int)($old["status"] ?? 1) === 1 ? "selected" : "" ?>>Hoạt động</option>
                <option value="0" <?= (int)($old["status"] ?? 1) === 0 ? "selected" : "" ?>>Bị khóa</option>
            </select>
        </div>
    </div>

    <button type="submit" class="btn btn-primary">Lưu dữ liệu</button>
    <a href="index.php?page=user" class="btn btn-secondary">Quay lại</a>
</form>
