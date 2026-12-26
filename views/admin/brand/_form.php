<form method="POST" action="<?= e($formAction) ?>">
    <?php if (!empty($id)): ?>
        <input type="hidden" name="id" value="<?= (int)$id ?>">
    <?php endif; ?>

    <div class="mb-3">
        <label class="form-label">Tên thương hiệu <span class="text-danger">*</span></label>
        <input type="text" name="name" class="form-control" maxlength="100"
               value="<?= e($old["name"] ?? "") ?>" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Slug</label>
        <input type="text" name="slug" class="form-control" maxlength="150"
               value="<?= e($old["slug"] ?? "") ?>">
        <div class="form-text">Có thể để trống, hệ thống sẽ tự tạo từ tên thương hiệu.</div>
    </div>

    <div class="mb-3">
        <label class="form-label">Mô tả</label>
        <textarea name="description" class="form-control" rows="4"><?= e($old["description"] ?? "") ?></textarea>
    </div>

    <div class="mb-3">
        <label class="form-label">Trạng thái</label>
        <select name="status" class="form-select">
            <option value="1" <?= (int)($old["status"] ?? 1) === 1 ? "selected" : "" ?>>Hoạt động</option>
            <option value="0" <?= (int)($old["status"] ?? 1) === 0 ? "selected" : "" ?>>Ngừng hoạt động</option>
        </select>
    </div>

    <button type="submit" class="btn btn-primary">Lưu dữ liệu</button>
    <a href="index.php?page=brand" class="btn btn-secondary">Quay lại</a>
</form>
