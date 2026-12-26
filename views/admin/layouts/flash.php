<?php
// Thông báo kết quả thao tác. Cần khai báo $label (ví dụ: "danh mục") trước khi nhúng.
$mess = $_GET["mess"] ?? "";
$label = $label ?? "dữ liệu";
$messages = [
    "created" => ["success", "Thêm {$label} thành công."],
    "updated" => ["success", "Cập nhật {$label} thành công."],
    "deleted" => ["success", "Xóa {$label} thành công."],
    "delete_failed" => ["danger", "Không thể xóa {$label}. Dữ liệu không tồn tại hoặc đang được sử dụng."],
];
if (isset($messages[$mess])):
    [$type, $text] = $messages[$mess];
?>
    <div class="alert alert-<?= $type ?>"><?= e($text) ?></div>
<?php endif; ?>
